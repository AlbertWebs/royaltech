@extends('front.master-other')

@section('page-class', 'service-page coe-page')

@push('page-styles')
    <link rel="stylesheet" href="{{ asset('corporate/css/excellence.css') }}?v={{ filemtime(public_path('corporate/css/excellence.css')) }}">
@endpush

@section('content')
@php
    $isAi = $canonical === 'ai-consulting-and-custom-ai-integration-services';
    $isHire = $canonical === 'laptops-for-hires';
    [$action, $destination] = match ($canonical) {
        'laptops-for-hires' => ['Get a hire quote', route('laptops-for-hire').'#hire'],
        'computers-sale', 'computer-parts' => ['Browse the shop', url('e-commerce').'#catalog'],
        'office-stationery', 'softwares' => ['Request a quote', route('contact-us')],
        'data-recovery' => ['Discuss recovery', route('contact-us')],
        default => ['Request a consultation', route('contact-us')],
    };
    $whatsapp = 'https://wa.me/254724404935?text='.rawurlencode("Hello RoyalTech, I’d like to know more about ".$heading.'.');
@endphp
<main class="coe">
    <div class="coe-mobile coe-wrap">
        <a href="{{ url('/') }}"><img width="95" height="60" src="{{ asset('uploads/logo-theme.png') }}" alt="RoyalTech home"></a>
        @if ($otherServices->isNotEmpty())
            <a href="#coe-services">Other services <span aria-hidden="true" class="fa fa-angle-down"></span></a>
        @endif
    </div>
    <section class="coe-hero" aria-labelledby="coe-title">
        @if ($service->image)
            <img src="{{ asset('uploads/services/'.$service->image) }}" alt="" fetchpriority="high">
        @endif
        <div class="coe-wrap">
            <div class="coe-label">Center of Excellence</div>
            <h1 id="coe-title">{{ $heading }}</h1>
            <p>{{ $description }}</p>
            <div class="coe-actions">
                <a class="coe-button" href="{{ $destination }}">{{ $action }} <span class="fa fa-arrow-right" aria-hidden="true"></span></a>
                <a class="coe-more" href="{{ $whatsapp }}"><span class="fa fa-whatsapp" aria-hidden="true"></span> Chat on WhatsApp</a>
            </div>
        </div>
    </section>

    @if ($highlights)
        <ul class="coe-wrap coe-highlights">
            @foreach ($highlights as $highlight)
                <li><span class="fa fa-check" aria-hidden="true"></span>{{ $highlight }}</li>
            @endforeach
        </ul>
    @endif

    @if ($isAi)
        @include('front.ai-consulting')
    @else
        <div class="coe-wrap coe-section coe-overview">
            <article class="coe-copy">
                <div class="coe-label">Overview</div>
                <h2>{{ $isHire ? 'Flexible laptop rental in Nairobi' : $heading.' in Kenya' }}</h2>
                {!! html_entity_decode($service->content ?? '', ENT_QUOTES, 'UTF-8') !!}
                @if (filled($service->content_one))
                    <div class="coe-extra">
                        {!! str_replace('href="https://dovecomputers.co.ke/"', 'href="'.url('e-commerce').'"', html_entity_decode($service->content_one, ENT_QUOTES, 'UTF-8')) !!}
                    </div>
                @endif
            </article>
            <aside class="coe-help">
                <span class="coe-icon fa fa-{{ $isHire ? 'laptop' : 'comments-o' }}" aria-hidden="true"></span>
                <h3>{{ $isHire ? 'Planning a rental?' : 'Have a question?' }}</h3>
                <p>{{ $isHire ? 'Tell us how many laptops you need, your dates and the software you plan to run.' : 'Talk to our Nairobi team about your requirements, pricing and next steps.' }}</p>
                <a href="tel:+254724404935"><span class="fa fa-phone" aria-hidden="true"></span>0724 404 935</a>
                <a href="mailto:info@royaltech.co.ke"><span class="fa fa-envelope-o" aria-hidden="true"></span>info@royaltech.co.ke</a>
                <a class="coe-button" href="{{ $destination }}">{{ $action }} <span class="fa fa-arrow-right" aria-hidden="true"></span></a>
            </aside>
        </div>
    @endif

    @if ($otherServices->isNotEmpty())
        <div class="coe-wrap coe-directory">
            <details id="coe-services">
                <summary>Explore other services</summary>
                <div>
                    @foreach ($otherServices as $other)
                        @php($slug = service_slug($other->slung))
                        <a href="{{ route('center-of-excellence', $slug) }}">{{ $pages[$slug][0] ?? $other->title }}</a>
                    @endforeach
                </div>
            </details>
        </div>
    @endif
    <section class="coe-contact" aria-labelledby="coe-contact-title">
        <div class="coe-wrap coe-section">
            <h2 id="coe-contact-title">{{ $isAi ? 'What would you like to automate?' : 'Talk to RoyalTech' }}</h2>
            <div class="coe-actions">
                <a class="coe-button" href="{{ $destination }}">{{ $action }} <span class="fa fa-arrow-right" aria-hidden="true"></span></a>
                <a class="coe-more" href="tel:+254724404935"><span class="fa fa-phone" aria-hidden="true"></span> 0724 404 935</a>
            </div>
        </div>
    </section>
</main>
@endsection
