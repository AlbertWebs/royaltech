@extends('shop.master-cart')

@section('page-title', 'Payment')
@section('stage', 'Payment')

@section('content')
@php
    $lines = ['Hello RoyalTech, I’d like to order these items:'];
    foreach ($cartItems as $item) {
        $lines[] = $item->quantity.' × '.$item->name.' — KES '.number_format($item->quantity * $item->price, 2);
    }
    $lines[] = 'Shipping: KES '.number_format($totals['shipping'], 2);
    $lines[] = 'Total: KES '.number_format($totals['total'], 2);
    $lines[] = 'Please confirm availability and how to pay.';
    $whatsapp = 'https://wa.me/254724404935?text='.rawurlencode(implode("\n", $lines));
@endphp
<main class="basket">
    <div class="basket-wrap">
        <div class="basket-heading">
            <h1>Payment</h1>
            <a class="basket-back" href="{{ route('checkout') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> Return to checkout</a>
        </div>
        @include('shop.summary-link')
        <div class="basket-layout">
            <section class="flow-card offline-options" aria-labelledby="offline-title">
                <h2 id="offline-title">Online payment is temporarily unavailable</h2>
                <p>You can still order. Choose one option below to arrange payment and delivery with RoyalTech.</p>
                <form method="post" action="{{ route('offline.store') }}">
                    @csrf
                    <input type="hidden" name="reference" value="{{ $reference }}">
                    <h3>Place your order by email</h3>
                    <p id="email-info">We’ll save your order as unpaid and email the items, contact details and delivery address to RoyalTech. You won’t be charged now.</p>
                    <button class="basket-primary" type="submit" aria-describedby="email-info">
                        <i class="fa fa-envelope-o" aria-hidden="true"></i> Place order
                    </button>
                </form>
                <div class="offline-chat">
                    <h3>Order on WhatsApp</h3>
                    <p id="chat-info">Review the items and total in WhatsApp, then tap Send. Your address and contact details aren’t included in the draft.</p>
                    <a class="basket-primary" href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" aria-describedby="chat-info">
                        <i class="fa fa-whatsapp" aria-hidden="true"></i> Order on WhatsApp
                    </a>
                </div>
            </section>
            @include('shop.order-summary')
        </div>
    </div>
</main>
@endsection
