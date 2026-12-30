<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\MerchantFeed;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MerchantController extends Controller
{
    private function storefrontUrl(): string
    {
        // Older cached configurations may predate config/merchant.php.
        $url = config('merchant.storefront_url');

        return is_string($url) && trim($url) !== '' ? trim($url) : 'https://royaltech.co.ke';
    }

    public function index(Request $request, MerchantFeed $feed)
    {
        $base = $this->storefrontUrl();
        $products = Product::orderByDesc('id')->get()->map(fn ($product) => [
            'product' => $product,
            'audit' => $feed->inspect($product, $base),
        ]);
        $filter = $request->query('status', 'all');
        $counts = [
            'all' => $products->count(),
            'ready' => $products->filter(fn ($p) => !$p['audit']['issues'] && !$p['audit']['warnings'])->count(),
            'review' => $products->filter(fn ($p) => !$p['audit']['issues'] && $p['audit']['warnings'])->count(),
            'missing' => $products->filter(fn ($p) => (bool) $p['audit']['issues'])->count(),
        ];
        $products = $products->filter(fn ($p) => match ($filter) {
            'ready' => !$p['audit']['issues'] && !$p['audit']['warnings'],
            'review' => !$p['audit']['issues'] && $p['audit']['warnings'],
            'missing' => (bool) $p['audit']['issues'],
            default => true,
        })->values();

        return view('admin.merchant', compact('products', 'counts', 'filter'));
    }

    public function identifiers(Request $request, Product $product, MerchantFeed $feed)
    {
        $data = $request->validate([
            'gtin' => ['nullable', 'string', function ($attribute, $value, $fail) use ($feed) {
                if (!$feed->validGtin($value)) $fail('Enter a valid GTIN with its check digit.');
            }],
            'mpn' => 'nullable|string|max:70',
            'identifier_exists' => 'nullable|in:0,1',
        ]);
        if (isset($data['identifier_exists']) && $data['identifier_exists'] === '0'
            && (!empty($data['gtin']) || !empty($data['mpn']))) {
            throw ValidationException::withMessages(['gtin' => 'Remove identifiers before selecting no identifiers.']);
        }
        $product->forceFill([
            'gtin' => $data['gtin'] ?? null,
            'mpn' => $data['mpn'] ?? null,
            'identifier_exists' => $data['identifier_exists'] ?? null,
        ])->save();

        return back()->with('status', 'Merchant identifiers saved.');
    }

    public function export(MerchantFeed $feed)
    {
        $base = $this->storefrontUrl();
        abort_unless(parse_url($base, PHP_URL_SCHEME) === 'https' && parse_url($base, PHP_URL_HOST), 422, 'Set MERCHANT_STOREFRONT_URL to the public HTTPS storefront URL before exporting.');
        $rows = Product::orderBy('id')->get()->map(fn ($p) => $feed->inspect($p, $base))
            ->filter(fn ($audit) => !$audit['issues'] && !$audit['warnings'])->pluck('row')->values();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id', 'title', 'description', 'link', 'image_link', 'availability', 'price', 'condition', 'brand', 'gtin', 'mpn', 'identifier_exists'], "\t", '"', '');
            foreach ($rows as $row) {
                // TSV fields cannot contain literal tabs or line breaks.
                fputcsv($out, array_map(fn ($v) => preg_replace('/[\t\r\n]+/', ' ', (string) $v), $row), "\t", '"', '');
            }
            fclose($out);
        }, 'royaltech-merchant.tsv', ['Content-Type' => 'text/tab-separated-values; charset=UTF-8']);
    }
}
