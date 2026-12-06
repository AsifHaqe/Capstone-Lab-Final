@extends('layouts.store')

@section('title', 'Your cart')

@section('content')
    <section class="cart-page">
        <div class="cart-heading">
            <span class="eyebrow">ALL YOUR GOOD STUFF</span>
            <h1>Your cart<span class="brand-period">.</span></h1>
            <p>Your picks are saved to your account, so they’ll be here when you get back.</p>
        </div>

        @if ($cartItems->isEmpty())
            <div class="empty-cart">
                <div class="empty-cart-icon">🛍️</div>
                <h2>Your cart is ready for something tasty.</h2>
                <p>Take a look at the menu and add a favorite.</p>
                <a class="button" href="{{ route('store') }}#menu">Browse the menu</a>
            </div>
        @else
            @php($total = $cartItems->sum(fn ($cartItem) => (float) $cartItem->foodItem->price * $cartItem->quantity))
            <div class="cart-layout">
                <div class="cart-items">
                    @foreach ($cartItems as $cartItem)
                        <article class="cart-item">
                            @if ($cartItem->foodItem->image_url)
                                <img src="{{ $cartItem->foodItem->image_url }}" alt="" class="cart-item-image">
                            @else
                                <div class="cart-item-image cart-item-placeholder" aria-hidden="true">🍽️</div>
                            @endif
                            <div class="cart-item-info">
                                <span class="food-category cart-item-category">{{ $cartItem->foodItem->category }}</span>
                                <h2>{{ $cartItem->foodItem->name }}</h2>
                                <span class="cart-item-price">৳{{ number_format((float) $cartItem->foodItem->price, 0) }} each</span>
                            </div>
                            <form class="quantity-form" method="POST" action="{{ route('cart.update', $cartItem) }}">
                                @csrf
                                @method('PATCH')
                                <label for="quantity-{{ $cartItem->id }}">Qty</label>
                                <input id="quantity-{{ $cartItem->id }}" type="number" name="quantity" min="1" max="99" value="{{ $cartItem->quantity }}">
                                <button class="text-link" type="submit">Update</button>
                            </form>
                            <strong class="cart-line-total">৳{{ number_format((float) $cartItem->foodItem->price * $cartItem->quantity, 0) }}</strong>
                            <form method="POST" action="{{ route('cart.destroy', $cartItem) }}">
                                @csrf
                                @method('DELETE')
                                <button class="remove-button" type="submit" aria-label="Remove {{ $cartItem->foodItem->name }}">×</button>
                            </form>
                        </article>
                    @endforeach
                </div>
                <aside class="order-summary">
                    <h2>Order summary</h2>
                    <div class="summary-row"><span>Items ({{ $cartItems->sum('quantity') }})</span><span>৳{{ number_format($total, 0) }}</span></div>
                    <div class="summary-total"><span>Total</span><strong>৳{{ number_format($total, 0) }}</strong></div>
                    <p class="summary-note">Your cart is saved to your account. Checkout can be added whenever you’re ready.</p>
                    <a class="button button-full" href="{{ route('store') }}#menu">Keep browsing</a>
                </aside>
            </div>
        @endif
    </section>
@endsection
