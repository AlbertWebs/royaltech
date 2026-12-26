@extends('front.master-other')

@section('page-class', 'company-page')

@push('page-styles')
    <link rel="stylesheet" href="{{ asset('corporate/css/company.css') }}?v={{ filemtime(public_path('corporate/css/company.css')) }}">
@endpush

@section('content')
<main class="company">
    <div class="company-mobile company-wrap">
        <a href="{{ url('/') }}"><img src="{{ asset('uploads/logo-theme.png') }}" alt="RoyalTech home" width="94" height="60"></a>
        <a href="tel:+254724404935"><i class="fa fa-phone" aria-hidden="true"></i> 0724 404 935</a>
    </div>

    <section class="company-hero" aria-labelledby="company-name">
        <div class="company-wrap company-split">
            <div>
                <div class="company-label">About us</div>
                <h1 id="company-name">RoyalTech <span>Computers Limited</span></h1>
                <p>From a first laptop to a room full of workstations, our Nairobi team helps people and businesses across Kenya hire, buy and set up the technology they need.</p>
                <div class="company-actions">
                    <a class="company-button" href="{{ route('contact-us') }}">Talk to our team <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                    <a href="#story">Our story <i class="fa fa-angle-down" aria-hidden="true"></i></a>
                </div>
            </div>

            <div class="company-gallery" role="region" aria-label="RoyalTech equipment setups" aria-roledescription="carousel">
                <div aria-live="polite" aria-atomic="true">
                    @foreach ([
                        ['GT-2.jpeg', 'Training room', 'A team member checking rows of laptops in a training room'],
                        ['index1.jpeg', 'Individual workstations', 'Laptops set up at individual desks with privacy screens'],
                        ['p2.jpg', 'Conference setup', 'Laptops arranged for participants at a conference'],
                        ['g2.jpg', 'Boardroom setup', 'Laptops ready for a meeting around a boardroom table'],
                    ] as [$file, $caption, $alt])
                        <figure @if (!$loop->first) hidden @endif>
                            <img src="{{ asset('uploads/portfolio/'.$file) }}" alt="{{ $alt }}" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                            <figcaption><span>0{{ $loop->iteration }} / 0{{ $loop->count }}</span>{{ $caption }}</figcaption>
                        </figure>
                    @endforeach
                </div>
                <div class="company-controls" hidden>
                    <button type="button" aria-label="Previous photo"><i class="fa fa-angle-left" aria-hidden="true"></i></button>
                    <button type="button" aria-label="Next photo"><i class="fa fa-angle-right" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>
    </section>

    <div class="company-wrap company-brands">
        <strong>Brands we supply</strong>
        <div>
            @foreach (['hp' => 'HP', 'Dell' => 'Dell', 'lenovo' => 'Lenovo', 'Acer' => 'Acer', 'ASUS' => 'ASUS', 'Toshiba' => 'Toshiba'] as $file => $brand)
                <img src="{{ asset('uploads/brands/'.$file.'.png') }}" alt="{{ $brand }}">
            @endforeach
        </div>
    </div>

    <section id="story" class="company-wrap company-split company-section" aria-labelledby="story-title">
        <figure class="company-founder">
            <img src="{{ asset('uploads/kigen.png') }}" alt="Kennedy Kigen" loading="lazy" width="513" height="768">
            <figcaption><strong>Kennedy Kigen</strong>Founder &amp; Chief Consultant</figcaption>
        </figure>
        <div>
            <div class="company-section-title">
                <div class="company-label">Our story</div>
            <h2 id="story-title">It started in Nairobi’s CBD</h2>
            </div>
            <p>Kennedy Kigen founded RoyalTech to bring computers closer to the people who need them. He still leads the team that sources equipment, checks each order and coordinates delivery.</p>
            <ol class="company-timeline">
                <li><time datetime="2019-08-06">2019</time><p>RoyalTech registered as a business on 6 August and opened its doors at Tembo House in Nairobi.</p></li>
                <li><time datetime="2021-06-16">2021</time><p>On 16 June, the business became RoyalTech Computers Limited.</p></li>
                <li><strong>Today</strong><p>We help individuals, schools and businesses with computer sales, short-term rentals and IT consulting.</p></li>
            </ol>
        </div>
    </section>

    <section class="company-offer" aria-labelledby="company-services">
        <div class="company-wrap company-section">
            <div class="company-section-title">
                <div class="company-label">What we do</div>
            <h2 id="company-services">How can we help?</h2>
            </div>
            <div class="company-services">
                <article>
                    <i class="fa fa-laptop" aria-hidden="true"></i>
                    <h3>Hire equipment</h3>
                    <p>Tell us your dates, headcount and software needs. We’ll help you plan a setup for a workshop, conference or temporary office.</p>
                    <a href="{{ route('laptops-for-hire') }}">Explore rentals <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                </article>
                <article>
                    <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                    <h3>Buy computers</h3>
                    <p>Compare laptops, desktops and accessories. Our team can help you choose the right specifications for your work and budget.</p>
                    <a href="{{ url('e-commerce') }}#catalog">Shop online <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                </article>
                <article>
                    <i class="fa fa-comments-o" aria-hidden="true"></i>
                    <h3>Get IT advice</h3>
                    <p>Talk through a software upgrade, a new website or an AI project with someone who can help you weigh the options.</p>
                    <a href="{{ route('center-of-excellence', 'software-consulting-services') }}">Explore consulting <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                </article>
            </div>
        </div>
    </section>

    <section class="company-wrap company-section company-split company-values" aria-labelledby="values-title">
        <div>
            <div class="company-section-title">
                <div class="company-label">Our principles</div>
            <h2 id="values-title">What guides our work</h2>
            </div>
        </div>
        <div>
            <details open>
                <summary>Our mission</summary>
                <p>Make computers and connectivity easier to access for individuals, businesses and communities.</p>
            </details>
            <details>
                <summary>Our vision</summary>
                <p>Build a Kenyan company known worldwide for the quality of its computers, retail service and connectivity solutions.</p>
            </details>
            <details>
                <summary>Our purpose</summary>
                <p>Help people connect with one another, learn and work together through technology.</p>
            </details>
        </div>
    </section>

    @if ($articles->isNotEmpty())
        <section class="company-wrap company-section company-split company-articles" aria-labelledby="articles-title">
            <div>
                <div class="company-section-title">
                <div class="company-label">From our blog</div>
                <h2 id="articles-title">Latest articles</h2>
            </div>
            </div>
            <div>
                @foreach ($articles as $article)
                    <a href="{{ route('blogs', $article->slung) }}">
                        <span>
                            @if ($article->created_at)
                                <small>{{ \Illuminate\Support\Carbon::parse($article->created_at)->format('j M Y') }}</small>
                            @endif
                            {{ $article->title }}
                        </span>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="company-visit" aria-labelledby="visit-title">
        <div class="company-wrap company-section company-split">
            <div>
                <div class="company-section-title">
                <div class="company-label">Get in touch</div>
                <h2 id="visit-title">Visit us in Nairobi</h2>
            </div>
                <p>Revlon Professional Plaza, 2nd Floor, Suite 1<br>Biashara Street, Nairobi CBD</p>
                <a href="https://g.page/royaltech-computers-ltd?share">Get directions <i class="fa fa-location-arrow" aria-hidden="true"></i></a>
            </div>
            <div class="company-contact">
                <a href="tel:+254724404935"><i class="fa fa-phone" aria-hidden="true"></i> 0724 404 935</a>
                <a href="mailto:info@royaltech.co.ke"><i class="fa fa-envelope-o" aria-hidden="true"></i> info@royaltech.co.ke</a>
                <a class="company-button" href="https://wa.me/254724404935"><i class="fa fa-whatsapp" aria-hidden="true"></i> Chat on WhatsApp</a>
            </div>
        </div>
    </section>
</main>
<script>
(() => {
    const gallery = document.querySelector('.company-gallery');
    const photos = gallery.querySelectorAll('figure');
    const controls = gallery.querySelector('.company-controls');
    let current = 0;

    function move(step) {
        photos[current].hidden = true;
        current = (current + step + photos.length) % photos.length;
        photos[current].hidden = false;
    }

    controls.hidden = false;
    controls.firstElementChild.addEventListener('click', () => move(-1));
    controls.lastElementChild.addEventListener('click', () => move(1));
    gallery.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft') move(-1);
        if (event.key === 'ArrowRight') move(1);
    });
})();
</script>
@endsection
