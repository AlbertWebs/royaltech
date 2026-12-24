@extends('front.master-hire')

@section('content')
<main class="rental">
    <section class="rent-hero">
        <div class="auto-container">
            <div>
                <nav aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> <i class="fa fa-angle-right"></i> Laptop hire</nav>
                <h1>Laptops for hire<br>in <span>Nairobi</span></h1>
                <p>Rent a single laptop for remote work or equip a whole training room. Choose the dates and tell us what you’ll be running.</p>
                <div class="rent-actions">
                    <a class="rent-button" href="#hire">Request a quote <i class="fa fa-arrow-right"></i></a>
                    <a href="tel:+254724404935"><i class="fa fa-phone"></i> 0724 404 935</a>
                </div>
            </div>
            <img src="{{ asset('uploads/laptop.png') }}" alt="Two open laptops" width="1448" height="1098" fetchpriority="high">
        </div>
    </section>
    <nav class="rent-links auto-container" aria-label="Other equipment">
        <strong>Also available</strong>
        @foreach(['macbook-for-hire'=>['apple','MacBooks'], 'tablets-for-hire'=>['tablet','Tablets'], 'projectors-for-hire'=>['video-camera','Projectors'], 'e-commerce'=>['shopping-cart','Shop online']] as $path => [$icon, $label])
            <a href="{{ url($path) }}"><i class="fa fa-{{ $icon }}"></i>{{ $label }} <i class="fa fa-angle-right"></i></a>
        @endforeach
    </nav>

    <section id="hire" class="auto-container rent-quote">
        <div class="rent-guide">
            <span class="rent-tag">How it works</span>
            <h2>Plan your laptop hire</h2>
            <ol>
                <li><strong>Tell us what you need</strong>Share the number of laptops, your dates and the software you’ll use.</li>
                <li><strong>Review your quote</strong>We’ll contact you with available models, specifications and rental costs.</li>
                <li><strong>Arrange pickup or delivery</strong>Confirm where and when you need the laptops and agree on a return date.</li>
            </ol>
            <a class="rent-chat" href="https://wa.me/254724404935?text=I%20need%20help%20choosing%20a%20laptop%20for%20hire"><i class="fa fa-whatsapp"></i> Ask us on WhatsApp</a>
        </div>
        <form method="post" action="{{ url('laptops-for-hire') }}" id="laptop-for-hire">
            @csrf
            <h2>Request a quote</h2>
            <p>All fields are required. We’ll use your details to follow up on this request.</p>
            <div class="rent-fields">
                <label>Full name<input name="name" autocomplete="name" placeholder="Your full name" required></label>
                <label>Phone number<input type="tel" name="phone" autocomplete="tel" minlength="8" placeholder="07XX XXX XXX" required></label>
                <label class="wide">Email address<input type="email" name="email" autocomplete="email" placeholder="you@example.com" required></label>
                <label>Number of laptops<input type="number" name="number" min="1" max="1000" value="1" required></label>
                <label>Pickup or delivery date<input type="date" name="date" min="{{ now('Africa/Nairobi')->toDateString() }}" required></label>
                <label class="wide">Rental duration and requirements
                    <textarea name="message" rows="3" placeholder="For example, 3 days of Excel training. We need Windows laptops with at least 8 GB of RAM." required></textarea>
                </label>
                <div hidden>
                    @foreach(['website', 'company_name', 'phone_alt'] as $field)
                        <input name="{{ $field }}" tabindex="-1" autocomplete="off">
                    @endforeach
                </div>
                @php
                    $num1 = rand(0, 50);
                    $num2 = rand(0, 15);
                @endphp
                <input type="hidden" name="verify_contact" value="{{ $num1 + $num2 }}">
                <label>Security check · {{ $num1 }} + {{ $num2 }} = ?
                    <input name="verify_contact_input" inputmode="numeric" pattern="[0-9]+" placeholder="Your answer" required>
                </label>
                <button class="rent-button" type="submit">Send request <i class="fa fa-arrow-right"></i></button>
            </div>
            <div role="status" tabindex="-1" id="rent-status" hidden></div>
        </form>
    </section>

    @include('front.clients')

    @php
        $projects = [
            'Guaranty Trust Bank' => ['GT-2.jpeg','GT-1.jpeg','GT-3.jpeg'],
            'Muthaiga Golf Club' => ['g2.jpg','g1.jpg','g3.jpg'],
            'IEBC · 2022 election tallying centre' => ['index.jpeg','index1.jpeg','index2.jpeg'],
            'Mwalimu Sacco' => ['mwalimu-1.jpg','mwalimu-2.jpg','mwalimu-3.jpg'],
        ];
    @endphp
    <section class="auto-container rent-gallery" id="portfolio">
        <span class="rent-tag">Center of Excellence</span>
        <h2>Laptop setups for our clients</h2>
        <div>
            @foreach($projects as $client => $photos)
                @php
                    $available = array_values(array_filter($photos, fn($file) => is_file(public_path('uploads/portfolio/'.$file))));
                    $group = 'setup-'.$loop->index;
                @endphp
                @continue(!$available)
                @foreach($available as $photo)
                    <a href="{{ asset('uploads/portfolio/'.$photo) }}" data-fancybox="{{ $group }}" data-caption="{{ $client }}" @if(!$loop->first) hidden @endif>
                        @if($loop->first)
                            <img src="{{ asset('uploads/portfolio/'.$photo) }}" loading="lazy" alt="">
                            <span>{{ $client }} <small><i class="fa fa-camera"></i> {{ count($available) }}</small></span>
                        @endif
                    </a>
                @endforeach
            @endforeach
        </div>
    </section>
</main>
<script src="{{ asset('corporate/js/laptop-hire.js') }}?v={{ filemtime(public_path('corporate/js/laptop-hire.js')) }}" defer></script>
@endsection
