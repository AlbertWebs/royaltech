<style>
/* Ensure header-others has white background and dark menu text */
.header-others-white-bg {
    background-color: #ffffff !important;
    background: #ffffff !important;
}

.header-others-white-bg .main-menu .navigation > li > a,
.main-header .sticky-header .main-menu .navigation > li > a {
    color: #222 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    font-weight: 600 !important;
}
.header-others-white-bg .main-menu .navigation > li > a {
    padding: 33px 12px !important;
}
.header-others-white-bg .main-menu .navigation > li:is(:hover, .current) > a,
.main-header .sticky-header .main-menu .navigation > li:is(:hover, .current) > a {
    color: #1d335c !important;
    box-shadow: inset 0 -3px #1d335c !important;
}
.main-header .sticky-header .main-menu .navigation > li > a::before {
    display: none !important;
}
.header-others-white-bg .main-menu .navigation > li > a:focus-visible,
.main-header .sticky-header .main-menu .navigation > li > a:focus-visible {
    outline: 2px solid #1d335c;
    outline-offset: -4px;
}

.header-others-white-bg .outer-box .nav-btn {
    color: #222222 !important;
}

.header-others-white-bg .btn-box .theme-btn {
    color: #ffffff !important;
    background-color: #1d335c !important;
}

.header-others-white-bg .btn-box .theme-btn:hover {
    background-color: #1c2c52 !important;
}

.header-others-white-bg { position: relative; z-index: 100; }
.header-others-white-bg > .outer-container {
    display: grid !important;
    grid-template-columns: minmax(0,1fr) auto minmax(0,1fr);
    align-items: center;
}
.header-others-white-bg .nav-outer { display: contents !important; }
.header-others-white-bg .logo-box { grid-column: 1; grid-row: 1; }
.header-others-white-bg .royal-nav { grid-column: 2; grid-row: 1; }
.header-others-white-bg .outer-box { grid-column: 3; grid-row: 1; justify-self: end; }
.royal-nav { display: block !important; position: relative; }
.royal-nav details > summary { cursor: pointer; list-style: none; }
.royal-nav details > summary::-webkit-details-marker { display: none; }
.royal-nav .center-toggle {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    padding: 13px 16px; color: #1d335c; font-weight: 700;
}
.royal-nav .center-toggle i { font-size: 23px; }
.royal-nav .center-links {
    position: absolute; top: 100%; left: 50%; transform: translateX(-50%);
    width: min(340px, 85vw); max-height: 70vh; overflow: auto;
    background: white; border: 1px solid #dce3ed; border-radius: 12px;
    padding: 12px; box-shadow: 0 12px 30px #102b5026; z-index: 1000;
}
.royal-nav .center-links a, .royal-nav .center-links summary {
    display: block; padding: 11px 13px; color: #1d335c;
    font: 600 14px/1.4 Montserrat, Arial, sans-serif; text-decoration: none;
}
.royal-nav .center-links :is(a:hover, summary:hover, a:focus-visible, summary:focus-visible) {
    background: #eef4fa; border-radius: 6px;
}
.royal-nav .center-links details > a { padding-left: 28px; font-weight: 500; }
.royal-nav :focus-visible { outline: 2px solid #246bab; outline-offset: 2px; }
@media (max-width: 767px) {
    .header-others-white-bg > .outer-container { padding-inline: 12px; }
    .royal-nav .center-toggle { padding: 10px; }
    .royal-nav .center-toggle span { display: none; }
    .header-others-white-bg .btn-box .theme-btn { padding: 10px !important; font-size: 12px; }
    .header-others-white-bg .logo img { max-height: 60px !important; max-width: 100%; }
}

/* The theme copies the navigation into the sticky header when scrolling. */
.sticky-header .main-menu:has(.center-menu) {
    display: block !important; position: absolute !important;
    left: 50% !important; top: 50% !important; transform: translate(-50%, -50%);
}
.sticky-header .center-menu { position: relative; }
.sticky-header .center-toggle {
    display: flex; align-items: center; gap: 9px; cursor: pointer;
    padding: 10px 16px; color: #1d335c; list-style: none;
}
.sticky-header .center-toggle::-webkit-details-marker { display: none; }
.sticky-header .center-links {
    position: absolute; left: 50%; top: 100%; transform: translateX(-50%);
    width: min(340px, 85vw); max-height: 70vh; overflow: auto;
    background: white; border: 1px solid #dce3ed; border-radius: 12px;
    padding: 12px; z-index: 1000;
}
.sticky-header .center-links :is(a, summary) {
    display: block; padding: 11px 13px; color: #1d335c; cursor: pointer;
    font: 600 14px/1.4 Montserrat, Arial, sans-serif;
}
.sticky-header .center-links details > a { padding-left: 28px; }
</style>

<!--Header-Upper-->
<div class="header-upper header-others-white-bg">
    <div class="outer-container clearfix">

        <div class="pull-left logo-box">
            <div class="logo">
                <a href="{{url('/')}}"><img style="max-height:100px" src="{{url('/')}}/uploads/logo-theme.png" alt="Royal Tech Computers Limited" title=""></a> &nbsp; &nbsp;
            </div>
        </div>

        <div class="nav-outer clearfix">
            <nav class="main-menu royal-nav" aria-label="Main navigation">
                @include('front.center-menu')
            </nav>

            <!-- Main Menu End-->
            <div class="outer-box clearfix">

                <!-- Cart Box -->
                {{-- @include('front.carts') --}}

                @if(Auth::User())
                <div class="btn-box">
                    <a href="{{url('/')}}/dashboard" class="theme-btn btn-style-one"><span class="txt"><span class="fa fa-user"></span> &nbsp; {{Auth::User()->name}}</span></a>
                </div>
                @else
                <!-- Quote Btn -->
                <div class="btn-box">
                    <a href="{{url('/')}}/contact-us" class="theme-btn btn-style-one"><span class="txt"><span class="fa fa-phone"></span> &nbsp; Contact us</span></a>
                </div>
                @endif

            </div>
        </div>

    </div>
</div>
<!--End Header Upper-->
