@extends('dashboard.layout')
@section('title', 'Transactions')
@section('content')
<h1>Transactions</h1>
<section class="panel">
    @forelse ($payments as $payment)
        <details>
            <summary>
                <strong>{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</strong>
                <span>{{ $payment->created_at ? \Illuminate\Support\Carbon::parse($payment->created_at)->format('d M Y') : '' }}</span>
                @include('dashboard.status', ['status' => $payment->status])
                <i class="fa fa-angle-down" aria-hidden="true"></i>
            </summary>
            <p>Transaction reference · {{ $payment->transactionid }}</p>
            @if($payment->trackingid)<p>Tracking ID · {{ $payment->trackingid }}</p>@endif
            @if($payment->order_id)<a href="{{ route('history-with-order-number', $payment->order_id) }}">View order #{{ $payment->order_id }}</a>@endif
        </details>
    @empty
        <div class="empty"><i class="fa fa-credit-card" aria-hidden="true"></i><h3>No transactions yet</h3><p>Online payment activity will appear here.</p><a href="{{ route('history') }}">View orders</a></div>
    @endforelse
    @include('dashboard.pages', ['records' => $payments])
</section>
@endsection
