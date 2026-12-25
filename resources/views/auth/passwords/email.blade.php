@extends('auth.account-layout')

@section('page-title', 'Forgot password?')

@section('form')
<form class="flow-login" method="post" action="{{ route('password.email') }}">
    @csrf
    <h2>Request a reset link</h2>
    <p>Enter the email address you use to sign in to RoyalTech.</p>
    <label for="email">Email address</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
    @error('email')<small class="flow-error" role="alert">{{ $message }}</small>@enderror
    <button type="submit" class="basket-primary">Send reset link</button>
    <p class="flow-switch"><a href="{{ route('login') }}">Back to sign in</a></p>
</form>
@endsection
