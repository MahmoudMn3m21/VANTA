<?php

namespace Tests\Feature;

use App\Models\addresses;
use App\Models\GuestUser;
use App\Models\orderItems;
use App\Models\orders;
use App\Models\shoppingCart;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\OrderStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesStorefrontCatalog;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use CreatesStorefrontCatalog;
    use RefreshDatabase;

    public function test_guest_checkout_creates_order_and_clears_the_cart(): void
    {
        $product = $this->makeProduct(null, ['price' => 200, 'sale' => 0]);
        $size = $this->makeSize($product, ['quantity' => 5]);
        $city = $this->makeCity(['price' => 40]);

        $response = $this->withSession([
            'cart' => $this->guestCartPayload($product, $size, 2),
            'checkout_token' => 'tok-guest',
        ])->post(route('checkout.order'), [
            'checkout_token' => 'tok-guest',
            'email' => 'guest@example.com',
            'full_name' => 'Guest Buyer',
            'address_line1' => '1 Guest street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000123',
        ]);

        $order = orders::firstOrFail();
        $response->assertRedirect(route('checkout.receipt', $order->id));

        $this->assertNull($order->user_id);
        $this->assertNotNull($order->guest_id);
        $this->assertSame(440.0, (float) $order->total_amount);
        $this->assertSame(40.0, (float) $order->delivery_fee);
        $this->assertSame(OrderStatus::PENDING, $order->status);
        $this->assertSame($city->id, (int) $order->city_id);

        $guest = GuestUser::firstOrFail();
        $this->assertSame('guest@example.com', $guest->email);
        $this->assertDatabaseHas('addresses', [
            'id' => $order->address_id,
            'guest_id' => $guest->id,
        ]);

        $this->assertSame(1, orderItems::where('orders_id', $order->id)->count());
        $this->assertSame(3, (int) $size->fresh()->quantity);
        $this->assertDatabaseHas('payments', [
            'orders_id' => $order->id,
            'amount' => 440,
        ]);

        $this->assertSame([], session('cart', []));
        $this->assertSame($order->id, (int) session('placed_order_id'));
        $this->assertNull(session('checkout_token'));
    }

    public function test_authenticated_checkout_attaches_order_to_the_user(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $product = $this->makeProduct(null, ['price' => 150, 'sale' => 0]);
        $size = $this->makeSize($product);
        $city = $this->makeCity(['price' => 25]);

        shoppingCart::create([
            'user_id' => $user->id,
            'products_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)
            ->withSession(['checkout_token' => 'tok-auth'])
            ->post(route('checkout.order'), [
                'checkout_token' => 'tok-auth',
                'full_name' => $user->name,
                'address_line1' => '9 Auth street',
                'city' => $city->id,
                'country' => 'Egypt',
                'phone_number' => '01100000123',
            ])->assertRedirect();

        $order = orders::firstOrFail();
        $this->assertSame($user->id, (int) $order->user_id);
        $this->assertSame(325.0, (float) $order->total_amount);
        $this->assertSame(0, shoppingCart::where('user_id', $user->id)->count());

        $address = addresses::findOrFail($order->address_id);
        $this->assertSame($user->id, (int) $address->user_id);
    }

    public function test_checkout_requires_the_session_token(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product);
        $city = $this->makeCity();

        $this->withSession([
            'cart' => $this->guestCartPayload($product, $size),
            'checkout_token' => 'tok-real',
        ])->post(route('checkout.order'), [
            'checkout_token' => 'tok-fake',
            'email' => 'replay@example.com',
            'full_name' => 'Replay',
            'address_line1' => '1 Replay street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000111',
        ])->assertRedirect(route('checkout'))
            ->assertSessionHas('error');

        $this->assertSame(0, orders::count());
    }

    public function test_checkout_with_an_empty_cart_redirects_back_to_the_cart(): void
    {
        $city = $this->makeCity();

        $this->withSession(['checkout_token' => 'tok-empty'])
            ->post(route('checkout.order'), [
                'checkout_token' => 'tok-empty',
                'email' => 'empty@example.com',
                'full_name' => 'Empty',
                'address_line1' => '1 Empty street',
                'city' => $city->id,
                'country' => 'Egypt',
                'phone_number' => '01000000112',
            ])->assertRedirect(route('cart.index'));

        $this->assertSame(0, orders::count());
    }

    public function test_unavailable_product_blocks_checkout_before_an_order_is_created(): void
    {
        $product = $this->makeProduct(null, ['is_active' => 0]);
        $size = $this->makeSize($product);
        $city = $this->makeCity();

        $this->withSession([
            'cart' => $this->guestCartPayload($product, $size),
            'checkout_token' => 'tok-unavailable',
        ])->post(route('checkout.order'), [
            'checkout_token' => 'tok-unavailable',
            'email' => 'gone@example.com',
            'full_name' => 'Gone',
            'address_line1' => '1 Gone street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000113',
        ])->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        $this->assertSame(0, orders::count());
        $this->assertCount(1, session('cart'));
    }

    public function test_cart_quantity_above_stock_blocks_checkout(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product, ['quantity' => 1]);
        $city = $this->makeCity();

        $this->withSession([
            'cart' => $this->guestCartPayload($product, $size, 3),
            'checkout_token' => 'tok-stock',
        ])->post(route('checkout.order'), [
            'checkout_token' => 'tok-stock',
            'email' => 'stock@example.com',
            'full_name' => 'Stock',
            'address_line1' => '1 Stock street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000114',
        ])->assertRedirect(route('cart.index'));

        $this->assertSame(0, orders::count());
        $this->assertSame(1, (int) $size->fresh()->quantity);
    }

    public function test_free_shipping_threshold_waives_the_delivery_fee(): void
    {
        SiteSetting::current()->update(['free_shipping_min_amount' => 300]);

        $product = $this->makeProduct(null, ['price' => 200, 'sale' => 0]);
        $size = $this->makeSize($product);
        $city = $this->makeCity(['price' => 40]);

        $this->withSession([
            'cart' => $this->guestCartPayload($product, $size, 2),
            'checkout_token' => 'tok-free',
        ])->post(route('checkout.order'), [
            'checkout_token' => 'tok-free',
            'email' => 'free@example.com',
            'full_name' => 'Free Shipping',
            'address_line1' => '1 Free street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000115',
        ])->assertRedirect();

        $order = orders::firstOrFail();
        $this->assertSame(0.0, (float) $order->delivery_fee);
        $this->assertSame(400.0, (float) $order->total_amount);
    }

    public function test_order_stock_is_decremented_by_the_ordered_quantity(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product, ['quantity' => 10]);
        $city = $this->makeCity();

        $this->withSession([
            'cart' => $this->guestCartPayload($product, $size, 3),
            'checkout_token' => 'tok-stock-decrement',
        ])->post(route('checkout.order'), [
            'checkout_token' => 'tok-stock-decrement',
            'email' => 'dec@example.com',
            'full_name' => 'Dec',
            'address_line1' => '1 Dec street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000116',
        ])->assertRedirect();

        $this->assertSame(7, (int) $size->fresh()->quantity);
    }

    public function test_receipt_is_visible_to_the_owner_only(): void
    {
        $owner = User::factory()->create(['is_active' => 1]);
        $stranger = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();

        $order = orders::create([
            'user_id' => $owner->id,
            'total_amount' => 100,
            'status' => OrderStatus::PENDING,
            'city_id' => $city->id,
        ]);

        $this->actingAs($owner)->get(route('checkout.receipt', $order->id))->assertOk();
        $this->actingAs($stranger)->get(route('checkout.receipt', $order->id))->assertForbidden();
    }

    public function test_guest_receipt_is_visible_with_the_session_after_checkout(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product);
        $city = $this->makeCity();

        $this->withSession([
            'cart' => $this->guestCartPayload($product, $size),
            'checkout_token' => 'tok-receipt',
        ])->post(route('checkout.order'), [
            'checkout_token' => 'tok-receipt',
            'email' => 'receipt@example.com',
            'full_name' => 'Receipt',
            'address_line1' => '1 Receipt street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000117',
        ]);

        $order = orders::firstOrFail();

        $this->get(route('checkout.receipt', $order->id))->assertOk();
    }
}
