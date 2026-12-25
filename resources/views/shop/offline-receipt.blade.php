@extends('shop.master-cart')

@section('page-title', 'Order received')
@section('stage', 'Payment')

@section('content')
<main class="basket">
    <div class="basket-wrap">
        <section class="flow-card offline-options">
            <h1>Order #{{ $receipt['id'] }} received</h1>
            <p>Payment pending · <strong>KES {{ number_format($receipt['totals']['total'], 2) }}</strong> including shipping</p>
            @if ($receipt['confirmation_sent'] ?? false)
                <p>We sent a confirmation to {{ $receipt['customer']['email'] }}. Our team will contact you to arrange payment and delivery.</p>
            @else
                @if ($receipt['sent'])
                    <p role="alert">RoyalTech received your order, but we couldn’t send your confirmation. You can retry without placing another order.</p>
                @else
                    <p role="alert">Your order is saved, but the email couldn’t be sent. Retry below or share your order number on WhatsApp. You don’t need to place another order.</p>
                @endif
                <form method="post" action="{{ route('offline.retry', $receipt['reference']) }}">
                    @csrf
                    <button class="basket-primary" type="submit">Retry email</button>
                </form>
            @endif
            <div class="offline-chat">
                <a class="basket-primary" href="https://wa.me/254724404935?text={{ rawurlencode('Hello RoyalTech, I’m following up on order #'.$receipt['id'].'. Please confirm how to pay.') }}" target="_blank" rel="noopener noreferrer">
                    <i class="fa fa-whatsapp" aria-hidden="true"></i> Follow up on WhatsApp
                </a>
                <a class="basket-back" href="{{ url('e-commerce') }}#catalog">Continue shopping</a>
            </div>
        </section>
    </div>
</main>
@endsection
