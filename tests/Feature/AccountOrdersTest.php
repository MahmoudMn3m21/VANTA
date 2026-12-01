<?php

namespace Tests\Feature;

use App\Models\addresses;
use App\Models\orders;
use App\Models\User;
use App\Support\OrderStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesStorefrontCatalog;
use Tests\TestCase;

class AccountOrdersTest extends TestCase
{
    use CreatesStorefrontCatalog;
    use RefreshDatabase;

    public function test_order_list_only_contains_the_signed_in_users_orders(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $other = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();

        orders::create([
            'user_id' => $user->id,
            'total_amount' => 100,
            'status' => OrderStatus::PENDING,
            'city_id' => $city->id,
        ]);
        orders::create([
            'user_id' => $other->id,
            'total_amount' => 200,
            'status' => OrderStatus::PENDING,
            'city_id' => $city->id,
        ]);

        $this->actingAs($user)
            ->get(route('account.orders'))
            ->assertOk()
            ->assertViewHas('orders', fn ($orders) => $orders->total() === 1);
    }

    public function test_user_can_open_their_own_order(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();

        $order = orders::create([
            'user_id' => $user->id,
            'total_amount' => 100,
            'status' => OrderStatus::PENDING,
            'city_id' => $city->id,
        ]);

        $this->actingAs($user)
            ->get(route('account.orders.show', $order->id))
            ->assertOk();
    }

    public function test_user_cannot_open_another_users_order(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $other = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();

        $order = orders::create([
            'user_id' => $other->id,
            'total_amount' => 100,
            'status' => OrderStatus::PENDING,
            'city_id' => $city->id,
        ]);

        $this->actingAs($user)
            ->get(route('account.orders.show', $order->id))
            ->assertNotFound();
    }

    public function test_first_stored_address_becomes_the_default(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();

        $this->actingAs($user)->post(route('account.addresses.store'), [
            'address_line1' => '12 First street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000001',
        ])->assertRedirect(route('account.addresses'));

        $this->assertDatabaseHas('addresses', [
            'user_id' => $user->id,
            'address_line1' => '12 First street',
            'is_default' => 1,
        ]);
    }

    public function test_second_address_is_not_default(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();
        $this->makeAddress($user, ['city' => (string) $city->id, 'is_default' => 1]);

        $this->actingAs($user)->post(route('account.addresses.store'), [
            'address_line1' => '99 Second street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000002',
        ])->assertRedirect();

        $this->assertSame(
            0,
            (int) addresses::where('address_line1', '99 Second street')->value('is_default')
        );
    }

    public function test_user_can_update_their_address(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();
        $address = $this->makeAddress($user, ['city' => (string) $city->id]);

        $this->actingAs($user)->put(route('account.addresses.update', $address->id), [
            'address_line1' => 'Updated street',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000003',
        ])->assertRedirect();

        $this->assertSame('Updated street', $address->fresh()->address_line1);
    }

    public function test_user_cannot_update_another_users_address(): void
    {
        $owner = User::factory()->create(['is_active' => 1]);
        $intruder = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();
        $address = $this->makeAddress($owner, ['city' => (string) $city->id]);

        $this->actingAs($intruder)->put(route('account.addresses.update', $address->id), [
            'address_line1' => 'Hijacked',
            'city' => $city->id,
            'country' => 'Egypt',
            'phone_number' => '01000000004',
        ])->assertNotFound();

        $this->assertSame('Old street 1', $address->fresh()->address_line1);
    }

    public function test_marking_an_address_default_clears_the_previous_default(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();
        $first = $this->makeAddress($user, ['city' => (string) $city->id, 'address_line1' => 'One', 'is_default' => 1]);
        $second = $this->makeAddress($user, ['city' => (string) $city->id, 'address_line1' => 'Two', 'is_default' => 0]);

        $this->actingAs($user)
            ->patch(route('account.addresses.default', $second->id))
            ->assertRedirect();

        $this->assertSame(0, (int) $first->fresh()->is_default);
        $this->assertSame(1, (int) $second->fresh()->is_default);
    }

    public function test_default_address_cannot_be_deleted(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();
        $address = $this->makeAddress($user, ['city' => (string) $city->id, 'is_default' => 1]);

        $this->actingAs($user)
            ->delete(route('account.addresses.destroy', $address->id))
            ->assertRedirect(route('account.addresses'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('addresses', ['id' => $address->id]);
    }

    public function test_deleting_an_address_clears_the_reference_on_orders(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        $city = $this->makeCity();
        $address = $this->makeAddress($user, ['city' => (string) $city->id, 'is_default' => 0]);
        $order = orders::create([
            'user_id' => $user->id,
            'total_amount' => 100,
            'status' => OrderStatus::PENDING,
            'city_id' => $city->id,
            'address_id' => $address->id,
        ]);

        $this->actingAs($user)
            ->delete(route('account.addresses.destroy', $address->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('addresses', ['id' => $address->id]);
        $this->assertNull($order->fresh()->address_id);
    }

    public function test_user_can_update_their_profile(): void
    {
        $user = User::factory()->create(['is_active' => 1]);

        $this->actingAs($user)->put(route('account.profile.update'), [
            'name' => 'New Name',
            'email' => 'new-name@example.com',
            'phone' => '01000000005',
        ])->assertRedirect(route('account.profile'));

        $user->refresh();
        $this->assertSame('New Name', $user->name);
        $this->assertSame('new-name@example.com', $user->email);
    }

    public function test_profile_cannot_take_another_users_email(): void
    {
        $user = User::factory()->create(['is_active' => 1]);
        User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($user)->from(route('account.profile'))->put(route('account.profile.update'), [
            'name' => $user->name,
            'email' => 'taken@example.com',
        ])->assertSessionHasErrors('email');
    }

    public function test_inactive_user_cannot_reach_the_account_area(): void
    {
        $user = User::factory()->create(['is_active' => 0]);

        $this->actingAs($user)
            ->get(route('account.orders'))
            ->assertRedirect(route('login'));
    }
}
