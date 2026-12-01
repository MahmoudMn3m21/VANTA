<?php

namespace Tests\Feature;

use App\Models\discountCodes;
use App\Models\orderDiscounts;
use App\Models\orders;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesStorefrontCatalog;
use Tests\TestCase;

class PromoCodeTest extends TestCase
{
    use CreatesStorefrontCatalog;
    use RefreshDatabase;

    public function test_valid_code_is_applied_to_the_session(): void
    {
        $this->makePromo(['code' => 'SAVE10', 'discount_percentage' => 10]);

        $this->post(route('cart.promo'), ['promo_code' => 'SAVE10'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('success');

        $this->assertSame('SAVE10', session('promo_code'));
    }

    public function test_code_with_surrounding_whitespace_is_trimmed(): void
    {
        $this->makePromo(['code' => 'SAVE10']);

        $this->post(route('cart.promo'), ['promo_code' => '  SAVE10  '])
            ->assertRedirect(route('cart.index'));

        $this->assertSame('SAVE10', session('promo_code'));
    }

    public function test_expired_code_is_rejected(): void
    {
        $this->makePromo([
            'code' => 'EXPIRED',
            'expiry_date' => now()->subDay()->toDateString(),
        ]);

        $this->from(route('cart.index'))
            ->post(route('cart.promo'), ['promo_code' => 'EXPIRED'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors('promo_code');

        $this->assertNull(session('promo_code'));
    }

    public function test_inactive_code_is_rejected(): void
    {
        $this->makePromo(['code' => 'OFF', 'is_active' => 0]);

        $this->from(route('cart.index'))
            ->post(route('cart.promo'), ['promo_code' => 'OFF'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors('promo_code');

        $this->assertNull(session('promo_code'));
    }

    public function test_unknown_code_is_rejected(): void
    {
        $this->from(route('cart.index'))
            ->post(route('cart.promo'), ['promo_code' => 'NOPE'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors('promo_code');

        $this->assertNull(session('promo_code'));
    }

    public function test_submitting_an_empty_code_removes_an_applied_promo(): void
    {
        $this->withSession(['promo_code' => 'SAVE10'])
            ->post(route('cart.promo'), ['promo_code' => ''])
            ->assertRedirect(route('cart.index'));

        $this->assertNull(session('promo_code'));
    }

    public function test_expired_code_is_cleared_when_rendering_the_cart(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product);
        $this->makePromo([
            'code' => 'EXPIRED',
            'expiry_date' => now()->subDay()->toDateString(),
        ]);

        $this->withSession([
            'cart' => $this->guestCartPayload($product, $size),
            'promo_code' => 'EXPIRED',
        ])->get(route('cart.index'))->assertOk();

        $this->assertNull(session('promo_code'));
    }

    public function test_checkout_applies_the_promo_and_records_the_discount(): void
    {
        $product = $this->makeProduct(null, ['price' => 200, 'sale' => 0]);
        $size = $this->makeSize($product);
        $city = $this->makeCity(['price' => 40]);
        $promo = $this->makePromo(['code' => 'SAVE10', 'discount_percentage' => 10]);

        $this->withSession([
            'cart' => $this->guestCartPayload($product, $size, 2),
            'checkout_token' => 'tok-promo',
        ])->post(route('checkout.order'), [
            'checkout_token' => 'tok-promo',
            'email' => 'promo@example.com',
            'full_name' => 'Promo Buyer',
            'address_line1' => '1 Promo street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000001',
            'promo_code' => 'SAVE10',
        ])->assertRedirect();

        $order = orders::firstOrFail();

        // 2 x 200 = 400, 10% off = 40, city fee 40 => 400 total.
        $this->assertSame(400.0, (float) $order->total_amount);
        $this->assertSame(40.0, (float) $order->delivery_fee);
        $this->assertSame($promo->id, (int) $order->discount_code_id);
        $this->assertDatabaseHas('order_discounts', [
            'order_id' => $order->id,
            'discount_code_id' => $promo->id,
            'discount_amount' => 40,
        ]);
        $this->assertSame(1, orderDiscounts::where('order_id', $order->id)->count());
    }

    public function test_checkout_rejects_an_expired_promo(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product);
        $city = $this->makeCity();
        $this->makePromo([
            'code' => 'EXPIRED',
            'expiry_date' => now()->subDay()->toDateString(),
        ]);

        $this->withSession([
            'cart' => $this->guestCartPayload($product, $size),
            'checkout_token' => 'tok-expired',
        ])->from(route('checkout'))->post(route('checkout.order'), [
            'checkout_token' => 'tok-expired',
            'email' => 'expired@example.com',
            'full_name' => 'Expired Buyer',
            'address_line1' => '1 Expired street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000002',
            'promo_code' => 'EXPIRED',
        ])->assertSessionHasErrors('promo_code');

        $this->assertSame(0, orders::count());
        $this->assertSame(1, discountCodes::count());
    }
}
