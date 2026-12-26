<ul class="navigation clearfix">
    <li @class(['home-link', 'current' => request()->is('/')])>
        <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif><span class="fa fa-home"></span> Home</a>
    </li>
    <li class="dropdown hire-dropdown"><a href="#"><span class="fa fa-laptop"></span> Hire</a>
        <ul class="hire-dropdown-menu">
            <li><a href="{{url('/')}}/laptops-for-hire">Laptops</a></li>
            <li><a href="{{url('/')}}/tablets-for-hire">Tablets</a></li>
            <li><a href="{{url('/')}}/macbook-for-hire">MacBooks</a></li>
            <li><a href="{{url('/')}}/projectors-for-hire">Projectors</a></li>
        </ul>
    </li>
    <li><a href="{{url('/')}}/e-commerce"><span class="fa fa-shopping-cart"></span>&nbsp; Shop Online</a>
        {{-- <ul>
            <li><a href="{{url('/')}}/e-commerce/product/tags/laptops">Laptops</a></li>
            <?php $Category = DB::table('categories')->limit(5)->get(); ?>
            @foreach ($Category as $cat)
            <li><a href="{{url('/')}}/e-commerce/product/tags/{{$cat->slung}}">{{$cat->title}}</a></li>
            @endforeach

        </ul> --}}
    </li>
   
    <li @class(['current' => request()->routeIs('company')])><a href="{{ route('company') }}" @if(request()->routeIs('company')) aria-current="page" @endif><span class="fa fa-info"></span> The Company</a>

    </li>

    <li class="dropdown mega-dropdown"><a href="#">Our Services</a>
        <ul class="mega-dropdown-menu">
            <?php $Services = DB::table('services')->get(); ?>
            @foreach ($Services as $Ser)
            <li><a href="{{ route('center-of-excellence', service_slug($Ser->slung)) }}">{{$Ser->title}}</a></li>
            @endforeach
        </ul>
    </li>
    <li @class(['current' => request()->routeIs('projects')])>
        <a href="{{ route('projects') }}" @if(request()->routeIs('projects')) aria-current="page" @endif>Our Projects</a>
    </li>
</ul>
