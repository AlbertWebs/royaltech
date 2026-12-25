@extends('auth.account-layout')

@section('page-title', 'Sign in')

@section('form')
<form class="flow-login" method="post" action="{{ route('login') }}">
    @csrf
    <h2>Welcome back</h2>
    <p>{{ \Cart::getContent()->isEmpty() ? 'Sign in to your RoyalTech account.' : 'Sign in to confirm delivery details and continue to payment.' }}</p>
    <label for="email">Email address</label>
    <input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required
        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
    @error('email')<small class="flow-error" id="email-error" role="alert">{{ $message }}</small>@enderror
    <label for="password">Password</label>
    <div class="flow-password">
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button type="button" aria-controls="password" aria-label="Show password" hidden><i class="fa fa-eye" aria-hidden="true"></i></button>
    </div>
    @error('password')<small class="flow-error" role="alert">{{ $message }}</small>@enderror
    <div class="flow-options">
        <label><input name="remember" type="checkbox" value="1" @checked(old('remember'))> Remember me</label>
        <a href="{{ route('password.request') }}">Forgot password?</a>
    </div>
    <button class="basket-primary" type="submit">Sign in <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
    <p class="flow-switch">New to RoyalTech? <a href="{{ route('register') }}">Create an account</a></p>
</form>
@endsection

@section('scripts')
<script>
    const toggle = document.querySelector('.flow-password button');
    const password = document.getElementById('password');
    toggle.hidden = false;
    toggle.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        toggle.firstElementChild.className = show ? 'fa fa-eye-slash' : 'fa fa-eye';
    });
</script>
@endsection
