<aside id="order-summary" class="basket-summary" tabindex="-1" aria-labelledby="summary-title">
    <h2 id="summary-title"><i class="fa fa-calculator" aria-hidden="true"></i> Order Summary</h2>
    @if (empty($isCart))
        <ul class="order-lines">
            @foreach ($cartItems as $item)
                <li>
                    <span>{{ $item->quantity }} × {{ $item->name }}</span>
                    <strong>KES {{ number_format($item->price * $item->quantity, 2) }}</strong>
                </li>
            @endforeach
        </ul>
    @endif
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
    @if (!empty($isCart))
        <a class="basket-primary" href="{{ route('checkout') }}">Proceed to Checkout <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
    @else
        <a class="basket-back" href="{{ route('cart.list') }}"><i class="fa fa-pencil" aria-hidden="true"></i> Edit cart</a>
    @endif
</aside>
