@extends('shop.master-cart')

@section('page-title', 'Checkout')

@push('page-styles')
    <link rel="stylesheet" href="{{ asset('commerce/css/order-review.css') }}?v={{ filemtime(public_path('commerce/css/order-review.css')) }}">
@endpush

@section('content')
<main class="basket review">
    <div class="basket-wrap">
        <div class="basket-heading">
            <h1>Checkout</h1>
            <a class="basket-back" href="{{ route('cart.list') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to cart</a>
        </div>
        @include('shop.summary-link')
        <form class="review-layout" action="{{ route('checkout-update') }}" method="post">
            @csrf
            <div class="review-customer">
                <section class="flow-card" aria-labelledby="contact-title">
                    <h2 id="contact-title"><i class="fa fa-user" aria-hidden="true"></i> Your personal details</h2>
                    @include('shop.customer-fields', ['registering' => false, 'fields' => ['name', 'email', 'mobile']])
                </section>

                <section class="flow-card" aria-labelledby="address-title">
                    <h2 id="address-title"><i class="fa fa-map-marker" aria-hidden="true"></i> Your address</h2>
                    @include('shop.customer-fields', ['registering' => false, 'fields' => ['company', 'address', 'country']])
                    <p class="review-hint">Changes to your contact and delivery details also update your account.</p>
                </section>
            </div>

            <div class="review-order">
                <section class="flow-card" id="order-summary" tabindex="-1" aria-labelledby="cart-title">
                    <h2 id="cart-title">
                        <i class="fa fa-shopping-cart" aria-hidden="true"></i> Shopping cart
                        <span>{{ $totals['count'] }} {{ Str::plural('item', $totals['count']) }}</span>
                    </h2>
                    <table class="review-table" aria-labelledby="cart-title">
                        <thead>
                            <tr>
                                <th scope="col">Image</th>
                                <th scope="col">Product name</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Unit price</th>
                                <th scope="col">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cartItems as $item)
                                <tr>
                                    <td class="review-photo">
                                        @if ($item->attributes->image)
                                            <img src="{{ asset('uploads/products/'.$item->attributes->image) }}" alt="" width="76" height="76">
                                        @else
                                            <i class="fa fa-image" aria-hidden="true"></i>
                                        @endif
                                    </td>
                                    <th scope="row">{{ $item->name }}</th>
                                    <td class="review-qty">
                                        <span>{{ $item->quantity }}</span>
                                        <a href="{{ route('cart.list') }}#cart-item-{{ $item->id }}" aria-label="Edit quantity of {{ $item->name }}">Edit cart</a>
                                    </td>
                                    <td class="review-price">KES {{ number_format($item->price, 2) }}</td>
                                    <td class="review-line">KES {{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <dl class="review-totals">
                        <div><dt>Subtotal</dt><dd>KES {{ number_format($totals['subtotal'], 2) }}</dd></div>
                        <div><dt>Shipping per item</dt><dd>KES {{ number_format($totals['rate'], 2) }}</dd></div>
                        <div><dt>Total shipping</dt><dd>KES {{ number_format($totals['shipping'], 2) }}</dd></div>
                        <div><dt>Discount</dt><dd>KES 0.00</dd></div>
                        <div><dt>VAT (0%)</dt><dd>KES 0.00</dd></div>
                        <div><dt>Total</dt><dd>KES {{ number_format($totals['total'], 2) }}</dd></div>
                    </dl>
                </section>

                <section class="flow-card" aria-labelledby="comments-title">
                    <h2 id="comments-title"><i class="fa fa-pencil" aria-hidden="true"></i> Order comments <span>Optional</span></h2>
                    <div class="review-comments">
                        <textarea id="notes" name="notes" aria-labelledby="comments-title" rows="3" maxlength="1000" placeholder="Add delivery instructions or a note about your order">{{ old('notes') }}</textarea>
                        @error('notes')<small class="flow-error" role="alert">{{ $message }}</small>@enderror
                        <div class="review-confirm">
                            <div>
                                <label class="flow-agree">
                                    <input type="checkbox" name="terms" value="1" required @checked(old('terms'))>
                                    <span>I agree to the <a href="{{ route('terms-and-conditions') }}" target="_blank" rel="noopener">terms and conditions</a>.</span>
                                </label>
                                @error('terms')<small class="flow-error" role="alert">{{ $message }}</small>@enderror
                            </div>
                            <button type="submit" class="basket-primary">Continue to payment <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                        </div>
                    </div>
                </section>
            </div>
        </form>
    </div>
</main>
@endsection
