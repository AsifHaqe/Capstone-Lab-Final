<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\FoodItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with('foodItem')
            ->get();

        return view('cart.index', compact('cartItems'));
    }

    public function store(Request $request, FoodItem $foodItem): RedirectResponse
    {
        abort_unless($foodItem->is_available, 404);

        DB::table('cart_items')->upsert(
            [[
                'user_id' => $request->user()->id,
                'food_item_id' => $foodItem->id,
                'quantity' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]],
            ['user_id', 'food_item_id'],
            [
                'quantity' => DB::raw('cart_items.quantity + 1'),
                'updated_at' => now(),
            ]
        );

        return back()->with('status', $foodItem->name.' added to your cart.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $request->user()
            ->cartItems()
            ->whereKey($cartItem->id)
            ->firstOrFail()
            ->update(['quantity' => $validated['quantity']]);

        return back()->with('status', 'Cart updated.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $request->user()
            ->cartItems()
            ->whereKey($cartItem->id)
            ->firstOrFail()
            ->delete();

        return back()->with('status', 'Item removed from your cart.');
    }
}
