<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! Twitter::generate() !!}
    {!! JsonLd::generate() !!}
    @include('favicon')
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('corporate/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('store/shop.css') }}?v={{ filemtime(public_path('store/shop.css')) }}">
    <script defer src="{{ asset('store/shop.js') }}?v={{ filemtime(public_path('store/shop.js')) }}"></script>
    <script>window.Tawk_API = {onLoad() { window.Tawk_API.hideWidget(); }};</script>
    @include('tawkto')
</head>
<body>
@php
    $icons = ['laptop'=>'laptop','desktop'=>'desktop','accessor'=>'headphones','monitor'=>'desktop','print'=>'print','network'=>'wifi','camera'=>'camera','storage'=>'hdd-o','bag'=>'briefcase','audio'=>'volume-up','watch'=>'clock-o','software'=>'code'];
    $categories = $categories->sortBy(function ($cat) use ($icons) {
        $cat->icon = 'th-large';
        foreach (array_keys($icons) as $rank => $key) {
            if (str_contains(strtolower($cat->title), $key)) {
                $cat->icon = $icons[$key];
                return $rank;
            }
        }
        return 99;
    });
    $laptop = $categories->first(fn($cat) => str_contains(strtolower($cat->title), 'laptop'));
@endphp
<header>
    <div class="navy">
        <div class="wrap utility">
            <a href="tel:+254724404935"><i class="fa fa-phone"></i> +254 724 404 935</a>
            <a href="mailto:info@royaltech.co.ke"><i class="fa fa-envelope"></i> info@royaltech.co.ke</a>
            <a class="location" href="https://g.page/royaltech-computers-ltd?share"><i class="fa fa-map-marker"></i> Biashara Street, Revlon Professional Plaza</a>
            <a class="track" href="https://wa.me/254724404935?text=Please%20help%20me%20track%20my%20order"><i class="fa fa-truck"></i> Track Order</a>
            <a href="{{ url('contact-us') }}"><i class="fa fa-question-circle"></i> Help &amp; Support</a>
            <a href="{{ url(auth()->check() ? 'dashboard' : 'login') }}"><i class="fa fa-user"></i> {{ auth()->check() ? 'My Account' : 'Sign in' }}</a>
        </div>
    </div>
    <div class="wrap mast">
        <a href="{{ url('/') }}"><img class="logo" src="{{ asset('uploads/Royaltech-Original-1.png') }}" alt="RoyalTech Computers Limited"></a>
        <form role="search" id="search">
            <input type="search" aria-label="Search products" placeholder="Search for laptops, desktops, accessories…">
            <button aria-label="Search"><i class="fa fa-search"></i></button>
        </form>
        <div class="tools">
            <button id="wishlist" aria-pressed="false"><i class="fa fa-heart-o"></i>Wishlist</button>
            <a class="cart" aria-label="View shopping cart" href="{{ route('cart.list') }}">
                <i class="fa fa-shopping-cart"><b id="count">{{ Cart::getTotalQuantity() }}</b></i>
                <span><strong>My Cart</strong><br><span id="total">KES {{ number_format(Cart::getTotal(),2) }}</span></span>
            </a>
        </div>
    </div>
    <nav class="navy" aria-label="Shop navigation">
        <div class="wrap nav">
            <details class="categories">
                <summary><i class="fa fa-bars"></i> All Categories</summary>
                <div class="panel">
                    <button data-category="">All Products</button>
                    @foreach($categories as $cat)
                        <button data-category="{{ $cat->id }}">{{ $cat->title }}</button>
                    @endforeach
                </div>
            </details>
            <button id="toggle" aria-expanded="false" aria-controls="links"><i class="fa fa-bars"></i> Menu</button>
            <div id="links">
                <a href="{{ url('/') }}"><i class="fa fa-home"></i> Home</a>
                <a href="{{ url('the-company') }}">The Company</a>
                <details>
                    <summary>Center of Excellence</summary>
                    <div class="panel">
                        @foreach($services as $service)
                            <a href="{{ route('center-of-excellence', service_slug($service->slung)) }}">{{ $service->title }}</a>
                        @endforeach
                    </div>
                </details>
                <a aria-current="page" href="#catalog"><i class="fa fa-shopping-cart"></i> Shop Online</a>
                <a href="{{ url('laptops-for-hire') }}"><i class="fa fa-laptop"></i> Hire a Laptop</a>
                <a href="{{ url('contact-us') }}"><i class="fa fa-phone"></i> Contact Us</a>
            </div>
        </div>
    </nav>
</header>
<main class="wrap">
    <section class="hero" aria-label="Shop highlights">
        <button class="prev" aria-label="Previous slide"><i class="fa fa-angle-left"></i></button>
        <div class="copy" aria-live="polite">
            <small>Laptops • Desktops • Accessories</small>
            <h1>Reliable Computing<br>Solutions for Work,<br>School &amp; Business</h1>
            <p>Quality devices. Expert support. Flexible options.</p>
            <div class="actions">
                <button data-category="{{ $laptop->id ?? '' }}">{{ $laptop ? 'Shop Laptops' : 'Shop All' }} <i class="fa fa-angle-right"></i></button>
                <a href="{{ url('laptops-for-hire') }}">Hire a Laptop <i class="fa fa-angle-right"></i></a>
            </div>
        </div>
        <button class="next" aria-label="Next slide"><i class="fa fa-angle-right"></i></button>
        <div class="dots">
            @foreach(['Computers','Laptop rental','Support'] as $slide)
                <button aria-label="{{ $slide }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>
            @endforeach
        </div>
    </section>
    <div class="perks">
        @foreach([['truck','Fast & Secure Delivery','Countrywide'],['shield','Genuine Products','With Warranty'],['headphones','Expert Support','Before & After Purchase'],['laptop','Flexible Solutions','Buy • Hire • Upgrade']] as [$icon,$label,$detail])
            <div><i class="fa fa-{{ $icon }}"></i><span><strong>{{ $label }}</strong>{{ $detail }}</span></div>
        @endforeach
    </div>
    <div id="catalog">
        <aside>
            <h2>Shop by Category</h2>
            @foreach($categories as $cat)
                <button data-category="{{ $cat->id }}"><i class="fa fa-{{ $cat->icon }}"></i>{{ $cat->title }}<i class="fa fa-angle-right"></i></button>
            @endforeach
        </aside>
        <section class="results">
            <div class="heading">
                <h2 aria-live="polite">{{ $title }}</h2>
                <button id="clear" hidden>Clear</button>
                <label>Sort by <select id="sort"><option value="new">Newest</option><option value="low">Price ↑</option><option value="high">Price ↓</option><option value="az">Name A–Z</option></select></label>
            </div>
            <div class="grid">
            @foreach($Products as $item)
                @php
                    $link = url('e-commerce/product/'.$item->slung);
                    $price = (float)$item->price;
                    $old = (float)$item->price_raw;
                    $message = "Hello! I'd like to buy ".$item->name." for KES ".number_format($price,2)."\n".$link;
                @endphp
                <article data-id="{{ $item->id }}" data-cat="{{ $item->category }}" data-price="{{ $price }}">
                    <button class="save" aria-label="Save {{ $item->name }}" aria-pressed="false"><i class="fa fa-heart-o"></i></button>
                    <a href="{{ $link }}">
                        <div class="picture">
                            <span>{{ $item->pro_condition ?: 'New' }}</span>
                            @if($old > $price)<span class="sale">-{{ round(100*($old-$price)/$old) }}%</span>@endif
                            <img src="{{ asset('uploads/products/'.$item->image_one) }}" alt="" loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}">
                        </div>
                        <h3>{{ $item->name }}</h3>
                    </a>
                    <div class="price">KES {{ number_format($price) }} @if($old > $price)<del>KES {{ number_format($old) }}</del>@endif</div>
                    <div class="actions">
                        <button data-add="{{ url('e-commerce/shopping-cart/add-to-cart/'.$item->id) }}"><i class="fa fa-shopping-cart"></i> Add to Cart</button>
                        <a href="https://wa.me/254724404935?text={{ rawurlencode($message) }}" target="_blank" rel="noopener" title="Buy on WhatsApp">Buy Now</a>
                    </div>
                </article>
            @endforeach
            </div>
            <p id="empty" hidden>No matching products. Try another category or search.</p>
            <button id="more" hidden>Show more products</button>
        </section>
    </div>
</main>
<footer class="navy"><div class="wrap">
    <strong>© {{ date('Y') }} RoyalTech Computers Limited</strong>
    <a href="{{ url('contact-us') }}">Contact Us</a>
    <a href="{{ url('terms-and-conditions') }}">Terms &amp; Conditions</a>
    <a href="{{ url('privacy-policy') }}">Privacy Policy</a>
</div></footer>
<a id="chat" href="https://wa.me/254724404935" target="_blank" rel="noopener"><i class="fa fa-comment"></i> Let's Chat</a>
<template id="cart-confirmation">
    <div class="cart-toast">
        <img alt="">
        <div>
            <strong><i class="fa fa-check-circle" aria-hidden="true"></i> Added to your cart</strong>
            <p></p>
            <a href="{{ route('cart.list') }}">View Cart <span aria-hidden="true">→</span></a>
        </div>
        <button aria-label="Dismiss cart notification">×</button>
    </div>
</template>
<div id="notice" role="status" aria-atomic="true"></div>
</body>
</html>
