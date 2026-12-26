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
        <nav aria-label="On this page">
            <h2>On this page</h2>
            <a href="#faulty">Faulty goods</a>
            <a href="#warranty">Warranty claims</a>
            <a href="#request">Request a return</a>
        </nav>
        <button type="button" onclick="window.print()"><i class="fa fa-print" aria-hidden="true"></i> Print or save PDF</button>
    </aside>
    <article class="rt-paper">
        <section id="faulty">
            <h2>Faulty goods</h2>
            <p>If an item arrives faulty, please notify RoyalTech within 24 hours of receiving it and request a return. Include your order number and a description of the fault so our team can assess the issue and advise you on the next steps.</p>
        </section>
        <section id="warranty">
            <h2>Warranty claims</h2>
            <p>If your item has a warranty, you may report a covered fault within the warranty period specified for that product. Claims are assessed according to the applicable warranty terms. Please keep your proof of purchase and warranty documentation.</p>
        </section>
        <section id="request">
            <h2>Request a return</h2>
            <p>Email <a href="mailto:info@royaltech.co.ke">info@royaltech.co.ke</a> or call <a href="tel:+254724404935">0724 404 935</a> with your order number, the date you received the item and details of the fault. Photos or a short video can help our team assess the problem.</p>
            <p>Contact us for return instructions before sending the item. We will advise you on the available resolution after assessing the fault and any applicable warranty.</p>
            <p>This policy does not limit any rights you may have under applicable consumer protection law.</p>
        </section>
        <a class="rt-top" href="#info-top">Back to top <i class="fa fa-arrow-up" aria-hidden="true"></i></a>
    </article>
</div>
@endsection
