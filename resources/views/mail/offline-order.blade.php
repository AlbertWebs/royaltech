<h1>Order #{{ $order['id'] }} · Payment pending</h1>
<p>Online payment was unavailable. Contact the customer to arrange payment and delivery.</p>
<p>
    <strong>{{ $order['customer']['name'] }}</strong><br>
    {{ $order['customer']['email'] }}<br>
    {{ $order['customer']['mobile'] }}<br>
    @if (!empty($order['customer']['company']))
        {{ $order['customer']['company'] }}<br>
    @endif
    {{ $order['customer']['address'] }}, {{ $order['customer']['country'] }}
</p>
<table cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse">
    <thead><tr><th>Product</th><th>Qty</th><th>Unit price</th><th>Total</th></tr></thead>
    <tbody>
        @foreach ($order['items'] as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>KES {{ number_format($item['price'], 2) }}</td>
                <td>KES {{ number_format($item['quantity'] * $item['price'], 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<p>Subtotal KES {{ number_format($order['totals']['subtotal'], 2) }}<br>
Shipping KES {{ number_format($order['totals']['shipping'], 2) }}<br>
<strong>Amount due KES {{ number_format($order['totals']['total'], 2) }}</strong></p>
@if (!empty($order['customer']['notes']))
    <p>Order comments<br>{{ $order['customer']['notes'] }}</p>
@endif
