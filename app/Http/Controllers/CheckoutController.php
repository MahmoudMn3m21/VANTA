<?php

namespace App\Http\Controllers;

use App\Jobs\SendOrderConfirmation;
use App\Models\addresses;
use App\Models\Cities;
use App\Models\discountCodes;
use App\Models\GuestUser;
use App\Models\orderDiscounts;
use App\Models\orders;
use App\Models\payments;
use App\Models\productItems;
use App\Models\products;
use App\Models\shoppingCart;
use App\Rules\ValidPromoCode;
use App\Services\PdfService;
use App\Services\AnalyticsService;
use App\Services\MetaPixelService;
use App\Services\ShippingService;
use App\Support\InvoiceDownload;
use Illuminate\Support\Facades\Schema;
use App\Traits\Apptraits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class CheckoutController extends Controller
{
    use Apptraits;

    public $addressModel = 'App\Models\addresses';

    public $guestModel = 'App\Models\GuestUser';

    public function index()
    {
        try {
            $analytics = app(AnalyticsService::class);
            $request = request();
            if (\Illuminate\Support\Facades\Schema::hasTable('customer_events')) {
                $sessionId = $analytics->sessionId($request);
                $recent = \App\Models\CustomerEvent::query()
                    ->where('event_name', AnalyticsService::EVENT_CHECKOUT_START)
                    ->where('session_id', $sessionId)
                    ->where('occurred_at', '>=', now()->subMinutes(30))
                    ->exists();
                if (! $recent) {
                    $analytics->recordEvent(AnalyticsService::EVENT_CHECKOUT_START, $request);
                }
            }
        } catch (\Throwable) {
        }

        if ($redirect = $this->redirectIfCartUnavailable()) {
            return $redirect;
        }

        if (auth()->check()) {
            return $this->renderAuthIndex();
        }

        return $this->renderGuestIndex();
    }

    public function order(Request $request)
    {
        if ($request->input('checkout_token') !== session('checkout_token')) {
            return redirect()->route('checkout')->with('error', __('checkout.invalid_submission'));
        }

        if ($redirect = $this->redirectIfCartUnavailable()) {
            return $redirect;
        }

        if ($redirect = $this->redirectIfCartExceedsStock()) {
            return $redirect;
        }

        if (Auth::check()) {
            return $this->processAuthOrder($request);
        }

        return $this->processGuestOrder($request);
    }

    protected function redirectIfCartUnavailable()
    {
        $userId = Auth::check() ? Auth::id() : null;
        if (! shoppingCart::hasUnavailableLines($userId)) {
            return null;
        }

        return redirect()->route('cart.index')->with('error', __('cart.unavailable_checkout'));
    }

    protected function redirectIfCartExceedsStock()
    {
        if (Auth::check()) {
            $lines = shoppingCart::with('productItems')->where('user_id', Auth::id())->get();
            foreach ($lines as $line) {
                $available = (int) ($line->productItems->quantity ?? 0);
                if ((int) $line->quantity > $available) {
                    return redirect()->route('cart.index')->with('error', __('cart.stock_limit', ['count' => $available]));
                }
            }

            return null;
        }

        foreach (session('cart', []) as $line) {
            $item = productItems::query()
                ->where('id', $line['size_id'] ?? 0)
                ->where('products_id', $line['product_id'] ?? 0)
                ->first();
            $available = (int) ($item->quantity ?? 0);
            if ((int) ($line['quantity'] ?? 0) > $available) {
                return redirect()->route('cart.index')->with('error', __('cart.stock_limit', ['count' => $available]));
            }
        }

        return null;
    }

    protected function processAuthOrder(Request $request)
    {
        $userId = Auth::id();

        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => ['required', 'integer', Cities::activeIdRule()],
            'country' => 'nullable|string|max:100',
            'phone_number' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'promo_code' => ['nullable', 'string', 'max:50', new ValidPromoCode],
            'saved_address_id' => [
                'nullable',
                'integer',
                Rule::exists('addresses', 'id')->where(fn ($q) => $q->where('user_id', $userId)),
            ],
        ]);

        if (! $this->cartHasItems($userId, false)) {
            return redirect()->route('cart.index')->with('error', __('checkout.cart_empty'));
        }

        $promoCodeValue = discountCodes::findUsable($validatedData['promo_code'] ?? null);
        $city = Cities::where('id', $validatedData['city'])->where('is_active', 1)->firstOrFail();

        try {
            $order = DB::transaction(function () use ($request, $validatedData, $userId, $promoCodeValue, $city) {
                $payload = $this->addressPayload($request, $userId, null);
                $savedId = $validatedData['saved_address_id'] ?? null;
                if ($savedId) {
                    $address = addresses::where('user_id', $userId)->where('id', $savedId)->firstOrFail();
                    $address->fill($payload)->save();
                } else {
                    $address = addresses::create($payload);
                }

                $cart = new shoppingCart;
                $promoPercent = $promoCodeValue->discount_percentage ?? 0;
                $shipping = app(ShippingService::class);
                $subtotal = $cart->subtotal($userId);
                $discountAmount = $shipping->money($subtotal * ((float) $promoPercent / 100));
                $merchandise = $shipping->merchandiseAfterDiscount($subtotal, $promoPercent);
                $deliveryFee = $shipping->resolveFee((float) $city->price, $merchandise);
                $total = $shipping->money($merchandise + $deliveryFee);

                $orderPayload = [
                    'user_id' => $userId,
                    'total_amount' => $total,
                    'status' => \App\Support\OrderStatus::PENDING,
                    'discount_code_id' => $promoCodeValue->id ?? null,
                    'city_id' => $city->id,
                    'address_id' => $address->id,
                ];
                if (Schema::hasColumn('orders', 'delivery_fee')) {
                    $orderPayload['delivery_fee'] = $deliveryFee;
                }
                $order = orders::create($orderPayload);

                $result = $order->addOrderItems($userId);
                if (! $result['success']) {
                    throw new RuntimeException(($result['message'] ?? '') === 'unavailable' ? 'unavailable' : 'place_failed');
                }

                $this->recordOrderDiscount($order, $promoCodeValue, $discountAmount);
                payments::createCashPayment($order->id, $total);

                return ['order' => $order, 'total' => $total, 'deliveryFee' => $deliveryFee];
            });
        } catch (RuntimeException $e) {
            session(['checkout_token' => Str::uuid()->toString()]);

            if ($e->getMessage() === 'unavailable') {
                return redirect()->route('cart.index')->with('error', __('cart.unavailable_checkout'));
            }

            return redirect()->back()->withInput()->with('error', __('checkout.place_failed'));
        } catch (\Throwable $e) {
            report($e);
            session(['checkout_token' => Str::uuid()->toString()]);

            return redirect()->back()->withInput()->with('error', __('checkout.place_failed'));
        }

        return $this->completeOrder($order['order']->id, $order['total'], $order['deliveryFee']);
    }

    protected function processGuestOrder(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email|max:255',
            'full_name' => 'required|string|max:255',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => ['required', 'integer', Cities::activeIdRule()],
            'country' => 'nullable|string|max:100',
            'phone_number' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'promo_code' => ['nullable', 'string', 'max:50', new ValidPromoCode],
        ]);

        if (! $this->cartHasItems(null, true)) {
            return redirect()->route('cart.index')->with('error', __('checkout.cart_empty'));
        }

        $promoCodeValue = discountCodes::findUsable($validatedData['promo_code'] ?? null);
        $city = Cities::where('id', $validatedData['city'])->where('is_active', 1)->firstOrFail();

        try {
            $order = DB::transaction(function () use ($request, $validatedData, $promoCodeValue, $city) {
                $guestUser = GuestUser::create([
                    'email' => $validatedData['email'],
                    'name' => $validatedData['full_name'],
                ]);

                $address = addresses::create(array_merge(
                    $this->addressPayload($request, null, $guestUser->id),
                    ['guest_id' => $guestUser->id]
                ));

                $cart = new shoppingCart;
                $promoPercent = $promoCodeValue->discount_percentage ?? 0;
                $shipping = app(ShippingService::class);
                $subtotal = $cart->subtotal(null);
                $discountAmount = $shipping->money($subtotal * ((float) $promoPercent / 100));
                $merchandise = $shipping->merchandiseAfterDiscount($subtotal, $promoPercent);
                $deliveryFee = $shipping->resolveFee((float) $city->price, $merchandise);
                $total = $shipping->money($merchandise + $deliveryFee);

                $orderPayload = [
                    'user_id' => null,
                    'total_amount' => $total,
                    'status' => \App\Support\OrderStatus::PENDING,
                    'discount_code_id' => $promoCodeValue->id ?? null,
                    'city_id' => $city->id,
                    'address_id' => $address->id,
                    'guest_id' => $guestUser->id,
                ];
                if (Schema::hasColumn('orders', 'delivery_fee')) {
                    $orderPayload['delivery_fee'] = $deliveryFee;
                }
                $order = orders::create($orderPayload);

                $result = $order->addOrderItems(null, true);
                if (! $result['success']) {
                    throw new RuntimeException(($result['message'] ?? '') === 'unavailable' ? 'unavailable' : 'place_failed');
                }

                $this->recordOrderDiscount($order, $promoCodeValue, $discountAmount);
                payments::createCashPayment($order->id, $total);

                return ['order' => $order, 'total' => $total, 'guest' => $guestUser, 'deliveryFee' => $deliveryFee];
            });
        } catch (RuntimeException $e) {
            session(['checkout_token' => Str::uuid()->toString()]);

            if ($e->getMessage() === 'unavailable') {
                return redirect()->route('cart.index')->with('error', __('cart.unavailable_checkout'));
            }

            return redirect()->back()->withInput()->with('error', __('checkout.place_failed'));
        } catch (\Throwable $e) {
            report($e);
            session(['checkout_token' => Str::uuid()->toString()]);

            return redirect()->back()->withInput()->with('error', __('checkout.place_failed'));
        }

        session()->forget('cart');

        return $this->completeOrder($order['order']->id, $order['total'], $order['deliveryFee']);
    }

    protected function addressPayload(Request $request, ?int $userId, ?int $guestId): array
    {
        return array_filter([
            'user_id' => $userId,
            'guest_id' => $guestId,
            'address_line1' => $request->input('address_line1'),
            'address_line2' => $request->input('address_line2'),
            'city' => $request->input('city'),
            'country' => $request->input('country'),
            'phone_number' => $request->input('phone_number'),
        ], fn ($value) => $value !== null);
    }

    protected function cartHasItems(?int $userId, bool $isGuest): bool
    {
        if ($isGuest) {
            return count(session()->get('cart', [])) > 0;
        }

        return shoppingCart::where('user_id', $userId)->exists();
    }

    protected function completeOrder(int $orderId, float $total, $deliveryFees)
    {
        session()->forget('checkout_token');
        session([
            'placed_order_id' => $orderId,
            'placed_order_total' => $total,
            'placed_order_delivery' => $deliveryFees,
        ]);

        $order = orders::query()
            ->with(['orderItems', 'user', 'guestUser', 'address'])
            ->find($orderId);

        try {
            app(AnalyticsService::class)->recordEvent(
                AnalyticsService::EVENT_PURCHASE,
                request(),
                [
                    'total' => $total,
                    'guest' => $order?->user_id === null,
                ],
                null,
                $orderId,
                $order?->guest_id
            );
        } catch (\Throwable) {
        }

        if ($order) {
            try {
                $meta = app(MetaPixelService::class);
                $eventId = $meta->persistOrderEventId($order);
                session(['placed_order_meta_event_id' => $eventId]);
                $payload = $meta->orderCustomData($order, $eventId);
                $meta->sendCapi(
                    'Purchase',
                    $payload,
                    request(),
                    route('checkout.receipt', $orderId),
                    [
                        'email' => $order->user?->email ?? $order->guestUser?->email,
                        'phone' => $order->address?->phone_number ?? $order->user?->phone,
                    ]
                );
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('checkout.receipt', $orderId);
    }

    public function receipt(int $order)
    {
        $this->authorizeReceipt($order);

        $orderModel = orders::query()
            ->with([
                'guestUser:id,email,name',
                'user:id,name',
                'cities:id,name,price',
                'address',
                'orderItems.product.productImages',
                'orderDiscounts',
            ])
            ->findOrFail($order);

        $fromThisCheckout = (int) session('placed_order_id') === (int) $orderModel->id;
        $total = $fromThisCheckout
            ? session('placed_order_total', $orderModel->total_amount)
            : $orderModel->total_amount;
        $deliveryFees = $fromThisCheckout
            ? session('placed_order_delivery', $orderModel->resolvedDeliveryFee())
            : $orderModel->resolvedDeliveryFee();

        $alreadySent = (int) session('purchase_pixel_sent') === (int) $orderModel->id;
        $metaPurchase = null;
        if ($fromThisCheckout && ! $alreadySent) {
            try {
                $eventId = $orderModel->meta_event_id ?: session('placed_order_meta_event_id');
                $metaPurchase = app(MetaPixelService::class)->orderCustomData($orderModel, $eventId);
                session(['purchase_pixel_sent' => $orderModel->id]);
            } catch (\Throwable $e) {
                report($e);
                $metaPurchase = null;
            }
        }

        return view('checkout.receipt', [
            'orderID' => $orderModel->id,
            'totalPrice' => $total,
            'deliveryFees' => $deliveryFees,
            'isGuestCheckout' => $orderModel->user_id === null,
            'guestEmail' => $orderModel->guestUser?->email,
            'guestName' => $orderModel->guestUser?->name,
            'invoiceUrl' => InvoiceDownload::url($orderModel),
            'notifyUrl' => route('checkout.receipt.notify', $orderModel->id),
            'emailSent' => false,
            'emailPending' => true,
            'metaPurchase' => $metaPurchase,
            'order' => $orderModel,
        ]);
    }

    public function notifyReceipt(int $order)
    {
        $this->authorizeReceipt($order);

        $cacheKey = 'order-confirmation-sent-'.$order;
        if (! cache()->add($cacheKey, 1, now()->addDay())) {
            return response()->json(['ok' => true]);
        }

        try {
            (new SendOrderConfirmation($order))->handle();
        } catch (\Throwable $e) {
            cache()->forget($cacheKey);
            report($e);

            return response()->json(['ok' => false, 'message' => 'Failed to send confirmation email.'], 500);
        }

        return response()->json(['ok' => true]);
    }

    protected function authorizeReceipt(int $orderId): void
    {
        if ((int) session('placed_order_id') === $orderId) {
            return;
        }

        if (Auth::check() && orders::where('id', $orderId)->where('user_id', Auth::id())->exists()) {
            return;
        }

        abort(403);
    }

    public function receiptInvoice(Request $request, int $order, PdfService $pdf, ?string $expires = null, ?string $hmac = null)
    {
        $pathOk = $expires !== null && $hmac !== null && InvoiceDownload::isValid($order, $expires, $hmac);
        $queryOk = $request->hasValidSignature();

        if (! $pathOk && ! $queryOk) {
            abort(403);
        }

        $orderModel = orders::findOrFail($order);

        return $pdf->streamInvoice($orderModel);
    }

    private function renderAuthIndex()
    {
        $cartItems = shoppingCart::with('product.productImages', 'productItems')
            ->where('user_id', Auth::id())
            ->get();

        $savedAddresses = addresses::where('user_id', Auth::id())
            ->orderByDesc('is_default')
            ->orderByDesc('updated_at')
            ->get();

        return view('checkout.address', array_merge(
            $this->checkoutViewData($cartItems, Auth::id()),
            compact('savedAddresses')
        ));
    }

    private function renderGuestIndex()
    {
        [$cartItems, $subtotal] = $this->buildGuestCartViewData();

        return view('checkout.address', array_merge(
            $this->checkoutViewData($cartItems, null, $subtotal),
            ['savedAddresses' => collect()]
        ));
    }

    protected function checkoutViewData($cartItems, ?int $userId, ?float $guestSubtotal = null): array
    {
        $subtotal = $guestSubtotal ?? $cartItems->sum(function ($item) {
            return $this->lineTotal($item->product ?? null, (int) ($item->quantity ?? 1));
        });

        // Mirrors the cart page: an unusable session code is purged on render so
        // it can never be re-submitted from the hidden field, including when
        // JavaScript is unavailable. Valid codes are untouched.
        $sessionPromo = session('promo_code');
        if ($sessionPromo && ! discountCodes::findUsable($sessionPromo)) {
            session()->forget('promo_code');
        }

        $promoCode = old('promo_code') ?? session('promo_code');

        $totals = $this->checkoutTotals((float) $subtotal, old('city'), $promoCode);

        $checkoutToken = session('checkout_token') ?? Str::uuid()->toString();
        session(['checkout_token' => $checkoutToken]);

        return array_merge($totals, [
            'cartItems' => $cartItems,
            'checkoutToken' => $checkoutToken,
        ]);
    }

    /**
     * Authoritative checkout arithmetic, shared by the checkout page and the
     * promo preview endpoint.
     *
     * A code is only ever resolved through discountCodes::findUsable() (the
     * same lookup the cart page and order placement use) and every money
     * operation goes through ShippingService, so the preview and the final
     * order cannot drift apart.
     */
    protected function checkoutTotals(float $subtotal, $cityId, ?string $promoCode): array
    {
        $shipping = app(ShippingService::class);
        $city = $cityId ? Cities::find($cityId) : null;
        $promo = $promoCode ? discountCodes::findUsable($promoCode) : null;
        $discountPercent = (float) ($promo->discount_percentage ?? 0);

        $subtotal = $shipping->money($subtotal);
        $discountAmount = $shipping->money($subtotal * ($discountPercent / 100));
        $merchandise = $shipping->merchandiseAfterDiscount($subtotal, $discountPercent);
        $cityPrice = (float) ($city->price ?? 0);
        $deliveryFee = $shipping->resolveFee($cityPrice, $merchandise);
        $total = $shipping->money($merchandise + $deliveryFee);

        return [
            'subtotal' => $subtotal,
            'discountPercent' => $discountPercent,
            'discountAmount' => $discountAmount,
            'merchandise' => $merchandise,
            'deliveryFee' => $deliveryFee,
            'total' => $total,
            'promoCode' => $promo?->code,
            'freeShippingMin' => $shipping->threshold(),
            'freeShippingQualifies' => $shipping->qualifies($merchandise),
            'freeShippingRemaining' => $shipping->remainingUntilFree($merchandise),
        ];
    }

    /**
     * Preview a promo code against the current cart.
     *
     * This endpoint is read-only with respect to orders, stock and
     * order_discounts. It only records the customer's resolved choice in the
     * session (the same `promo_code` key the cart page uses) so a page reload
     * keeps showing the previewed discount. Any money value returned here is
     * calculated server-side; the client never submits an amount.
     */
    public function previewPromo(Request $request)
    {
        $validated = $request->validate([
            'promo_code' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'integer', Cities::activeIdRule()],
        ]);

        $userId = Auth::check() ? Auth::id() : null;

        if (shoppingCart::hasUnavailableLines($userId)) {
            return $this->promoPreviewResponse(null, [
                'ok' => false,
                'state_valid' => false,
                'message' => __('cart.unavailable_checkout'),
            ], 422);
        }

        [$cartItems, $guestSubtotal] = $this->cartLinesForCheckout($userId);

        if ($cartItems->isEmpty()) {
            return $this->promoPreviewResponse(null, [
                'ok' => false,
                'state_valid' => false,
                'message' => __('checkout.cart_empty'),
            ], 422);
        }

        $subtotal = $guestSubtotal ?? $cartItems->sum(function ($item) {
            return $this->lineTotal($item->product ?? null, (int) ($item->quantity ?? 1));
        });

        $cityId = $validated['city'] ?? null;
        $code = trim((string) ($validated['promo_code'] ?? ''));

        if ($code === '') {
            session()->forget('promo_code');

            return $this->promoPreviewResponse($this->checkoutTotals((float) $subtotal, $cityId, null), [
                'ok' => true,
                'state_valid' => true,
                'code' => null,
                'message' => __('checkout.promo_removed'),
            ]);
        }

        $promo = discountCodes::findUsable($code);

        if (! $promo) {
            // An unusable attempt must not replace a code that is already applied.
            // Totals are omitted so this cannot be read as a zero-discount success.
            return $this->promoPreviewResponse(null, [
                'ok' => false,
                'state_valid' => false,
                'message' => __('checkout.invalid_promo'),
            ], 422);
        }

        session(['promo_code' => $code]);

        $totals = $this->checkoutTotals((float) $subtotal, $cityId, $code);

        return $this->promoPreviewResponse($totals, [
            'ok' => true,
            'state_valid' => true,
            'code' => $promo->code,
            'message' => __('checkout.promo_applied', [
                'code' => $promo->code,
                'amount' => number_format($totals['discountAmount'], 2),
                'currency' => __('web.currency'),
            ]),
        ]);
    }

    /**
     * Cart lines used by the preview, mirroring what the checkout page renders.
     *
     * @return array{0: \Illuminate\Support\Collection, 1: float|null}
     */
    protected function cartLinesForCheckout(?int $userId): array
    {
        if ($userId) {
            return [
                shoppingCart::with('product.productImages', 'productItems')
                    ->where('user_id', $userId)
                    ->get(),
                null,
            ];
        }

        return $this->buildGuestCartViewData();
    }

    protected function promoPreviewResponse(?array $totals, array $meta, int $status = 200)
    {
        $payload = [
            'ok' => (bool) ($meta['ok'] ?? false),
            'state_valid' => (bool) ($meta['state_valid'] ?? false),
            'code' => $meta['code'] ?? null,
            'message' => $meta['message'] ?? null,
        ];

        if ($totals !== null) {
            $payload = array_merge($payload, [
                'subtotal' => $totals['subtotal'],
                'discount_percent' => $totals['discountPercent'],
                'discount_amount' => $totals['discountAmount'],
                'merchandise' => $totals['merchandise'],
                'delivery_fee' => $totals['deliveryFee'],
                'total' => $totals['total'],
                'free_shipping' => [
                    'threshold' => $totals['freeShippingMin'],
                    'qualified' => $totals['freeShippingQualifies'],
                    'remaining' => $totals['freeShippingRemaining'],
                ],
                'currency' => 'LE',
            ]);
        }

        return response()->json($payload, $status);
    }

    protected function recordOrderDiscount($order, $promo, float $discountAmount): void
    {
        if (! $promo || $discountAmount <= 0) {
            return;
        }

        orderDiscounts::create([
            'order_id' => $order->id,
            'discount_code_id' => $promo->id,
            'discount_amount' => $discountAmount,
        ]);
    }

    protected function lineTotal($product, int $quantity): float
    {
        if (! $product) {
            return 0;
        }

        return $product->discountedUnitPrice() * $quantity;
    }

    protected function buildGuestCartViewData(): array
    {
        $sessionCart = session()->get('cart', []);
        $cartItems = collect();
        $subtotal = 0;
        $combined = [];

        foreach ($sessionCart as $item) {
            $key = $item['product_id'].'_'.$item['size_id'];

            if (! isset($combined[$key])) {
                $combined[$key] = $item;
            } else {
                $combined[$key]['quantity'] += $item['quantity'];
            }
        }

        $productIds = collect($combined)->pluck('product_id')->unique()->filter()->all();
        $productsById = products::with(['productImages', 'category', 'type'])->whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($combined as $key => $item) {
            $product = $productsById->get($item['product_id']);

            if ($product && $product->isSellable()) {
                $cartItems->push((object) [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'size_id' => $item['size_id'],
                    'key' => $key,
                ]);

                $subtotal += $this->lineTotal($product, $item['quantity']);
            }
        }

        return [$cartItems, $subtotal];
    }

    protected function loadOrderWithRelations($orderId)
    {
        return orders::with([
            'user',
            'user.address',
            'guestUser',
            'guestUser.address',
            'discountCodes',
            'cities',
            'orderItems.product',
            'orderItems.productItems',
            'payments',
            'address',
        ])->findOrFail($orderId);
    }
}
