@extends('front.information')

@section('label', 'RoyalTech · Legal')
@section('heading', $heading)
@section('intro', $description)

@section('body-content')
<nav aria-label="Legal documents" class="rt-tabs">
    <div class="rt-width">
        @foreach (['return-policy' => 'Return Policy', 'privacy-policy' => 'Privacy Policy', 'terms-and-conditions' => 'Terms and Conditions', 'copyright' => 'Copyright'] as $route => $label)
            <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </div>
</nav>
<div class="rt-width rt-legal">
    <aside>
        @if ($sections->count() > 1)
            <nav aria-label="On this page">
                <h2>On this page</h2>
                @foreach ($sections as $section)
                    <a href="#section-{{ $loop->iteration }}">{{ $section->title }}</a>
                @endforeach
            </nav>
        @endif
        <button type="button" onclick="window.print()"><i class="fa fa-print" aria-hidden="true"></i> Print or save PDF</button>
        <a href="{{ route('contact-us') }}"><i class="fa fa-comment-o" aria-hidden="true"></i> Ask a question</a>
    </aside>
    <article class="rt-paper">
        @if (request()->routeIs('copyright'))
            @include('front.copyright')
        @else
            @forelse ($sections as $section)
                <section id="section-{{ $loop->iteration }}">
                    <h2>{{ $section->title }}</h2>
                    <div class="rt-copy">{!! html_entity_decode($section->content, ENT_QUOTES, 'UTF-8') !!}</div>
                </section>
            @empty
                <p>This document is currently unavailable. Please <a href="{{ route('contact-us') }}">contact us</a> for a copy.</p>
            @endforelse
        @endif
        <a class="rt-top" href="#info-top">Back to top <i class="fa fa-arrow-up" aria-hidden="true"></i></a>
    </article>
</div>
@endsection
