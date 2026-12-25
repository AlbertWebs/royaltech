@extends('auth.account-layout')

@section('page-title', 'Create an account')

@section('form')
<form method="post" action="{{ route('register') }}">
    @csrf
    <h2>Your details</h2>
    <p>Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
    @include('shop.customer-fields', ['registering' => true])
    @include('auth.new-password')
    <label class="flow-agree">
        <input type="checkbox" name="agree" value="1" required @checked(old('agree'))>
        <span>I agree to the <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">privacy policy</a>.</span>
    </label>
    <button class="basket-primary" type="submit">Create account <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
</form>
@endsection
