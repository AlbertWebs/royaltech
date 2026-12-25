@extends('auth.account-layout')

@section('page-title', 'Reset password')

@section('form')
<form method="post" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <h2>Choose a new password</h2>
    <label for="email">Email address</label>
    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
    @error('email')<small class="flow-error" role="alert">{{ $message }}</small>@enderror
    @include('auth.new-password')
    <button type="submit" class="basket-primary">Reset password</button>
    <p class="flow-switch"><a href="{{ route('password.request') }}">Request another link</a></p>
</form>
@endsection
