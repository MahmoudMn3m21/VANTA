<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Apptraits;
use App\Services\ShippingService;

class shoppingCart extends Model
{
    use Apptraits;
    use HasFactory;
    protected $fillable = [
        'user_id',
        'products_id',
        'size_id',
        'quantity',




    ];
    protected $table = 'shopping_cart';
    // Define the relationship with the User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function product()
    {
        return $this->belongsTo(products::class, 'products_id');
    }
    public function productItems()
    {
        return $this->belongsTo(productItems::class, 'size_id');
    }

    // Calculate the total price for a specific user
    public function totalPrice($userId = null, $cityPrice, $promoCode = 0)
    {
        // Step 1: Retrieve the cart items (guest or authenticated user)
        $cartItems = $this->getCartItems($userId);

        // Step 2: Calculate the subtotal
        $subtotal = $this->calculateSubtotal($cartItems);

        $shipping = app(ShippingService::class);
        $afterDiscount = $shipping->merchandiseAfterDiscount((float) $subtotal, (float) $promoCode);
        $fee = $shipping->resolveFee((float) $cityPrice, $afterDiscount);

        return $shipping->money($afterDiscount + $fee);
    }

    public function merchandiseTotal($userId = null, $promoCode = 0): float
    {
        $shipping = app(ShippingService::class);
        $subtotal = $this->subtotal($userId);

        return $shipping->merchandiseAfterDiscount($subtotal, (float) $promoCode);
    }

    public function subtotal($userId = null): float
    {
        return app(ShippingService::class)->money((float) $this->calculateSubtotal($this->getCartItems($userId)));
    }

    // Get cart items for either a user or guest
    protected function getCartItems($userId)
    {
        if ($userId) {
            return $this->with(['product.category', 'product.type', 'product.season', 'productItems'])->where('user_id', $userId)->get();
        }

        return self::getGuestCartItems();
    }

    // Calculate subtotal from cart items
    protected function calculateSubtotal($items)
    {
        $total = 0;
        $sizeIds = [];

        foreach ($items as $item) {
            if ($item instanceof self) {
                continue;
            }

            $sizeId = is_array($item) ? ($item['size_id'] ?? null) : null;
            if ($sizeId) {
                $sizeIds[] = $sizeId;
            }
        }

        $variantsById = $sizeIds === []
            ? collect()
            : productItems::query()->whereIn('id', array_unique($sizeIds))->get()->keyBy('id');

        foreach ($items as $item) {
            if ($item instanceof self) {
                $product = $item->product;
                $variant = $item->productItems;
            } elseif (is_array($item)) {
                $product = ! empty($item['product_id'])
                    ? products::query()->with(['category', 'type', 'season'])->find($item['product_id'])
                    : null;
                $variant = $variantsById->get($item['size_id'] ?? null);
            } else {
                continue;
            }

            if (! self::isPurchasable($product, $variant)) {
                continue;
            }

            $quantity = (int) (is_array($item) ? ($item['quantity'] ?? 0) : ($item->quantity ?? 0));
            if ($quantity < 1) {
                continue;
            }

            $total += $product->discountedUnitPrice() * $quantity;
        }

        return $total;
    }

    // Apply promo discount
    protected function applyPromoDiscount($amount, $promoPercent)
    {
        return $amount - ($amount * $promoPercent / 100);
    }


    public static function isPurchasable($product, $variant): bool
    {
        return $product instanceof products
            && $product->isSellable()
            && $variant instanceof productItems
            && (int) $variant->products_id === (int) $product->id;
    }

    public static function purchasableLineCount(?int $userId = null): int
    {
        if ($userId) {
            return self::query()
                ->with(['product.category', 'product.type', 'product.season', 'productItems'])
                ->where('user_id', $userId)
                ->get()
                ->filter(function (self $line) {
                    $variant = $line->productItems;
                    if ($variant && (int) $variant->products_id !== (int) $line->products_id) {
                        $variant = null;
                    }

                    return self::isPurchasable($line->product, $variant);
                })
                ->count();
        }

        return self::guestLines()->filter(fn ($line) => empty($line->isUnavailable))->count();
    }

    public static function hasUnavailableLines(?int $userId = null): bool
    {
        if ($userId) {
            $lines = self::query()
                ->with(['product.category', 'product.type', 'product.season', 'productItems'])
                ->where('user_id', $userId)
                ->get();

            foreach ($lines as $line) {
                $variant = $line->productItems;
                if ($variant && (int) $variant->products_id !== (int) $line->products_id) {
                    $variant = null;
                }
                if (! self::isPurchasable($line->product, $variant)) {
                    return true;
                }
            }

            return false;
        }

        return self::guestLines()->contains(fn ($line) => ! empty($line->isUnavailable));
    }

    public static function guestLines()
    {
        $sessionCart = session()->get('cart', []);
        $combined = [];

        foreach (is_array($sessionCart) ? $sessionCart : [] as $item) {
            if (! is_array($item)) {
                continue;
            }

            $key = ($item['product_id'] ?? '').'_'.($item['size_id'] ?? '');
            if (! isset($combined[$key])) {
                $combined[$key] = $item;
                $combined[$key]['key'] = $key;
            } else {
                $combined[$key]['quantity'] = (int) ($combined[$key]['quantity'] ?? 0) + (int) ($item['quantity'] ?? 0);
            }
        }

        $productIds = collect($combined)->pluck('product_id')->filter()->unique()->all();
        $sizeIds = collect($combined)->pluck('size_id')->filter()->unique()->all();
        $productsById = products::with(['productImages', 'category', 'type', 'season'])->whereIn('id', $productIds)->get()->keyBy('id');
        $variantsById = productItems::query()->whereIn('id', $sizeIds)->get()->keyBy('id');
        $lines = collect();

        foreach ($combined as $key => $item) {
            $product = $productsById->get($item['product_id'] ?? null);
            $variant = $variantsById->get($item['size_id'] ?? null);
            if ($variant && (int) $variant->products_id !== (int) ($item['product_id'] ?? 0)) {
                $variant = null;
            }

            $lines->push((object) [
                'product' => $product,
                'quantity' => (int) ($item['quantity'] ?? 0),
                'size_id' => $item['size_id'] ?? null,
                'key' => $item['key'] ?? $key,
                'name' => $item['name'] ?? null,
                'isUnavailable' => ! self::isPurchasable($product, $variant),
            ]);
        }

        return $lines;
    }

    public static function getCartItemsByUserId($userId)
    {
        try {
            // Retrieve all cart items for the given user ID
            $cartItems = self::where('user_id', $userId)->with(['product.category', 'product.type'])->get();

            return $cartItems;

        } catch (\Exception $e) {
            // Log the error for debugging

            // Return null or an empty collection in case of error
            return collect();
        }
    }


}
