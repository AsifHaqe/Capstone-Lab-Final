<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f7f5ef">
        <title>Crumb &amp; Co. — Fresh from our oven</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('css/app.css') }}">
            <script src="{{ asset('js/app.js') }}" defer></script>
        @endif
    </head>
    <body>
        <div class="page-shell">
            <header class="topbar">
                <a class="brand" href="/" aria-label="Crumb and Co. home">
                    <span class="brand-mark" aria-hidden="true">c.</span>
                    <span class="brand-name">crumb <span>&amp;</span> co.</span>
                </a>
                <div class="topbar-note"><span class="open-dot"></span> Baked fresh, every day</div>
                <a class="topbar-cart" href="#your-order" aria-label="View your order">
                    <span aria-hidden="true">♧</span>
                    <span class="topbar-cart-label">Your order</span>
                    <span class="cart-count" id="header-cart-count">0</span>
                </a>
            </header>

            <main>
                <section class="hero" aria-labelledby="hero-title">
                    <div class="hero-copy">
                        <p class="eyebrow"><span class="eyebrow-line"></span> YOUR NEIGHBORHOOD BAKERY</p>
                        <h1 id="hero-title">A little joy,<br>fresh from <em>the oven.</em></h1>
                        <p class="hero-description">Good things are baking. Find your new favorite, add it to your bag, and make today a little sweeter.</p>
                        <a class="hero-link" href="#menu">Explore the menu <span aria-hidden="true">↓</span></a>
                    </div>
                    <div class="hero-art" aria-hidden="true">
                        <span class="hero-spark hero-spark-one">✳</span>
                        <span class="hero-spark hero-spark-two">✳</span>
                        <div class="hero-plate">
                            <span class="hero-food">🥐</span>
                            <span class="hero-food-secondary">🍓</span>
                        </div>
                        <span class="hero-sticker">made<br>with love</span>
                        <span class="hero-caption">A fresh start to your day</span>
                    </div>
                </section>

                <section class="menu-section" id="menu" aria-labelledby="menu-title">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow"><span class="eyebrow-line"></span> THE GOOD STUFF</p>
                            <h2 id="menu-title">Made fresh. <em>Made for you.</em></h2>
                        </div>
                        <label class="search-box">
                            <span class="search-icon" aria-hidden="true">⌕</span>
                            <span class="visually-hidden">Search the menu</span>
                            <input id="menu-search" type="search" placeholder="Find something lovely..." autocomplete="off">
                        </label>
                    </div>

                    <div class="menu-layout">
                        <div class="menu-content">
                            <nav class="category-list" aria-label="Menu categories">
                                <button class="category-button active" type="button" data-category="All" aria-pressed="true">Everything <span>08</span></button>
                                <button class="category-button" type="button" data-category="Pastries" aria-pressed="false">Pastries</button>
                                <button class="category-button" type="button" data-category="Pizza" aria-pressed="false">Pizza</button>
                                <button class="category-button" type="button" data-category="Burgers" aria-pressed="false">Burgers</button>
                                <button class="category-button" type="button" data-category="Drinks" aria-pressed="false">Drinks</button>
                            </nav>
                            <div class="product-grid" id="product-grid" aria-live="polite"></div>
                            <p class="no-results" id="no-results" hidden>Nothing on the menu just yet. Try another search.</p>
                        </div>

                        <aside class="order-card" id="your-order" aria-labelledby="order-title">
                            <div class="order-heading">
                                <div>
                                    <p class="eyebrow">THE GOODIES</p>
                                    <h3 id="order-title">Your order <span class="order-count" id="order-count">(0)</span></h3>
                                </div>
                                <span class="order-icon" aria-hidden="true">✳</span>
                            </div>
                            <div class="order-items" id="order-items" aria-live="polite">
                                <div class="empty-order">
                                    <span class="empty-order-icon" aria-hidden="true">🧺</span>
                                    <p>Your bag is taking a little nap.</p>
                                    <span>Add something delicious to wake it up.</span>
                                </div>
                            </div>
                            <div class="order-summary">
                                <div class="summary-row"><span>Subtotal</span><span id="subtotal">৳0</span></div>
                                <div class="summary-row"><span>Packaging</span><span class="included-label">On us</span></div>
                                <div class="summary-total"><span>Total</span><span id="total">৳0</span></div>
                                <button class="snapshot-button" id="snapshot-button" type="button" disabled>
                                    <span aria-hidden="true">▧</span> Save order snapshot
                                </button>
                                <p class="snapshot-hint" id="snapshot-hint">Your order summary, ready to keep or share.</p>
                            </div>
                            <p class="order-note"><span aria-hidden="true">♡</span> Every order is made with a little extra love.</p>
                        </aside>
                    </div>
                </section>
            </main>

            <footer class="footer">
                <a class="brand footer-brand" href="/"><span class="brand-mark" aria-hidden="true">c.</span><span class="brand-name">crumb <span>&amp;</span> co.</span></a>
                <p>A little joy, baked fresh every day.</p>
                <span>Made with ♡ in the neighborhood</span>
            </footer>
        </div>
    </body>
</html>
