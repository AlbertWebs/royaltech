{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
@if($index)
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($entries as $path => $image)
    <sitemap><loc>{{ $origin.$path }}</loc></sitemap>
@endforeach
</sitemapindex>
@else
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach($entries as $path => $image)
    <url>
        <loc>{{ $origin.$path }}</loc>
        @if($image)
        <image:image><image:loc>{{ $origin.$image }}</image:loc></image:image>
        @endif
    </url>
@endforeach
</urlset>
@endif
