@extends('dashboard.layout')
@section('title', 'My account')
@section('content')
@php
    $customer = auth()->user();
    $names = collect(preg_split('/\s+/', trim($customer->name)))->filter();
    $firstName = $names->first() ?: 'there';
    $avatar = $names->take(2)->map(fn ($name) => mb_strtoupper(mb_substr($name, 0, 1)))->implode('');
@endphp
<section class="welcome">
    <div class="eyebrow">My account</div>
    <h1>Welcome back, <span>{{ $firstName }}!</span></h1>
    <p>Track your orders, review payments and manage your details.</p>
    <div class="actions">
        <a class="button" href="{{ url('e-commerce') }}#catalog">Shop computers <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
        <a href="{{ route('laptops-for-hire') }}"><i class="fa fa-laptop" aria-hidden="true"></i> Hire a laptop</a>
    </div>
</section>
<div class="columns">
    <section class="panel">
        <div class="heading">
            <h2>Recent orders <small>{{ $orderCount }}</small></h2>
            @if($orderCount)<a href="{{ route('history') }}">View all <i class="fa fa-angle-right" aria-hidden="true"></i></a>@endif
        </div>
        @include('dashboard.orders')
    </section>
    <aside>
        <section class="panel profile">
            <div class="heading"><h2>My profile</h2><a href="{{ route('dashboard.profile') }}"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a></div>
            <div class="identity">
                <b class="avatar">{{ $avatar }}</b>
                <div><strong>{{ $customer->name }}</strong><p>{{ $customer->email }}</p></div>
            </div>
            <p><i class="fa fa-phone" aria-hidden="true"></i>{{ $customer->mobile ?: 'No phone number saved' }}</p>
            <p><i class="fa fa-map-marker" aria-hidden="true"></i>{{ collect([$customer->address, $customer->country])->filter()->implode(', ') ?: 'No address saved' }}</p>
        </section>
        <a class="support" href="{{ route('contact-us') }}"><i class="fa fa-comments-o" aria-hidden="true"></i><span><strong>Need help?</strong>Contact our team</span><i class="fa fa-arrow-right" aria-hidden="true"></i></a>
    </aside>
</div>
@endsection
