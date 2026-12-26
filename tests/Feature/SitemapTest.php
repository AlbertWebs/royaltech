<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'sitemap_test',
            'database.connections.sitemap_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        foreach (['products', 'services', 'blogs'] as $table) {
            DB::statement("create table $table (id integer primary key, slung text, image_one text)");
        }
    }

    private function locations(string $path): array
    {
        $response = $this->get($path)->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $response->getContent());
        $xml = simplexml_load_string($response->getContent());
        $xml->registerXPathNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        return array_map('strval', $xml->xpath('/*/*/s:loc'));
    }

    public function test_index_and_hire_order(): void
    {
        $this->get('/sitemap,.xml')->assertStatus(301)->assertRedirect('/sitemap.xml');
        $this->assertSame(['https://royaltech.co.ke/sitemap-hire.xml', 'https://royaltech.co.ke/sitemap-products.xml',
            'https://royaltech.co.ke/sitemap-pages.xml'], $this->locations('/sitemap.xml'));
        $this->assertSame(['https://royaltech.co.ke/', 'https://royaltech.co.ke/laptops-for-hire',
            'https://royaltech.co.ke/macbook-for-hire', 'https://royaltech.co.ke/tablets-for-hire',
            'https://royaltech.co.ke/projectors-for-hire'], $this->locations('/sitemap-hire.xml'));
    }

    public function test_public_urls_update_and_invalid_or_duplicate_slugs_are_excluded(): void
    {
        foreach (['laptop', 'laptop', '', null, '../invalid', 'HP & Dell'] as $slug) {
            DB::table('products')->insert(['slung' => $slug]);
        }
        $this->assertSame(['https://royaltech.co.ke/e-commerce', 'https://royaltech.co.ke/e-commerce/product/laptop',
            'https://royaltech.co.ke/e-commerce/product/HP%20%26%20Dell'], $this->locations('/sitemap-products.xml'));
        DB::table('products')->delete();
        $this->assertCount(1, $this->locations('/sitemap-products.xml'));
        DB::table('services')->insert(['slung' => 'Data Recovery']);
        DB::table('blogs')->insert(['slung' => 'hire-guide']);
        $pages = $this->locations('/sitemap-pages.xml');
        $this->assertContains('https://royaltech.co.ke/center-of-excellence/data-recovery', $pages);
        $this->assertContains('https://royaltech.co.ke/blogs/hire-guide', $pages);
        $this->assertCount(9, $pages);
    }
}
