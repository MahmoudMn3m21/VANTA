<?php

namespace App\Http\Controllers;

use App\Models\discountCodes;
use App\Models\productItems;
use App\Models\products;
use App\Models\shoppingCart;
use App\Rules\ValidPromoCode;
use App\Services\AnalyticsService;
use App\Services\GuestCartMergeService;
use App\Services\MetaPixelService;
use App\Services\ShippingService;
use App\Traits\Apptraits;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CartController extends Controller
{
    use Apptraits;

    public $model = 'App\Models\shoppingCart';

    public function add(Request $request)
    {
        $this->validateCartRequest($request);

        try {
            $productItem = $this->getProductItem($request);
            $availableStock = (int) $productItem->quantity;
            $requestedQuantity = (int) $request->quantity;

            if (auth()->check()) {
                app(GuestCartMergeService::class)->mergeForUser(auth()->id());

                return $this->handleAuthCart($request, $productItem, $availableStock, $requestedQuantity);
            }

            return $this->handleGuestCart($request, $productItem, $availableStock, $requestedQuantity);
        } catch (ValidationException|HttpResponseException|HttpException $e) {
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => __('cart.add_error'),
            ], 500);
        }
    }

    private function validateCartRequest(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'size_id' => 'required|integer|exists:product_items,id',
            'quantity' => 'required|integer|min:1',
        ]);
    }

    private function getProductItem(Request $request)
    {
        $productItem = productItems::with(['products.category', 'products.type'])
            ->where('id', $request->size_id)
            ->where('products_id', $request->product_id)
            ->first();

        if (! $productItem) {
            abort(response()->json([
                'success' => false,
                'message' => __('cart.size_not_found'),
            ], 404));
        }

        $product = $productItem->products;
        if (! $product || ! $product->isSellable()) {
            abort(response()->json([
                'success' => false,
                'message' => __('cart.unavailable'),
            ], 422));
        }

        return $productItem;
    }

    private function handleAuthCart($request, $productItem, $availableStock, $requestedQuantity)
    {
        $userId = auth()->id();

        $existingCartItem = shoppingCart::where('user_id', $userId)
            ->where('products_id', $request->product_id)
            ->where('size_id', $request->size_id)
            ->first();

        $existingQuantity = $existingCartItem ? $existingCartItem->quantity : 0;
        $newTotalQuantity = $existingQuantity + $requestedQuantity;

        if ($newTotalQuantity > $availableStock) {
            return $this->stockLimitResponse($productItem, $availableStock);
        }

        if ($existingCartItem) {
            $existingCartItem->quantity = $newTotalQuantity;
            $existingCartItem->save();
            $message = __('cart.quantity_updated_item');
        } else {
            shoppingCart::create([
                'user_id' => $userId,
                'products_id' => $request->product_id,
                'size_id' => $request->size_id,
                'quantity' => $requestedQuantity,
            ]);
            $message = __('cart.added');
        }

        $cartCount = shoppingCart::where('user_id', $userId)->count();

        $meta = $this->trackAddToCart($request, (int) $request->product_id, (int) $requestedQuantity);

        return response()->json([
            'success' => true,
            'message' => $message,
            'cartCount' => $cartCount,
            'meta' => $meta,
        ]);
    }

    private function handleGuestCart($request, $productItem, $availableStock, $requestedQuantity)
    {
        $cart = session()->get('cart', []);
        $baseKey = $request->product_id.'_'.$request->size_id;

        $existingKey = collect($cart)->search(function ($item) use ($request) {
            return $item['product_id'] == $request->product_id && $item['size_id'] == $request->size_id;
        });

        $key = is_string($existingKey) ? $existingKey : $baseKey;

        $existingQuantity = isset($cart[$key]) ? $cart[$key]['quantity'] : 0;
        $newTotalQuantity = $existingQuantity + $requestedQuantity;

        if ($newTotalQuantity > $availableStock) {
            return $this->stockLimitResponse($productItem, $availableStock);
        }

        $cart[$key] = [
            'product_id' => $request->product_id,
            'size_id' => $request->size_id,
            'quantity' => $newTotalQuantity,
            'name' => optional($productItem->products)->name,
            'price' => $productItem->products->price,
            'sale' => $productItem->products->sale,
            'key' => $key,
        ];

        session()->put('cart', $cart);

        $meta = $this->trackAddToCart($request, (int) $request->product_id, (int) $requestedQuantity);

        return response()->json([
            'success' => true,
            'message' => __('cart.added'),
            'cartCount' => count($cart),
            'meta' => $meta,
        ]);
    }

    private function trackAddToCart(Request $request, int $productId, int $quantity): array
    {
        try {
            app(AnalyticsService::class)->recordEvent(
                AnalyticsService::EVENT_ADD_TO_CART,
                $request,
                ['qty' => $quantity],
                $productId
            );

            $product = products::find($productId);
            if (! $product) {
                return [];
            }

            $meta = app(MetaPixelService::class);
            $payload = $meta->productCustomData($product, $quantity);
            $meta->sendCapi('AddToCart', $payload, $request);

            return $payload;
        } catch (\Throwable $e) {
            report($e);

            return [];
        }
    }

    private function stockLimitResponse($productItem, $availableStock)
    {
        return response()->json([
            'success' => false,
            'message' => __('cart.stock_limit', ['count' => $availableStock]),
        ]);
    }

    public function index()
    {
        if (auth()->check()) {
            return $this->renderAuthCart();
        }

        return $this->renderGuestCart();
    }

    public function applyPromo(Request $request)
    {
        $code = trim((string) $request->input('promo_code', ''));

        if ($code === '') {
            if (! session('promo_code')) {
                return redirect()->route('cart.index')->with('error', __('cart.promo_required'));
            }

            session()->forget('promo_code');

            return redirect()->route('cart.index')->with('success', __('cart.promo_removed'));
        }

        $request->merge(['promo_code' => $code]);
        $request->validate([
            'promo_code' => ['required', 'string', 'max:50', new ValidPromoCode],
        ]);

        $promo = discountCodes::findUsable($code);
        if (! $promo) {
            return redirect()->route('cart.index')->with('error', __('checkout.invalid_promo'));
        }

        session(['promo_code' => $code]);

        return redirect()->route('cart.index')->with('success', __('cart.promo_applied', ['percent' => $promo->discount_percentage]));
    }

    private function resolvedPromo(): ?discountCodes
    {
        $code = session('promo_code');
        if (! $code) {
            return null;
        }

        $promo = discountCodes::findUsable($code);
        if (! $promo || ! (new ValidPromoCode)->passes('promo_code', $code)) {
            session()->forget('promo_code');

            return null;
        }

        return $promo;
    }

    private function cartTotals(?int $userId): array
    {
        $shipping = app(ShippingService::class);
        $cart = new shoppingCart;
        $subtotal = $cart->subtotal($userId);
        $promo = $this->resolvedPromo();
        $discountPercent = (float) ($promo->discount_percentage ?? 0);
        $discountAmount = $shipping->money($subtotal * ($discountPercent / 100));
        $merchandise = $shipping->merchandiseAfterDiscount($subtotal, $discountPercent);

        return array_merge([
            'subtotal' => $subtotal,
            'total' => $merchandise,
            'discountPercent' => $discountPercent,
            'discountAmount' => $discountAmount,
            'appliedPromo' => $promo?->code ?? session('promo_code'),
            'featuredProducts' => $this->featuredProducts(),
        ], $this->cartShippingHints($merchandise));
    }

    private function cartShippingHints(float $merchandise): array
    {
        $shipping = app(ShippingService::class);

        return [
            'freeShippingMin' => $shipping->threshold(),
            'freeShippingQualifies' => $shipping->qualifies($merchandise),
            'freeShippingRemaining' => $shipping->remainingUntilFree($merchandise),
        ];
    }

    private function featuredProducts()
    {
        return products::with(['productImages', 'productItems'])
            ->sellable()
            ->orderByDesc('is_highest')
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();
    }

    private function renderAuthCart()
    {
        $cartItems = shoppingCart::with(['product.productImages', 'product.category', 'product.type', 'product.season', 'productItems'])
            ->where('user_id', auth()->id())
            ->get();

        $cartItems->each(function ($item) {
            $variant = $item->productItems;
            if ($variant && (int) $variant->products_id !== (int) $item->products_id) {
                $variant = null;
            }
            $item->isUnavailable = ! shoppingCart::isPurchasable($item->product, $variant);
        });

        $purchasableCount = $cartItems->filter(fn ($item) => empty($item->isUnavailable))->count();

        return view('cart.index', array_merge(
            $this->cartTotals(auth()->id()),
            compact('cartItems', 'purchasableCount')
        ));
    }

    private function renderGuestCart()
    {
        $cartItems = shoppingCart::guestLines();
        $purchasableCount = $cartItems->filter(fn ($item) => empty($item->isUnavailable))->count();

        return view('cart.index', array_merge(
            $this->cartTotals(null),
            compact('cartItems', 'purchasableCount')
        ));
    }

    public function delete($id)
    {
        if (! auth()->check()) {
            return redirect()->route('login')->with('error', __('cart.login_required'));
        }

        $cartItem = shoppingCart::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (! $cartItem) {
            return redirect()->back()->with('error', __('cart.delete_failed'));
        }

        $cartItem->delete();

        return redirect()->back()->with('success', __('cart.item_deleted'));
    }

    public function deleteGuest(Request $request, $key)
    {
        $guestCart = Session::get('cart', []);

        if (isset($guestCart[$key])) {
            unset($guestCart[$key]);
            Session::put('cart', $guestCart);

            return redirect()->back()->with('success', __('cart.item_deleted'));
        }

        return redirect()->back()->with('error', __('cart.item_not_found'));
    }

    public function updateQuantity(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cartItem = shoppingCart::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $productItem = productItems::with(['products.category', 'products.type'])
            ->where('id', $cartItem->size_id)
            ->where('products_id', $cartItem->products_id)
            ->firstOrFail();

        $product = $productItem->products;
        if (! $product || ! $product->isSellable()) {
            return redirect()->back()->with('error', __('cart.unavailable'));
        }

        if ((int) $request->quantity > (int) $productItem->quantity) {
            return redirect()->back()->with('error', __('cart.stock_limit', ['count' => $productItem->quantity]));
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->back()->with('success', __('cart.quantity_updated'));
    }

    public function updateGuestQuantity(Request $request, $key)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $guestCart = Session::get('cart', []);

        if (! isset($guestCart[$key])) {
            return redirect()->back()->with('error', __('cart.item_not_found'));
        }

        $item = $guestCart[$key];
        $productItem = productItems::with(['products.category', 'products.type'])
            ->where('id', $item['size_id'])
            ->where('products_id', $item['product_id'])
            ->first();

        $product = $productItem?->products;
        if (! $productItem || ! $product || ! $product->isSellable()) {
            return redirect()->back()->with('error', __('cart.unavailable'));
        }

        if ((int) $request->quantity > (int) $productItem->quantity) {
            return redirect()->back()->with('error', __('cart.stock_limit', ['count' => (int) $productItem->quantity]));
        }

        $guestCart[$key]['quantity'] = $request->quantity;
        Session::put('cart', $guestCart);

        return redirect()->back()->with('success', __('cart.quantity_updated'));
    }
}
