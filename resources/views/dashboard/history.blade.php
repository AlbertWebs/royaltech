@extends('dashboard.layout')
@section('title', 'Order history')
@section('content')
<h1>Order history</h1>
<section class="panel">
    @include('dashboard.orders')
    @include('dashboard.pages', ['records' => $orders])
</section>
@endsection
