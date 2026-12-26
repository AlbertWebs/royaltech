<footer class="main-footer footer-container type_footer1 style-two" style="background-image: url('{{asset('corporate/images/background/pattern-7.png')}}');  background-repeat: repeat;">
    {{-- <div class="pattern-layer-one" style="background-image: url('{{asset('corporate/images/background/pattern-7.png')}}')"></div>
    <div class="pattern-layer-two" style="background-image: url('{{asset('corporate/images/background/pattern-8.png')}}')"></div> --}}
    <!-- Footer Top Container -->
    <section class="footer-top">
       <div class="container content">
          <div class="row">
            <div class="col-sm-6 col-md-3 box-information">
                <div class="module clearfix">
                    <h3 class="modtitle">About</h3>
                    <div class="modcontent">
                        <p style="color:#ffffff">We are Kenya's best Information Technology Company. Providing the highest quality in hardware & Network solutions. About more than 10 years of experience and 1000+ of innovative achievements.</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3 box-service">
                <div class="module clearfix">
                    <h3 class="modtitle">Customer Service</h3>
                    <div class="modcontent">
                        <ul class="menu">
                            <li><a href="{{url('/')}}/">Home</a></li>
                            <li><a href="{{ route('laptops-for-hire') }}">Laptops for hire</a></li>
                            <li><a href="{{url('/')}}/contact-us">Contact Us</a></li>
                            <li><a href="{{url('/')}}/the-company">About Us</a></li>
                            <li><a href="{{ url('e-commerce') }}">Shop Online</a></li>
                            <li><a href="{{url('/')}}/dashboard">My Account</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3 box-account">
                <div class="module clearfix">
                    <h3 class="modtitle">We Excell In</h3>
                    <div class="modcontent">
                        <ul class="menu">
                            @php
                                $preferred = ['AI Consulting & Custom AI Integration Services', 'Softwares', 'Mobile & Card Payment Intergration', 'Software Consulting Services', 'Computers Sale'];
                                $Services = isset($directoryServices)
                                    ? $directoryServices->sortBy(fn($service) => array_flip($preferred)[$service->title] ?? count($preferred))->take(5)
                                    : DB::table('services')->inRandomOrder()->limit(5)->get();
                            @endphp
                            @foreach ($Services as $Ser)
                            <li><a target="new" href="{{ route('center-of-excellence', service_slug($Ser->slung)) }}">{{$Ser->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3 collapsed-block ">
                <div class="module clearfix">
                    <h3 class="modtitle">Contact Us	</h3>
                    <div class="modcontent">
                        <ul class="contact-address">
                            <li><span class="fa fa-map-marker"></span> <a style="color:#ffffff;" href="https://g.page/royaltech-computers-ltd?share">Biashara Street, Revlon Profesional Plaza, 2nd Floor, Suite 1</a></li>
                            <li><span class="fa fa-envelope-o"></span> <a style="color:#ffffff;" href="mailto:info@royaltech.co.ke"> Email:  info@royaltech.co.ke</a></li>
                            <li><span class="fa fa-phone">&nbsp;</span> <a style="color:#ffffff;" href="tel:0724404935"> Phone 1: 0724 404935 <br>Phone 2: 0724404935</a></li>
                        </ul>
                    </div>
                </div>
            </div>

             <div class="col-sm-12 collapsed-block footer-links">
                <div class="module clearfix">
                   <div class="modcontent">
                      <hr class="footer-lines">
                      <div class="footer-directory-title">
                         <h4 class="label-link">Top Stores : Brand Directory | Store Directory</h4>
                         <ul class="footer-directory">

                            <li>
                               <h4>MOST SEARCHED KEYWORDS MARKET:</h4>
                               <a href="{{ url('e-commerce') }}?q=Xiaomi%20Mi3#catalog">Xiaomi Mi3</a> | <a href="{{ url('e-commerce') }}?q=HP%20Envy%20360#catalog">HP Envy 360</a> | <a href="{{url('/')}}/laptops-for-hire">Laptops For Hire</a> | <a href="{{ url('e-commerce') }}#catalog">View all</a>
                            </li>
                            <?php
                               $Categories = DB::table('categories')->get();
                            ?>
                            @foreach ($Categories as $Cat)
                            <?php
                                $Product = isset($directoryProducts)
                                    ? $directoryProducts->get($Cat->id, collect())->take(5)
                                    : DB::table('products')->where('category',$Cat->id)->limit(5)->get();
                            ?>
                            @if($Product->isEmpty())

                            @else
                            <li>
                                <h4>{{$Cat->title}}:</h4>
                                @foreach($Product as $Pro)
                                <a href="{{ url('e-commerce/product/'.$Pro->slung) }}">{{$Pro->name}}</a> |
                                @endforeach
                                <a href="{{ url('e-commerce').'?category='.$Cat->id.'#catalog' }}">View all {{$Cat->title}}</a>
                             </li>
                            @endif

                            @endforeach

                            {{--  --}}


                            <?php
                                $Product = DB::table('brands')->limit('10')->get();
                            ?>
                            @if($Product->isEmpty())

                            @else
                            <li>
                                <h4>Brands:</h4>
                                @foreach($Product as $Pro)
                                <a href="{{url('/')}}/e-commerce/product/brand/{{$Pro->title}}">{{$Pro->title}}</a> |
                                @endforeach

                            </li>
                            @endif

                            <?php
                                $Product = $Categories->take(10);
                            ?>
                            @if($Product->isEmpty())

                            @else
                            <li>
                                <h4>Categories:</h4>
                                @foreach($Product as $Pro)
                                <a href="{{ url('e-commerce').'?category='.$Pro->id.'#catalog' }}">{{$Pro->title}}</a> |
                                @endforeach

                            </li>
                            @endif


                            {{--  --}}
                            @php
                                $directorySearches = [
                                   'MOBILES' => ['Moto E', 'Samsung Mobile', 'Micromax Mobile', 'Nokia Mobile', 'HTC Mobile', 'Sony Mobile', 'Apple Mobile', 'LG Mobile', 'Karbonn Mobile'],
                                   'CAMERA' => ['Nikon Camera', 'Canon Camera', 'Sony Camera', 'Samsung Camera', 'Point shoot camera', 'Camera Lens', 'Camera Tripod', 'Camera Bag'],
                                   'LAPTOPS' => ['Apple Laptop', 'Acer Laptop', 'Sony Laptop', 'Dell Laptop', 'Asus Laptop', 'Toshiba Laptop', 'LG Laptop', 'HP Laptop', 'Notebook'],
                                   'TVS' => ['Sony TV', 'Samsung TV', 'LG TV', 'Panasonic TV', 'Onida TV', 'Toshiba TV', 'Philips TV', 'Micromax TV', 'LED TV', 'LCD TV', 'Plasma TV', '3D TV', 'Smart TV'],
                                   'TABLETS' => ['Micromax Tablets', 'HCL Tablets', 'Samsung Tablets', 'Lenovo Tablets', 'Karbonn Tablets', 'Asus Tablets', 'Apple Tablets'],
                                   'WATCHES' => ['FCUK Watches', 'Titan Watches', 'Casio Watches', 'Fastrack Watches', 'Timex Watches', 'Fossil Watches', 'Diesel Watches', 'Luxury Watches'],
                                ];
                            @endphp
                            @foreach ($directorySearches as $section => $keywords)
                                <li>
                                    <h4>{{ $section }}:</h4>
                                    @foreach ($keywords as $keyword)
                                        <a href="{{ url('e-commerce').'?q='.rawurlencode($keyword).'#catalog' }}">{{ $keyword }}</a> |
                                    @endforeach
                                    <a href="{{ url('e-commerce') }}#catalog">View all</a>
                                </li>
                            @endforeach
                         </ul>
                      </div>
                   </div>
                </div>
             </div>
          </div>
                 <!-- Footer Bottom -->
                <div class="footer-bottom">
                    <div class="auto-container">
                        <div class="row clearfix">
                            <!-- Column -->
                            <div class="column col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <div class="copyright">Copyright &copy; {{date('Y')}} by RoyalTech Computers Limited | All Rights Reserved.</div>
                            </div>
                            <!-- Column -->
                            <div class="column col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <ul class="footer-nav">

                                    <li><a href="{{ route('return-policy') }}">Return Policy</a></li>
                <li><a href="{{url('/')}}/privacy-policy">Privacy Policy</a></li>
                                    <li><a href="{{url('/')}}/terms-and-conditions">Terms and Conditions</a></li>
                                    <li><a href="{{url('/')}}/copyright">Copyright Statement</a></li>
                                    <li><a href="{{ route('sitemap') }}">Sitemap</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                @isset($directoryProducts)
                    <a id="chat" href="https://wa.me/254724404935" target="_blank" rel="noopener"><i class="fa fa-comment"></i> Let's Chat</a>
                @endisset
                <!-- /Footer Bottom Container -->
       </div>
    </section>
    <!-- /Footer Top Container -->
    <!-- Footer Bottom Container -->

 </footer>
