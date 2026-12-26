<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class SitemapController extends Controller
{
    // Keep the public canonical origin independent of the request host and admin URL.
    private const ORIGIN = 'https://royaltech.co.ke';

    public function index(): Response
    {
        return $this->xml([
            '/sitemap-hire.xml' => null,
            '/sitemap-products.xml' => null,
            '/sitemap-pages.xml' => null,
        ], true);
    }

    public function hire(): Response
    {
        $entries = ['/' => null];
        foreach (require resource_path('data/hire.php') as $path => $equipment) {
            $entries['/'.$path] = '/'.$equipment['image'];
        }

        return $this->xml($entries);
    }

    public function products(): Response
    {
        $entries = ['/e-commerce' => null];
        foreach (DB::table('products')->orderBy('id')->get(['slung', 'image_one']) as $product) {
            $slug = $this->segment($product->slung);
            if ($slug === null) {
                continue;
            }
            $image = $this->segment($product->image_one);
            $entries['/e-commerce/product/'.$slug] ??= $image && is_file(public_path('uploads/products/'.$product->image_one))
                ? '/uploads/products/'.$image : null;
        }

        return $this->xml($entries);
    }

    public function pages(): Response
    {
        $entries = [];
        foreach (['company', 'projects', 'contact-us', 'return-policy', 'privacy-policy', 'terms-and-conditions', 'copyright'] as $name) {
            $entries[route($name, [], false)] = null;
        }
        foreach (['services' => '/center-of-excellence/', 'blogs' => '/blogs/'] as $table => $prefix) {
            foreach (DB::table($table)->orderBy('id')->pluck('slung') as $value) {
                $slug = $this->segment($table === 'services' ? service_slug((string) $value) : $value);
                if ($slug !== null) {
                    $entries[$prefix.$slug] = null;
                }
            }
        }

        return $this->xml($entries);
    }

    private function segment(?string $value): ?string
    {
        if (blank($value) || in_array($value, ['.', '..'], true) || preg_match('~[/\\\\\x00-\x1F]~', $value)) {
            return null;
        }

        return rawurlencode($value);
    }

    private function xml(array $entries, bool $index = false): Response
    {
        $origin = self::ORIGIN;

        // Keep the XML declaration out of Blade when PHP short tags are enabled.
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .view('sitemap', compact('entries', 'index', 'origin'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
