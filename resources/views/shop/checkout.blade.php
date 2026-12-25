@extends('shop.master-cart')

@section('page-title', 'Checkout')

@section('content')
<main class="basket">
    <div class="basket-wrap">
        <div class="basket-heading">
            <h1>Checkout</h1>
            <a class="basket-back" href="{{ route('cart.list') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to cart</a>
        </div>
        @include('shop.summary-link')
        <div class="basket-layout">
            <form class="flow-card" action="{{ route('checkout-update') }}" method="post">
                @csrf
                <div class="flow-inner">
                    <h2>Contact and delivery</h2>
                    <p>Check your details before continuing. Changes will also update your account.</p>
                    @include('shop.customer-fields', ['registering' => false])
                    <label for="notes">Delivery notes (optional)</label>
                    <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="Building, floor or delivery instructions">{{ old('notes') }}</textarea>
                    @error('notes')<small class="flow-error">{{ $message }}</small>@enderror
                    <label class="flow-agree">
                        <input type="checkbox" name="terms" value="1" required @checked(old('terms'))>
                        <span>I agree to the <a href="{{ route('terms-and-conditions') }}" target="_blank" rel="noopener">terms and conditions</a>.</span>
                    </label>
                    @error('terms')<small class="flow-error">{{ $message }}</small>@enderror
                    <button type="submit" class="basket-primary">Continue to payment <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                </div>
            </form>
            @include('shop.order-summary')
        </div>
    </div>
</main>
@endsection
