<template id="cart-confirmation">
    <div class="cart-toast">
        <img alt="" data-base="{{ asset('uploads/products') }}/">
        <div>
            <strong><i class="fa fa-check-circle" aria-hidden="true"></i> Added to your cart</strong>
            <p></p>
            <a href="{{ route('cart.list') }}">View Cart <span aria-hidden="true">→</span></a>
        </div>
        <button aria-label="Dismiss cart notification">×</button>
    </div>
</template>
<div id="notice" role="status" aria-atomic="true"></div>
