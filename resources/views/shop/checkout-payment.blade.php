@extends('shop.master-cart')

@section('page-title', 'Payment')
@section('stage', 'Payment')

@section('content')
<main class="basket">
    <div class="basket-wrap">
        <div class="basket-heading"><h1>Payment</h1></div>
        <section class="flow-card flow-payment">
            <h2>Pay with Pesapal</h2>
            <p>Check the amount in the payment form before you pay. If it differs from your order total, please <a href="{{ route('contact-us') }}">contact us</a>.</p>
            {!! html_entity_decode($iframe) !!}
        </section>
    </div>
</main>
@endsection
