@extends('dashboard.layout')
@section('title', 'Order #'.$order->id)
@push('assets')
    <link rel="stylesheet" href="{{ asset('store/cart.css') }}?v={{ filemtime(public_path('store/cart.css')) }}">
    <script defer src="{{ asset('store/cart.js') }}?v={{ filemtime(public_path('store/cart.js')) }}"></script>
@endpush
@section('content')
@include('shop.cart-feedback')
<a class="back" href="{{ route('history') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> Order history</a>
<section class="panel">
    <div class="heading">
        <div><h1>Order #{{ $order->id }}</h1><p>{{ $order->created_at?->format('d F Y') }}</p></div>
        <div class="states">
            <span>Order @include('dashboard.status', ['status' => $order->status])</span>
            @if ($payment)
                <span>Payment @include('dashboard.status', ['status' => $payment->status])</span>
            @endif
        </div>
    </div>
    @forelse ($items as $product)
        <div class="line">
            @include('dashboard.thumbnail')
            <div>
                @if ($product->slung)
                    <a href="{{ route('product', $product->slung) }}">{{ $product->name }}</a>
                @else
                    <strong>{{ $product->name ?: 'Product no longer listed' }}</strong>
                @endif
                <p>Quantity {{ $product->qty }}</p>
                @if ($product->product_id)
                    <button data-add="{{ route('add-to-cart', $product->product_id) }}">Add to cart again</button>
                @endif
            </div>
            <strong>KES {{ number_format($product->total, 2) }}</strong>
        </div>
    @empty
        <p>Item details are unavailable for this order.</p>
    @endforelse
    @if($items->isNotEmpty() && $order->total > $items->sum('total'))
        <div class="heading shipping"><span>Shipping &amp; fees</span><span>KES {{ number_format($order->total - $items->sum('total'), 2) }}</span></div>
    @endif
    <div class="heading total"><strong>Order total</strong><strong>KES {{ number_format($order->total, 2) }}</strong></div>
</section>
<a class="back" href="https://wa.me/254724404935?text={{ rawurlencode('Hello RoyalTech, I have a question about order #'.$order->id.'.') }}"><i class="fa fa-whatsapp" aria-hidden="true"></i> Ask about this order</a>
@endsection
