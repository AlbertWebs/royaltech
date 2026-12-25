@extends('shop.master-cart')

@push('page-styles')
    <link rel="stylesheet" href="{{ asset('commerce/css/cart.css') }}?v={{ filemtime(public_path('commerce/css/cart.css')) }}">
@endpush

@section('cart-header')
<header class="basket-header basket-wrap">
    <a href="{{ url('/') }}"><img src="{{ asset('uploads/logo-theme.png') }}" alt="RoyalTech home" width="110" height="70"></a>
    <a href="tel:+254724404935"><span>Need help?</span> <i class="fa fa-phone" aria-hidden="true"></i> 0724 404 935</a>
</header>
@endsection

@section('content')
<main class="basket">
    <div class="basket-wrap">
        <div class="basket-heading">
            <h1><i class="fa fa-shopping-cart" aria-hidden="true"></i> Shopping Cart
                <span data-count>{{ $totals['count'] }} {{ Str::plural('item', $totals['count']) }}</span>
            </h1>
            @if ($cartItems->isNotEmpty())
                <ol aria-label="Order progress">
                    <li aria-current="step">Cart</li>
                    <li>Checkout</li>
                    <li>Payment</li>
                </ol>
            @endif
        </div>

        <div class="basket-message" role="status">{{ session('success') ?? $errors->first() }}</div>
        <div class="sr-only" role="status" data-feedback></div>
        @if ($cartItems->isNotEmpty())
            <div class="basket-layout">
                <section aria-label="Products in your cart">
                    @foreach ($cartItems as $item)
                        @php($slug = $slugs->get($item->id))
                        <article class="basket-item" id="cart-item-{{ $item->id }}">
                            <div class="basket-photo">
                                @if ($item->attributes->image)
                                    <img src="{{ asset('uploads/products/'.$item->attributes->image) }}" alt="">
                                @else
                                    <i class="fa fa-image" aria-hidden="true"></i>
                                @endif
                            </div>
                            <div class="basket-name">
                                <h2>
                                    @if ($slug)
                                        <a href="{{ route('product', $slug) }}">{{ $item->name }}</a>
                                    @else
                                        {{ $item->name }}
                                    @endif
                                </h2>
                                <p>KES {{ number_format($item->price, 2) }} each</p>
                            </div>
                            <strong class="basket-line">KES {{ number_format($item->price * $item->quantity, 2) }}</strong>
                            <div class="basket-tools">
                                <form method="post" action="{{ route('updateCartQuantity', $item->id) }}" class="basket-quantity">
                                    @csrf
                                    <button type="submit" name="step" value="-1" aria-label="Decrease quantity of {{ $item->name }}" @disabled($item->quantity <= 1)>−</button>
                                    <input type="number" name="quantity" min="1" max="1000" required inputmode="numeric" value="{{ $item->quantity }}" aria-label="Quantity of {{ $item->name }}">
                                    <button type="submit" name="step" value="1" aria-label="Increase quantity of {{ $item->name }}" @disabled($item->quantity >= 1000)>+</button>
                                    <noscript><button type="submit">Update</button></noscript>
                                </form>
                                <form method="post" action="{{ route('removeCart', $item->id) }}" class="basket-remove">
                                    @csrf
                                    <button type="submit" aria-label="Remove {{ $item->name }}"><i class="fa fa-trash-o" aria-hidden="true"></i> Remove</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </section>

                <aside class="basket-summary" aria-labelledby="summary-title">
                    <h2 id="summary-title"><i class="fa fa-calculator" aria-hidden="true"></i> Order Summary</h2>
                    <dl>
                        <div><dt>Subtotal</dt><dd data-subtotal>KES {{ number_format($totals['subtotal'], 2) }}</dd></div>
                        <div>
                            <dt>Shipping <small>KES {{ number_format($totals['rate']) }} × <span data-count>{{ $totals['count'] }} {{ Str::plural('item', $totals['count']) }}</span></small></dt>
                            <dd data-shipping>KES {{ number_format($totals['shipping'], 2) }}</dd>
                        </div>
                        <div><dt>Discount</dt><dd>KES 0.00</dd></div>
                        <div><dt>VAT (0%)</dt><dd>KES 0.00</dd></div>
                        <div class="basket-total"><dt>Total</dt><dd data-total>KES {{ number_format($totals['total'], 2) }}</dd></div>
                    </dl>
                    <a class="basket-primary" href="{{ route('checkout') }}">Proceed to Checkout <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                    <a class="basket-back" href="{{ url('e-commerce') }}#catalog"><i class="fa fa-arrow-left" aria-hidden="true"></i> Continue Shopping</a>
                </aside>
            </div>
            <dialog aria-labelledby="remove-title">
                <h2 id="remove-title">Remove this item?</h2>
                <p></p>
                <form method="dialog">
                    <button value="cancel" autofocus>Keep item</button>
                    <button value="remove">Remove</button>
                </form>
            </dialog>
        @else
            <section class="basket-empty">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                <h2>Your cart is empty</h2>
                <p>Browse laptops, computers and accessories to get started.</p>
                <a class="basket-primary" href="{{ url('e-commerce') }}#catalog">Start shopping <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            </section>
        @endif
    </div>
</main>
@include('shop.bottom-nav')
@endsection

@section('cart-footer')
<footer class="basket-footer basket-wrap">
    <span>© {{ date('Y') }} RoyalTech Computers Limited</span>
    <nav aria-label="Customer service">
        <a href="{{ route('contact-us') }}">Contact us</a>
        <a href="{{ route('privacy-policy') }}">Privacy policy</a>
        <a href="{{ route('terms-and-conditions') }}">Terms &amp; conditions</a>
    </nav>
</footer>
@endsection

@section('scripts')
    <script src="{{ asset('commerce/js/cart-page.js') }}?v={{ filemtime(public_path('commerce/js/cart-page.js')) }}"></script>
@endsection
