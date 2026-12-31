@extends('shop.master-cart')

@section('page-title', 'Payment')
@section('stage', 'Payment')

@section('purchase-conversion')
    @if ($payment?->status === 'Confirmed' && config('services.pesapal.environment') === 'live'
        && auth()->check() && (string) auth()->id() === (string) $payment->user_id
        && filled($payment->transactionid))
        <script>
            gtag('event', 'conversion', {
                'send_to': 'AW-18665656419/Q0ugCP2QxNgdEOOgvcRF',
                'value': {{ (float) $payment->amount }},
                'currency': {{ Js::from($payment->currency) }},
                'transaction_id': {{ Js::from($payment->transactionid) }}
            });
        </script>
    @endif
@endsection

@section('content')
<main class="basket">
    <div class="basket-wrap">
        <div class="basket-heading"><h1>Payment</h1></div>
        <section class="flow-card flow-payment">
            @if ($url)
                <h2>Pay KES {{ number_format($payment->amount, 2) }} with Pesapal</h2>
                <p>Order #{{ $payment->order_id }} · <a href="{{ $url }}">Open Pesapal in this window</a></p>
                <iframe title="Pesapal checkout" src="{{ $url }}"></iframe>
            @elseif (!$payment)
                <h2>Online payment is temporarily unavailable</h2>
                <p>Your cart is saved. <a href="{{ route('checkout') }}">Return to checkout</a> or
                    <a href="{{ route('contact-us') }}">contact RoyalTech</a> for help.</p>
            @elseif ($payment->status === 'Confirmed')
                <h2>Payment confirmed</h2>
                <p>Thank you for your order. <a href="{{ url('e-commerce') }}">Continue shopping</a></p>
            @elseif ($payment->status === 'PENDING')
                <h2>Payment pending</h2>
                <p>We’re waiting for confirmation. Refresh this page to check again before making another payment.</p>
            @else
                <h2>Payment {{ strtolower($payment->status) }}</h2>
                <p><a href="{{ route('checkout') }}">Return to checkout</a> or <a href="{{ route('contact-us') }}">contact RoyalTech</a>.</p>
            @endif
        </section>
    </div>
</main>
@endsection
