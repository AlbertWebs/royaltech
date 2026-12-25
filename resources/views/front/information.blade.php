@extends('front.master-other')

@section('page-class', request()->routeIs('contact-us') ? 'info-page rt-contact-page' : 'info-page')

@push('page-styles')
    <link rel="stylesheet" href="{{ asset('corporate/css/information.css') }}?v={{ filemtime(public_path('corporate/css/information.css')) }}">
@endpush

@section('content')
<main class="rt-info" id="info-top">
    <div class="rt-mobile rt-width">
        <a href="{{ url('/') }}"><img src="{{ asset('uploads/logo-theme.png') }}" alt="RoyalTech home" width="94" height="60"></a>
        <a href="tel:+254724404935"><i class="fa fa-phone" aria-hidden="true"></i> 0724 404 935</a>
    </div>
    <div class="rt-banner">
        <div class="rt-width">
            <div class="rt-kicker">@yield('label')</div>
            <h1>@yield('heading')</h1>
            <p>@yield('intro')</p>
        </div>
    </div>
    @yield('body-content')
</main>
@endsection
