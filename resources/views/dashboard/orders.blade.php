@forelse ($orders as $order)
    @php
        $lines = $items->get($order->id, collect());
        $product = $lines->first();
    @endphp
    <a class="order" href="{{ route('history-with-order-number', $order->id) }}">
        @include('dashboard.thumbnail')
        <div class="summary">
            <strong>{{ $product?->name ?: 'Order #'.$order->id }}</strong>
            <p>#{{ $order->id }} · {{ $order->created_at?->format('d M Y') }} @if($lines->isNotEmpty()) · {{ $lines->sum('qty') }} {{ Str::plural('item', $lines->sum('qty')) }}@endif</p>
        </div>
        @include('dashboard.status', ['status' => $order->status])
        <strong class="amount">KES {{ number_format($order->total, 2) }}</strong>
        <i class="fa fa-angle-right" aria-hidden="true"></i>
    </a>
@empty
    <div class="empty">
        <i class="fa fa-cube" aria-hidden="true"></i>
        <h3>No orders yet</h3>
        <p>Your purchases will appear here once you place an order.</p>
        <a href="{{ url('e-commerce') }}#catalog">Explore the shop <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
    </div>
@endforelse
