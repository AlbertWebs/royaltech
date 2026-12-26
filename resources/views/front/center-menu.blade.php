<details class="center-menu">
    <summary class="center-toggle" aria-label="Main menu">
        <i class="fa fa-bars" aria-hidden="true"></i><span>Menu</span>
    </summary>
    <div class="center-links">
        <a href="{{ url('/') }}">Home</a>
        <details>
            <summary>Hire <i class="fa fa-angle-down" aria-hidden="true"></i></summary>
            <a href="{{ url('laptops-for-hire') }}">Laptops</a>
            <a href="{{ url('tablets-for-hire') }}">Tablets</a>
            <a href="{{ url('macbook-for-hire') }}">MacBooks</a>
            <a href="{{ url('projectors-for-hire') }}">Projectors</a>
        </details>
        <a href="{{ url('e-commerce') }}">Shop Online</a>
        <a href="{{ route('company') }}">The Company</a>
        <details>
            <summary>Our Services <i class="fa fa-angle-down" aria-hidden="true"></i></summary>
            @foreach(DB::table('services')->get() as $service)
                <a href="{{ route('center-of-excellence', service_slug($service->slung)) }}">{{ $service->title }}</a>
            @endforeach
        </details>
    </div>
</details>
