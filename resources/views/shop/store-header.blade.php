<header class="store-header">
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
        <a href="{{ url('/') }}"><img class="store-logo" src="{{ asset('uploads/Royaltech-Original-1.png') }}" alt="RoyalTech Computers Limited"></a>
        <form role="search" id="search" action="{{ url('e-commerce') }}#catalog">
            <input type="search" name="q" aria-label="Search products" placeholder="Search for laptops, desktops, accessories…">
            <button aria-label="Search"><i class="fa fa-search"></i></button>
        </form>
        <div class="tools">
            <button id="wishlist" aria-pressed="false"><i class="fa fa-heart-o"></i>Wishlist</button>
            <a class="store-cart" aria-label="View shopping cart" href="{{ route('cart.list') }}">
                <i class="fa fa-shopping-cart"><b id="count">{{ Cart::getTotalQuantity() }}</b></i>
                <span><strong>My Cart</strong><br><span id="total">KES {{ number_format(Cart::getTotal(),2) }}</span></span>
            </a>
        </div>
    </div>
    <nav class="navy" aria-label="Shop navigation">
        <div class="wrap store-nav">
            <details class="categories">
                <summary><i class="fa fa-bars"></i> All Categories</summary>
                <div class="store-panel">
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
                    <div class="store-panel">
                        @foreach($services as $service)
                            <a href="{{ route('center-of-excellence', service_slug($service->slung)) }}">{{ $service->title }}</a>
                        @endforeach
                    </div>
                </details>
                <a aria-current="page" href="{{ url('e-commerce') }}#catalog"><i class="fa fa-shopping-cart"></i> Shop Online</a>
                <a href="{{ url('laptops-for-hire') }}"><i class="fa fa-laptop"></i> Hire a Laptop</a>
                <a href="{{ url('contact-us') }}"><i class="fa fa-phone"></i> Contact Us</a>
            </div>
        </div>
    </nav>
</header>
