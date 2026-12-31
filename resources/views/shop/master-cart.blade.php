<!DOCTYPE html>
<html lang="en">
   <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
   <head>
    @include('partials.google-tag-manager')
    @yield('purchase-conversion')
    @include('partials.fonts')
      <!-- Basic page needs -->
      <meta charset="utf-8">
      <title>@yield('page-title', 'Shopping Cart') | RoyalTech Computers Limited</title>
      <meta name="robots" content="noindex, nofollow">
      {!! OpenGraph::generate() !!}
      <meta property="og:site_name" content="Royaltech Computers Limited">
      <meta property="og:locale" content="en_US">
      {!! Twitter::generate() !!}
      {!! JsonLd::generate() !!}
      <meta property="og:image" content="{{url('/')}}/uploads/products/1_062eeb89-ffbf-474a-8443-1285ea8a9b41.jpg" />

      <!-- Mobile specific metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      
      <!-- Favicon -->
      @include('favicon')
      @include('tawkto')
      
      <!-- Google web fonts -->
      
      <!-- Libs CSS -->
      <link rel="stylesheet" href="{{asset('commerce/css/bootstrap/css/bootstrap.min.css')}}">
      <link href="{{asset('commerce/css/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/js/datetimepicker/bootstrap-datetimepicker.min.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/js/owl-carousel/owl.carousel.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/css/themecss/lib.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/js/jquery-ui/jquery-ui.min.css')}}" rel="stylesheet">
      
      <!-- Theme CSS -->
      <link href="{{asset('commerce/css/themecss/so_megamenu.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/css/themecss/so-categories.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/css/themecss/so-listing-tabs.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/css/footer1.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/css/header1.css')}}" rel="stylesheet">
      <link id="color_scheme" href="{{asset('commerce/css/theme.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/css/responsive.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/css/e-commerce-optimized.css')}}" rel="stylesheet">
      <link href="{{asset('commerce/css/checkout.css')}}" rel="stylesheet">
      
      <!-- Corporate CSS for breadcrumbs -->
      <link href="{{asset('corporate/css/bootstrap.css')}}" rel="stylesheet">
      <link href="{{asset('corporate/css/style.css')}}" rel="stylesheet">
      <link href="{{asset('corporate/css/responsive.css')}}" rel="stylesheet">
      <link href="{{asset('corporate/css/corporate-elegant.css')}}" rel="stylesheet">
    @vite('resources/css/typography.css')
    <link rel="stylesheet" href="{{ asset('commerce/css/cart.css') }}?v={{ filemtime(public_path('commerce/css/cart.css')) }}">
    @stack('page-styles')
   </head>
   <body class="res layout-subpage">
      <div id="wrapper" class="wrapper-full">
         @php
             $cartItems = $cartItems ?? \Cart::getContent();
             $stage = trim($__env->yieldContent('stage', 'Checkout'));
         @endphp
         <header class="basket-header basket-wrap">
             <a href="{{ url('/') }}"><img src="{{ asset('uploads/logo-theme.png') }}" alt="RoyalTech home" width="110" height="70"></a>
             @if ($cartItems->isNotEmpty())
                 <ol class="basket-steps" aria-label="Order progress">
                     @foreach (['Cart', 'Checkout', 'Payment'] as $step)
                         <li @if ($step === $stage) aria-current="step" @endif>{{ $step }}</li>
                     @endforeach
                 </ol>
             @endif
             <div class="basket-help">
                 <a href="tel:+254724404935"><i class="fa fa-phone" aria-hidden="true"></i> 0724 404 935</a>
                 <a href="https://wa.me/254724404935" aria-label="Ask RoyalTech for help on WhatsApp"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>
             </div>
         </header>
         @yield('content')
         <footer class="basket-footer basket-wrap">
             <span>© {{ date('Y') }} RoyalTech Computers Limited</span>
             <nav aria-label="Customer service">
                 <a href="{{ route('contact-us') }}">Contact us</a>
                 <a href="{{ route('return-policy') }}">Return policy</a>
                 <a href="{{ route('privacy-policy') }}">Privacy policy</a>
                 <a href="{{ route('terms-and-conditions') }}">Terms &amp; conditions</a>
             </nav>
         </footer>
      </div>
      
      <!-- Include Libs & Plugins -->
      <script type="text/javascript" src="{{asset('commerce/js/jquery-2.2.4.min.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/bootstrap.min.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/owl-carousel/owl.carousel.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/themejs/libs.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/unveil/jquery.unveil.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/countdown/jquery.countdown.min.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/dcjqaccordion/jquery.dcjqaccordion.2.8.min.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/datetimepicker/moment.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/datetimepicker/bootstrap-datetimepicker.min.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/jquery-ui/jquery-ui.min.js')}}"></script>
      
      <!-- Theme files -->
      <script type="text/javascript" src="{{asset('commerce/js/themejs/so_megamenu.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/themejs/addtocart.js')}}"></script>
      <script type="text/javascript" src="{{asset('commerce/js/themejs/application.js')}}"></script>
      
      <script type="text/javascript"><!--
         // Check if Cookie exists
         	if($.cookie('display')){
         		view = $.cookie('display');
         	}else{
         		view = 'list';
         	}
         	if(view) display(view);
         //-->
      </script>
      
      @yield('scripts')
   </body>
</html>
