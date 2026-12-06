@extends('layouts.store')

@section('title', 'Fresh favorites, ready when you are')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> YOUR CAMPUS, YOUR CANTEEN</span>
            <h1>Good food.<br><span>Good mood.</span></h1>
            <p>Freshly made favorites for the moments that make your day. Find your new go-to, and we’ll take it from here.</p>
            <a class="button hero-button" href="#menu">Explore the menu <span aria-hidden="true">↓</span></a>
            <div class="hero-note"><span class="note-stars">★★★★★</span><span>Made fresh when you order</span></div>
        </div>
        <div class="hero-art" role="img" aria-label="A freshly made burger with crisp lettuce">
            <div class="hero-image"></div>
            <div class="hero-sticker"><span>FRESH</span><strong>every<br>single day</strong></div>
            <div class="hero-caption"><span class="caption-icon">✳</span><span>Little things<br>made delicious.</span></div>
        </div>
        <div class="hero-decoration" aria-hidden="true">✳</div>
    </section>

    <section class="menu-section" id="menu">
        <div class="section-heading">
            <div>
                <span class="eyebrow">A LITTLE SOMETHING FOR EVERYONE</span>
                <h2>Today’s favorites<span class="brand-period">.</span></h2>
            </div>
            <p>Prepared with care, ready for your next break.</p>
        </div>

        @if ($foodItems->isEmpty())
            <div class="empty-menu">
                <span>🍽️</span>
                <h3>The menu is taking a little break.</h3>
                <p>Check back soon for something delicious.</p>
            </div>
        @else
            <div class="food-grid">
                @foreach ($foodItems as $foodItem)
                    <article class="food-card">
                        <div class="food-image-wrap">
                            @if ($foodItem->image_url)
                                <img class="food-image" src="{{ $foodItem->image_url }}" alt="{{ $foodItem->name }}" loading="lazy">
                            @else
                                <div class="food-image-placeholder" aria-hidden="true">🍽️</div>
                            @endif
                            <span class="food-category">{{ $foodItem->category }}</span>
                        </div>
                        <div class="food-card-body">
                            <div class="food-title-row">
                                <h3>{{ $foodItem->name }}</h3>
                                <span class="food-price">৳{{ number_format((float) $foodItem->price, 0) }}</span>
                            </div>
                            <p>{{ $foodItem->description }}</p>
                            @auth
                                <form method="POST" action="{{ route('cart.store', $foodItem) }}">
                                    @csrf
                                    <button class="add-button" type="submit"><span aria-hidden="true">+</span> Add to cart</button>
                                </form>
                            @else
                                <a class="add-button" href="{{ route('login') }}"><span aria-hidden="true">+</span> Log in to add</a>
                            @endauth
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="promise-strip">
        <span>✳</span>
        <p>Your favorite food, made fresh and easy.</p>
        <a href="#menu">Find something good <span aria-hidden="true">→</span></a>
    </section>
@endsection
