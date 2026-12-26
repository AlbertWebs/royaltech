@extends('admin.master')

@section('content')
<div class="mb-6">
    <a class="text-indigo-600" href="{{ url('admin/products') }}">← Products</a>
    <h1 class="text-2xl font-bold text-gray-900 mt-3">Google Merchant readiness</h1>
    <p class="text-gray-600 mt-2">Review missing product attributes and download the ready items for Merchant Center.</p>
</div>
@if(session('status'))<p role="status" class="text-green-700 mb-4">{{ session('status') }}</p>@endif
@if($errors->any())
    <div role="alert" class="text-red-700 mb-4">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
@endif
<div class="flex flex-wrap gap-3 mb-5">
    @foreach(['all' => 'All products', 'ready' => 'Ready', 'review' => 'Review identifiers', 'missing' => 'Missing data'] as $key => $label)
        <a href="{{ route('admin.merchant.index', ['status' => $key]) }}"
           class="rounded-lg border px-4 py-3 {{ $filter === $key ? 'bg-indigo-600 text-white' : 'bg-white text-gray-800' }}">
            {{ $label }} · {{ $counts[$key] }}
        </a>
    @endforeach
</div>
<a class="inline-block bg-indigo-600 text-white rounded-lg px-5 py-3 mb-5" href="{{ route('admin.merchant.export') }}">Download ready products (.tsv)</a>
<p class="text-sm text-gray-600 mb-4">The export includes only products passing these local checks. Google makes the final approval decision. Verify image quality, landing page access, shipping settings and price consistency in Merchant Center.</p>
<div class="overflow-x-auto bg-white rounded-xl border">
<table class="w-full text-left text-sm">
    <thead class="bg-gray-100 text-gray-700"><tr><th class="p-4">Product</th><th class="p-4">Readiness</th><th class="p-4">Missing or needs review</th><th class="p-4">Actions</th></tr></thead>
    <tbody>
    @forelse($products as $entry)
        @php $product = $entry['product']; $audit = $entry['audit']; @endphp
        <tr class="border-t align-top">
            <td class="p-4"><strong>{{ $product->name }}</strong><p class="text-gray-500">#{{ $product->id }}</p></td>
            <td class="p-4">
                @if($audit['issues'])
                    <span class="text-red-700">Missing data</span>
                @elseif($audit['warnings'])
                    <span class="text-amber-700">Review</span>
                @else
                    <span class="text-green-700">Ready</span>
                @endif
            </td>
            <td class="p-4"><ul class="space-y-1">
                @forelse(array_merge($audit['issues'], $audit['warnings']) as $issue)
                    <li class="text-gray-700">• {{ $issue }}</li>
                @empty
                    <li class="text-green-700">All local checks passed</li>
                @endforelse
            </ul></td>
            <td class="p-4">
                <a class="text-indigo-600" href="{{ url('admin/editProducts/'.$product->id) }}">Edit product</a>
                <details class="mt-3">
                    <summary class="cursor-pointer text-indigo-600">Edit identifiers</summary>
                    <form method="post" action="{{ route('admin.merchant.identifiers', $product) }}" class="space-y-2 mt-3">
                        @csrf @method('PATCH')
                        <label class="block">GTIN
                            <input class="block border rounded p-2 w-full" name="gtin" value="{{ $product->gtin }}" maxlength="14">
                        </label>
                        <label class="block">Manufacturer part number
                            <input class="block border rounded p-2 w-full" name="mpn" value="{{ $product->mpn }}" maxlength="70">
                        </label>
                        <label class="block">Identifiers exist
                            <select name="identifier_exists" class="block border rounded p-2 w-full">
                                <option value="" @selected($product->identifier_exists === null)>Unknown</option>
                                <option value="1" @selected($product->identifier_exists !== null && (bool) $product->identifier_exists)>Yes</option>
                                <option value="0" @selected($product->identifier_exists !== null && !(bool) $product->identifier_exists)>No, manufacturer assigned none</option>
                            </select>
                        </label>
                        <button class="bg-indigo-600 text-white rounded px-3 py-2">Save identifiers</button>
                    </form>
                </details>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="p-6 text-gray-600">No products in this category.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
