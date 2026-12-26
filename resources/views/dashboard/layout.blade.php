<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title') | RoyalTech Computers</title>
    @include('favicon')
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('corporate/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('store/dashboard.css') }}?v={{ filemtime(public_path('store/dashboard.css')) }}">
    @stack('assets')
</head>
<body>
<header>
    <div class="wrap bar">
        <a class="brand" href="{{ url('/') }}"><img src="{{ asset('uploads/logo-theme.png') }}" alt="RoyalTech home" width="108" height="69"></a>
        <nav aria-label="Account">
            @foreach (['dashboard' => ['th-large','Overview'], 'history' => ['cube','Orders'], 'transaction' => ['credit-card','Transactions'], 'dashboard.profile' => ['user','Profile']] as $route => [$icon,$label])
                <a href="{{ route($route) }}" @if(request()->routeIs($route) || ($route === 'history' && request()->routeIs('history-with-order-number'))) aria-current="page" @endif><i class="fa fa-{{ $icon }}" aria-hidden="true"></i>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="tools">
            <a href="{{ route('cart.list') }}"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Cart <b id="count">{{ \Cart::getTotalQuantity() }}</b></a>
            <form method="post" action="{{ route('logout') }}">@csrf<button><i class="fa fa-sign-out" aria-hidden="true"></i> Sign out</button></form>
        </div>
    </div>
</header>
<main class="wrap">
    @if(session('profile_saved'))<p class="notice" role="status">Your profile has been updated.</p>@endif
    @yield('content')
</main>
<footer class="wrap">
    <span>© {{ date('Y') }} RoyalTech Computers Limited</span>
    <a href="{{ route('contact-us') }}">Contact us</a>
    <a href="{{ route('return-policy') }}">Return policy</a>
                 <a href="{{ route('privacy-policy') }}">Privacy policy</a>
    <a href="{{ route('terms-and-conditions') }}">Terms and conditions</a>
</footer>
</body>
</html>
