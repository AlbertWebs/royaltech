@extends('shop.master-quick')

@section('content')
@php
    $images = collect([$item->image_one, $item->image_two, $item->image_three, $item->image_four])
        ->filter()->unique()->values();
    $available = strtolower(trim((string) $item->stock)) === 'in stock' && $item->price > 0;
@endphp
<main>
    <section class="gallery" aria-label="Product photos">
        <img id="photo" src="{{ asset('uploads/products/'.($images->first() ?: 'rcl-holder.png')) }}" alt="{{ $item->name }}">
        @if ($images->count() > 1)
            <div class="thumbs">
                @foreach ($images as $image)
                    <button type="button" aria-label="Show photo {{ $loop->iteration }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        <img src="{{ asset('uploads/products/'.$image) }}" alt="">
                    </button>
                @endforeach
            </div>
        @endif
    </section>
    <section class="details" aria-labelledby="product-name">
        <span class="status {{ $available ? 'available' : '' }}">{{ $available ? 'In stock' : 'Currently unavailable' }}</span>
        <h1 id="product-name">{{ $item->name }}</h1>
        @if ($item->price > 0)
            <div class="price">
                <strong>KES {{ number_format($item->price, 2) }}</strong>
                @if ($item->price_raw > $item->price)
                    <del>KES {{ number_format($item->price_raw, 2) }}</del>
                @endif
            </div>
        @endif
        <dl>
            @foreach (['Brand' => $item->brand, 'Condition' => $item->pro_condition, 'SKU' => $item->sku] as $label => $value)
                @if ($value)
                    <dt>{{ $label }}</dt><dd>{{ $value }}</dd>
                @endif
            @endforeach
        </dl>
        @if ($available)
            <form action="{{ route('add-to-cart', $item->id) }}">
                <label for="quantity">Qty</label>
                <input id="quantity" name="quantity" type="number" min="1" max="1000" value="1" required>
                <button type="submit">Add to cart</button>
            </form>
            <p role="alert" hidden>Couldn’t confirm the update. <a target="_top" href="{{ route('cart.list') }}">Check your cart</a></p>
        @endif
        <a href="{{ route('product', $item->slung) }}" target="_top">View full product details &rarr;</a>
    </section>
</main>
<script>
    const thumbs = document.querySelectorAll('.thumbs button');
    thumbs.forEach(button => button.addEventListener('click', () => {
        document.getElementById('photo').src = button.querySelector('img').src;
        thumbs.forEach(thumb => thumb.setAttribute('aria-pressed', String(thumb === button)));
    }));

    document.querySelector('form')?.addEventListener('submit', async event => {
        event.preventDefault();
        const form = event.currentTarget;
        const button = form.querySelector('button');
        if (button.disabled) return;
        button.disabled = true;
        const alert = document.querySelector('[role=alert]');
        alert.hidden = true;
        try {
            const url = new URL(form.action);
            url.search = new URLSearchParams(new FormData(form));
            const response = await fetch(url, {cache: 'no-store', headers: {Accept: 'application/json'}});
            if (!response.ok || !(await response.json()).cartCount) throw new Error();
            window.top.location.href = {{ Js::from(route('cart.list')) }};
        } catch {
            alert.hidden = false;
            button.disabled = false;
        }
    });
</script>
@endsection
