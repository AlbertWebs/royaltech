@extends('front.master-other')

@section('page-class', 'company-page')

@push('page-styles')
    @foreach(['company', 'projects'] as $sheet)
        <link rel="stylesheet" href="{{ asset("corporate/css/$sheet.css") }}?v={{ filemtime(public_path("corporate/css/$sheet.css")) }}">
    @endforeach
@endpush

@section('content')
<main class="company portfolio">
    <div class="company-mobile company-wrap">
        <a href="{{ url('/') }}"><img src="{{ asset('uploads/logo-theme.png') }}" alt="RoyalTech home" width="94" height="60"></a>
        <a href="tel:+254724404935">0724 404 935</a>
    </div>
    <section class="portfolio-intro">
        <div class="company-wrap">
            <div class="company-label">RoyalTech · Kenya</div>
            <h1>Our Projects</h1>
            <p>See how we set up laptops for training, meetings and events, from a single boardroom to a full election tallying hall.</p>
            <div class="company-actions">
                <a class="company-button" href="#projects">Explore projects <i class="fa fa-arrow-down" aria-hidden="true"></i></a>
                <a href="{{ route('laptops-for-hire') }}">Get a hire quote <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
    <section class="company-wrap project-list" id="projects" aria-labelledby="project-heading">
        <h2 id="project-heading">Project gallery</h2>
        <div class="project-grid">
            @foreach($projects as $client => $project)
                @php
                    $photos = array_values(array_filter($project['photos'], fn ($file) => is_file(public_path('uploads/portfolio/'.$file))));
                    $group = 'project-'.$loop->index;
                @endphp
                <article>
                    @if($photos)
                        <div class="project-photos">
                            @foreach($photos as $photo)
                                <a href="{{ asset('uploads/portfolio/'.$photo) }}" data-fancybox="{{ $group }}" data-caption="{{ $client }}"
                                   aria-label="Enlarge {{ $client }} photo {{ $loop->iteration }} of {{ count($photos) }}">
                                    <img src="{{ asset('uploads/portfolio/'.$photo) }}" alt="{{ $client }} · {{ $project['type'] }}, view {{ $loop->iteration }}" loading="lazy">
                                    @if($loop->first)
                                        <span><i class="fa fa-expand" aria-hidden="true"></i> {{ count($photos) }} photos</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="project-art"><img src="{{ asset('store/account.svg') }}" alt="Laptop hire illustration"></div>
                    @endif
                    <div class="project-text">
                        <small>{{ $project['type'] }}</small>
                        <h3>{{ $client }}</h3>
                        @if($project['description'])<p>{{ $project['description'] }}</p>@endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    <section class="company-visit company-section">
        <div class="company-wrap">
            <h2>Planning a similar setup?</h2>
            <p>Tell us your venue, dates and how many people need a laptop.</p>
            <div class="company-actions">
                <a class="company-button" href="{{ route('laptops-for-hire') }}">Request a hire quote</a>
                <a href="{{ route('contact-us') }}">Contact our team <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
</main>
@endsection
