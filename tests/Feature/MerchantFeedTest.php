<?php

namespace Tests\Feature;

use App\Http\Controllers\MerchantController;
use App\Services\MerchantFeed;
use Illuminate\Support\Facades\DB;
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

    public function test_dashboard_and_export_use_the_same_storefront_even_with_missing_config(): void
    {
        config([
            'app.url' => 'http://localhost',
            'database.default' => 'merchant_test',
            'database.connections.merchant_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        DB::statement('create table products (id integer primary key, name text, content text, slung text,
            image_one text, pro_condition text, stock text, price integer, gtin text)');
        DB::table('products')->insert([
            'id' => 138, 'name' => 'Laptop', 'content' => 'Business laptop', 'slung' => 'laptop',
            'image_one' => 'probook-1.jpg', 'pro_condition' => 'Ex-UK', 'stock' => 'In Stock',
            'price' => 30000, 'gtin' => '4006381333931',
        ]);

        $controller = new MerchantController;
        $feed = new MerchantFeed;
        foreach ([null, '  ', 'https://shop.example.org/'] as $url) {
            config(['merchant.storefront_url' => $url]);
            $base = $url === 'https://shop.example.org/' ? 'https://shop.example.org' : 'https://royaltech.co.ke';
            $view = $controller->index(request(), $feed);
            $row = $view['products']->first()['audit']['row'];
            $this->assertSame($base.'/e-commerce/product/laptop', $row['link']);
            $this->assertSame($base.'/uploads/products/probook-1.jpg', $row['image_link']);

            $response = $controller->export($feed);
            $this->assertSame(200, $response->getStatusCode());
            ob_start();
            $response->sendContent();
            $content = ob_get_clean();
            $this->assertStringContainsString($row['link'], $content);
            $this->assertStringContainsString($row['image_link'], $content);
        }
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
