@extends('front.information')

@section('label', 'Contact us')
@section('heading')Talk to <span>RoyalTech</span>@endsection
@section('intro', 'Looking for a laptop, planning an event or following up on an order? Our Nairobi team can help.')

@section('shortcut')
    <a class="rt-shortcut" href="#enquiry">Send a message <i class="fa fa-arrow-down" aria-hidden="true"></i></a>
@endsection

@section('body-content')
<div class="rt-width rt-contact">
    <section aria-labelledby="direct">
        <h2 id="direct">Get in touch</h2>
        <a class="rt-channel" href="tel:+254724404935">
            <i class="fa fa-phone" aria-hidden="true"></i>
            <span><strong>Call us</strong>0724 404 935</span>
            <i class="fa fa-angle-right" aria-hidden="true"></i>
        </a>
        <a class="rt-channel" href="https://wa.me/254724404935">
            <i class="fa fa-whatsapp" aria-hidden="true"></i>
            <span><strong>WhatsApp</strong>Chat with our team</span>
            <i class="fa fa-angle-right" aria-hidden="true"></i>
        </a>
        <div class="rt-channel">
            <i class="fa fa-envelope-o" aria-hidden="true"></i>
            <div><strong>Email us</strong><a href="mailto:info@royaltech.co.ke">info@royaltech.co.ke</a><br><a href="mailto:sales@royaltech.co.ke">sales@royaltech.co.ke</a></div>
        </div>
        <a class="rt-channel" href="#location">
            <i class="fa fa-map-marker" aria-hidden="true"></i>
            <span><strong>Visit our office</strong>Revlon Professional Plaza, 2nd floor, Suite&nbsp;1<br>Biashara Street, Nairobi</span>
            <i class="fa fa-angle-down" aria-hidden="true"></i>
        </a>
        <a class="rt-hire" href="{{ route('laptops-for-hire') }}">Request a laptop hire quote <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
    </section>
    <section class="rt-paper" id="enquiry" aria-labelledby="form-title">
        <h2 id="form-title">Send us a message</h2>
        @if (session('enquiry_sent'))
            <p class="rt-note" role="status">Thanks for getting in touch. Your message was sent to our team.</p>
        @elseif ($errors->any())
            <div class="rt-note rt-error" role="alert">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif
        <form method="post" action="{{ route('message') }}">
            @csrf
            <input type="text" hidden name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            <label>Full name<input name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required></label>
            <label>Email address<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required></label>
            <label>Phone <span>(optional)</span><input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="30"></label>
            <label>How can we help?
                <select name="subject" required>
                    <option value="">Select a topic</option>
                    @foreach (['Equipment hire', 'Buy a computer', 'Order enquiry', 'Technical support', 'IT consulting', 'Other'] as $topic)
                        <option @selected(old('subject') === $topic)>{{ $topic }}</option>
                    @endforeach
                </select>
            </label>
            <label class="rt-wide">Message<textarea name="message" rows="4" maxlength="3000" required placeholder="Tell us what you need…">{{ old('message') }}</textarea></label>
            <div class="rt-submit rt-wide">
                <a href="{{ route('privacy-policy') }}">Privacy policy</a>
                <button type="submit">Send message <i class="fa fa-paper-plane-o" aria-hidden="true"></i></button>
            </div>
        </form>
    </section>
</div>
<section class="rt-width rt-map" id="location" aria-labelledby="visit">
    <div><h2 id="visit">Find us in Nairobi</h2><a href="https://g.page/royaltech-computers-ltd?share">Get directions <i class="fa fa-location-arrow" aria-hidden="true"></i></a></div>
    <iframe title="RoyalTech Computers on Biashara Street, Nairobi" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15955.278993654827!2d36.8226812!3d-1.2819167!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x142d695dd96dcf02!2sRoyaltech%20Computers%20Limited!5e0!3m2!1sen!2ske!4v1658128762744!5m2!1sen!2ske" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>
@endsection
