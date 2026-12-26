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
/* Equal outer columns center the links independently of the action widths. */
@media (min-width: 992px) {
    .main-header :is(.header-others-white-bg, .sticky-header) > .outer-container {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
        align-items: center;
    }
    .main-header .header-others-white-bg .nav-outer,
    .main-header .sticky-header > .outer-container > .pull-right {
        display: contents !important;
    }
    .main-header :is(.header-others-white-bg, .sticky-header) .main-menu {
        grid-area: 1 / 2;
    }
    .main-header :is(.header-others-white-bg, .sticky-header) .outer-box {
        grid-area: 1 / 3;
        justify-self: end;
        margin: 0 !important;
        max-width: 100%;
    }
    .header-others-white-bg .btn-box .txt {
        display: block;
        max-width: 11vw;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
}
@media (min-width: 992px) and (max-width: 1250px) {
    .main-header :is(.header-others-white-bg, .sticky-header) .main-menu .navigation > li {
        margin-inline: 2px !important;
    }
    .main-header :is(.header-others-white-bg, .sticky-header) .main-menu .navigation > li > a {
        padding-inline: 6px !important;
        font-size: 12px !important;
    }
    .header-others-white-bg .btn-box .theme-btn { padding-inline: 12px !important; }
}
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
            <!--Mobile Navigation Toggler-->
            <div class="mobile-nav-toggler"><span class="icon flaticon-menu"></span></div>
            <!-- Main Menu -->
            <nav class="main-menu navbar-expand-md">
                <div class="navbar-header">
                    <!-- Toggle Button -->
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>

                <div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
                    @include('front.menu')
                </div>
            </nav>

            <!-- Main Menu End-->
            <div class="outer-box clearfix">

                <!-- Cart Box -->
                {{-- @include('front.carts') --}}

                <!-- Nav Btn -->
                <div class="nav-btn navSidebar-button"><span class="icon flaticon-menu-2"></span></div>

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
