<?php

namespace Tests\Feature;

use App\Models\shoppingCart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesStorefrontCatalog;
use Tests\TestCase;

class CartTest extends TestCase
{
    use CreatesStorefrontCatalog;
    use RefreshDatabase;

    public function test_guest_can_add_an_item_to_the_cart(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product);

        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 1,
        ])->assertOk()->assertJson([
            'success' => true,
            'cartCount' => 1,
        ]);

        $cart = session('cart');
        $this->assertCount(1, $cart);
        $this->assertSame(1, (int) reset($cart)['quantity']);
    }

    public function test_guest_adding_the_same_variant_twice_increments_one_line(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product);

        $payload = [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 1,
        ];

        $this->postJson('/cart/add', $payload)->assertOk();
        $this->postJson('/cart/add', $payload)->assertOk()->assertJson(['cartCount' => 1]);

        $cart = session('cart');
        $this->assertCount(1, $cart);
        $this->assertSame(2, (int) reset($cart)['quantity']);
    }

    public function test_guest_cannot_add_more_than_available_stock(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product, ['quantity' => 1]);

        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 2,
        ])->assertOk()->assertJson(['success' => false]);

        $this->assertSame([], session('cart', []));
    }

    public function test_guest_quantity_is_capped_across_repeated_adds(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product, ['quantity' => 2]);

        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 2,
        ])->assertJson(['success' => true]);

        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 1,
        ])->assertJson(['success' => false]);

        $cart = session('cart');
        $this->assertSame(2, (int) reset($cart)['quantity']);
    }

    public function test_authenticated_user_cart_is_persisted_to_the_database(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $product = $this->makeProduct();
        $size = $this->makeSize($product);

        $this->actingAs($user)->postJson('/cart/add', [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 2,
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('shopping_cart', [
            'user_id' => $user->id,
            'products_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 2,
        ]);
    }

    public function test_authenticated_user_adding_twice_updates_the_existing_line(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $product = $this->makeProduct();
        $size = $this->makeSize($product, ['quantity' => 5]);

        $this->actingAs($user)->postJson('/cart/add', [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 2,
        ])->assertJson(['success' => true]);

        $this->actingAs($user)->postJson('/cart/add', [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 1,
        ])->assertJson(['success' => true, 'cartCount' => 1]);

        $this->assertSame(1, shoppingCart::where('user_id', $user->id)->count());
        $this->assertSame(3, (int) shoppingCart::where('user_id', $user->id)->value('quantity'));
    }

    public function test_authenticated_user_cannot_exceed_available_stock(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $product = $this->makeProduct();
        $size = $this->makeSize($product, ['quantity' => 2]);

        shoppingCart::create([
            'user_id' => $user->id,
            'products_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)->postJson('/cart/add', [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 1,
        ])->assertJson(['success' => false]);

        $this->assertSame(2, (int) shoppingCart::where('user_id', $user->id)->value('quantity'));
    }

    public function test_guest_can_delete_a_line(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product);
        $payload = $this->guestCartPayload($product, $size);
        $key = array_key_first($payload);

        $this->withSession(['cart' => $payload])
            ->post(route('cart.guest.delete', $key))
            ->assertRedirect();

        $this->assertSame([], session('cart'));
    }

    public function test_guest_quantity_update_respects_stock(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product, ['quantity' => 3]);
        $payload = $this->guestCartPayload($product, $size);
        $key = array_key_first($payload);

        $this->withSession(['cart' => $payload])
            ->post(route('cart.guest.update', $key), ['quantity' => 2])
            ->assertRedirect();

        $this->assertSame(2, (int) session("cart.$key.quantity"));

        $this->post(route('cart.guest.update', $key), ['quantity' => 9])->assertRedirect();
        $this->assertSame(2, (int) session("cart.$key.quantity"));
    }

    public function test_user_cannot_delete_another_users_cart_line(): void
    {
        $owner = User::factory()->create(['is_active' => 1]);
        $intruder = User::factory()->create(['is_active' => 1]);
        $product = $this->makeProduct();
        $size = $this->makeSize($product);

        $line = shoppingCart::create([
            'user_id' => $owner->id,
            'products_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 1,
        ]);

        $this->actingAs($intruder)
            ->delete(route('cart.delete', $line->id))
            ->assertRedirect();

        $this->assertDatabaseHas('shopping_cart', ['id' => $line->id]);
    }

    public function test_user_can_delete_their_own_cart_line(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $product = $this->makeProduct();
        $size = $this->makeSize($product);

        $line = shoppingCart::create([
            'user_id' => $user->id,
            'products_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->delete(route('cart.delete', $line->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('shopping_cart', ['id' => $line->id]);
    }

    public function test_cart_page_is_rendered_for_guests_and_users(): void
    {
        $product = $this->makeProduct();
        $size = $this->makeSize($product);

        $this->withSession(['cart' => $this->guestCartPayload($product, $size)])
            ->get(route('cart.index'))
            ->assertOk();

        $user = User::factory()->create(['is_active' => 1]);
        shoppingCart::create([
            'user_id' => $user->id,
            'products_id' => $product->id,
            'size_id' => $size->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->get(route('cart.index'))->assertOk();
    }
}
