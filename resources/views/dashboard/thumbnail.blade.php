<span class="thumb">
    @if($product?->image_one)
        <img src="{{ asset('uploads/products/'.$product->image_one) }}" alt="" width="60" height="56" loading="lazy">
    @else
        <i class="fa fa-cube" aria-hidden="true"></i>
    @endif
</span>
