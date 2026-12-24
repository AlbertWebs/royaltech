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
    <link rel="stylesheet" href="{{ asset('store/header.css') }}?v={{ filemtime(public_path('store/header.css')) }}">
    <link rel="stylesheet" href="{{ asset('store/cart.css') }}?v={{ filemtime(public_path('store/cart.css')) }}">
    <script defer src="{{ asset('store/cart.js') }}?v={{ filemtime(public_path('store/cart.js')) }}"></script>
    <script defer src="{{ asset('store/header.js') }}?v={{ filemtime(public_path('store/header.js')) }}"></script>
    <script defer src="{{ asset('store/shop.js') }}?v={{ filemtime(public_path('store/shop.js')) }}"></script>
    <script>window.Tawk_API = {onLoad() { window.Tawk_API.hideWidget(); }};</script>
    @include('tawkto')
</head>
<body>
@php
    $laptop = $categories->first(fn($cat) => str_contains(strtolower($cat->title), 'laptop'));
@endphp
@include('shop.store-header')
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
            <p id="catalog-count" role="status" hidden></p>
            <button id="more" hidden>Show more products</button>
        </section>
    </div>
</main>
<footer class="navy">
    <div class="wrap footer-columns">
        <div class="footer-brand">
            <a href="{{ url('/') }}"><img src="{{ asset('uploads/Royaltech-Original-White-1.png') }}" width="205" height="84" alt="RoyalTech Computers Limited"></a>
            <p>Need help choosing a computer? Talk to our Nairobi team about buying or hiring equipment.</p>
            <a id="chat" href="https://wa.me/254724404935" target="_blank" rel="noopener"><i class="fa fa-comment"></i> Let's Chat</a>
        </div>
        <nav aria-label="Store categories">
            <h2>Shop by category</h2>
            @php($stocked = $Products->pluck('category')->unique())
            @foreach($categories->whereIn('id', $stocked->all())->take(5) as $cat)
                <button type="button" data-category="{{ $cat->id }}">{{ $cat->title }}</button>
            @endforeach
            <button type="button" data-category="">All products <i class="fa fa-angle-right"></i></button>
        </nav>
        <nav aria-label="Customer support">
            <h2>Customer support</h2>
            <a href="{{ url('contact-us') }}">Help &amp; support</a>
            <a href="https://wa.me/254724404935?text=Please%20help%20me%20track%20my%20order">Track my order</a>
            <a href="{{ route('cart.list') }}">Shopping cart</a>
            <a href="{{ url(auth()->check() ? 'dashboard' : 'login') }}">My account</a>
            <a href="{{ url('laptops-for-hire') }}">Hire a laptop</a>
        </nav>
        <div>
            <h2>Contact us</h2>
            <address>
                <a href="https://g.page/royaltech-computers-ltd?share"><i class="fa fa-map-marker"></i>Revlon Professional Plaza<br>2nd Floor, Suite 1<br>Biashara Street, Nairobi</a>
                <a href="tel:+254724404935"><i class="fa fa-phone"></i>+254 724 404 935</a>
                <a href="mailto:info@royaltech.co.ke"><i class="fa fa-envelope-o"></i>info@royaltech.co.ke</a>
            </address>
        </div>
    </div>
    <div class="wrap footer-legal">
        <span>© {{ date('Y') }} RoyalTech Computers Limited</span>
        <a href="{{ url('the-company') }}">About Us</a>
        <a href="{{ url('terms-and-conditions') }}">Terms &amp; Conditions</a>
        <a href="{{ url('privacy-policy') }}">Privacy Policy</a>
    </div>
</footer>
@include('shop.cart-feedback')
</body>
</html>
