<?php

namespace Tests\Feature;

use App\Models\FoodItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_add_menu_items_to_a_cart(): void
    {
        $foodItem = $this->createFoodItem();

        $this->post(route('cart.store', $foodItem))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_cart_items_are_private_and_remain_after_logout(): void
    {
        $firstUser = User::factory()->create();
        $otherUser = User::factory()->create();
        $foodItem = $this->createFoodItem();

        $this->actingAs($firstUser)
            ->post(route('cart.store', $foodItem))
            ->assertRedirect();
        $this->actingAs($firstUser)
            ->post(route('cart.store', $foodItem))
            ->assertRedirect();

        $cartItem = $firstUser->cartItems()->firstOrFail();
        $this->assertSame(2, $cartItem->quantity);

        $this->post(route('logout'));
        $this->assertGuest();

        $this->post('/login', [
            'email' => $firstUser->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($foodItem->name)
            ->assertSee('value="2"', false);

        $this->post(route('logout'));

        $this->actingAs($otherUser)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertDontSee($foodItem->name);

        $this->actingAs($otherUser)
            ->patch(route('cart.update', $cartItem), ['quantity' => 9])
            ->assertNotFound();

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'user_id' => $firstUser->id,
            'food_item_id' => $foodItem->id,
            'quantity' => 2,
        ]);
    }

    private function createFoodItem(): FoodItem
    {
        return FoodItem::create([
            'name' => 'Test lunch',
            'slug' => 'test-lunch',
            'category' => 'Lunch',
            'description' => 'A test menu item.',
            'price' => 120,
            'is_available' => true,
        ]);
    }
}
