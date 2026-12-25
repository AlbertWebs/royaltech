@extends('shop.master-cart')

@php
    $cartItems = \Cart::getContent();
    $shopping = $cartItems->isNotEmpty();
    $totals = cart_totals();
@endphp

@section('content')
<main class="basket">
    <div class="basket-wrap">
        <div class="basket-heading">
            <h1>@yield('page-title')</h1>
            <a class="basket-back" href="{{ $shopping ? route('cart.list') : url('e-commerce') }}">
                <i class="fa fa-arrow-left" aria-hidden="true"></i> {{ $shopping ? 'Back to cart' : 'Back to shop' }}
            </a>
        </div>
        @if ($shopping)
            @include('shop.summary-link')
        @endif
        <div class="basket-layout">
            <section class="flow-card">
                <div class="flow-inner">
                    @if (session('status'))
                        <p class="flow-status" role="status">{{ session('status') }}</p>
                    @endif
                    @yield('form')
                </div>
            </section>
            @if ($shopping)
                @include('shop.order-summary')
            @else
                <aside class="basket-summary flow-aside">
                    <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                    <h2>Shopping with RoyalTech</h2>
                    <p>Browse computers and accessories, review your cart and manage your orders from one account.</p>
                    <a class="basket-primary" href="{{ url('e-commerce') }}#catalog">Explore the shop <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                </aside>
            @endif
        </div>
    </div>
</main>
@endsection
