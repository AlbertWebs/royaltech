<?php

namespace Tests\Feature;

use App\Services\MerchantFeed;
use Tests\TestCase;

class MerchantFeedTest extends TestCase
{
    public function test_missing_fields_and_invalid_identifiers_are_reported(): void
    {
        $feed = new MerchantFeed;
        $audit = $feed->inspect((object) ['id' => 1, 'image_one' => '0', 'gtin' => '123'], 'https://royaltech.co.ke');
        $this->assertContains('Main image missing or invalid', $audit['issues']);
        $this->assertContains('GTIN format or checksum invalid', $audit['issues']);
        $this->assertContains('Valid price missing', $audit['issues']);
        $this->assertTrue($feed->validGtin('4006381333931'));
        $this->assertFalse($feed->validGtin('4006381333932'));
    }

    public function test_export_uses_storefront_url_when_app_url_is_http(): void
    {
        config([
            'app.url' => 'http://localhost',
            'database.default' => 'merchant_test',
            'database.connections.merchant_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        \Illuminate\Support\Facades\DB::statement('create table products (id integer primary key)');
        $response = (new \App\Http\Controllers\MerchantController)->export(new MerchantFeed);
        $this->assertSame(200, $response->getStatusCode());
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();
        $this->assertStringContainsString('image_link', $content);
        $this->assertSame('https://royaltech.co.ke', config('merchant.storefront_url'));
    }

    public function test_complete_product_maps_to_merchant_attributes(): void
    {
        $file = collect(glob(public_path('uploads/products/*')))->first(fn ($path) => is_file($path) && @getimagesize($path) && min(getimagesize($path)[0], getimagesize($path)[1]) >= 500);
        if (!$file) $this->markTestSkipped('No suitable local product image fixture.');
        $product = (object) ['id' => 5, 'name' => 'Laptop', 'content' => '<p>Business laptop</p>',
            'brand' => 'HP', 'slung' => 'laptop', 'image_one' => basename($file), 'pro_condition' => 'Ex-UK',
            'stock' => 'In Stock', 'price' => 30000, 'gtin' => '4006381333931'];
        $audit = (new MerchantFeed)->inspect($product, 'https://royaltech.co.ke');
        $this->assertSame([], $audit['issues']);
        $this->assertSame([], $audit['warnings']);
        $this->assertSame('used', $audit['row']['condition']);
        $this->assertSame('30000.00 KES', $audit['row']['price']);
        $this->assertSame('Business laptop', $audit['row']['description']);
    }
}
