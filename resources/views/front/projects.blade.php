@extends('front.master-other')

@section('page-class', 'company-page')

@push('page-styles')
    <link rel="stylesheet" href="{{ asset('corporate/css/company.css') }}?v={{ filemtime(public_path('corporate/css/company.css')) }}">
@endpush

@section('content')
<main class="company">
    <div class="company-mobile company-wrap">
        <a href="{{ url('/') }}"><img src="{{ asset('uploads/logo-theme.png') }}" alt="RoyalTech home" width="94" height="60"></a>
        <a href="tel:+254724404935">0724 404 935</a>
    </div>
    <section class="company-hero">
        <div class="company-wrap">
            <div class="company-label">Laptop hire in Kenya</div>
            <h1>Our Projects</h1>
            <p>Explore the laptop setups we’ve prepared for training sessions, board meetings and election tallying.</p>
        </div>
    </section>
    <div class="company-wrap company-section project-grid">
        @foreach($projects as $client => $photos)
            @php
                $available = array_values(array_filter($photos, fn($file) => is_file(public_path('uploads/portfolio/'.$file))));
                $group = 'project-'.$loop->index;
            @endphp
            @continue(!$available)
            <section>
                @foreach($available as $photo)
                    <a href="{{ asset('uploads/portfolio/'.$photo) }}" data-fancybox="{{ $group }}" data-caption="{{ $client }}"
                       @if(!$loop->first) hidden @endif aria-label="View {{ $client }} photo {{ $loop->iteration }}">
                        @if($loop->first)
                            <img src="{{ asset('uploads/portfolio/'.$photo) }}" alt="{{ $client }} laptop setup">
                            <span><i class="fa fa-camera" aria-hidden="true"></i> {{ count($available) }} photos</span>
                        @endif
                    </a>
                @endforeach
                <h2>{{ $client }}</h2>
            </section>
        @endforeach
    </div>
    <section class="company-visit company-section">
        <div class="company-wrap">
            <h2>Planning your own event?</h2>
            <div class="company-actions">
                <a class="company-button" href="{{ route('laptops-for-hire') }}">Request a hire quote</a>
                <a href="{{ route('contact-us') }}">Contact our team <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
</main>
@endsection
