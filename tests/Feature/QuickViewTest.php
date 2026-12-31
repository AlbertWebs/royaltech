<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QuickViewTest extends TestCase
{
    private const FRAME = ['Sec-Fetch-Dest' => 'iframe', 'Sec-Fetch-Site' => 'same-origin'];

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'quick_test',
            'database.connections.quick_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        DB::statement('create table products (id integer primary key, slung text, name text, image_one text,
            image_two text, image_three text, image_four text, stock text, price integer, price_raw integer,
            brand text, pro_condition text, sku text)');
        DB::table('products')->insert([
            'id' => 7, 'slung' => 'elitebook', 'name' => 'HP EliteBook 840 G7 Core i5 10th Gen 8GB RAM 256GB SSD 14" FHD | Royaltech Computers Limited',
            'image_one' => 'HP-EliteBook-840-G9-NoteBook-1.webp', 'image_two' => 'hp-840g9-2-min.webp',
            'stock' => 'In Stock', 'price' => 30000, 'price_raw' => 35000, 'brand' => 'HP',
            'pro_condition' => 'Ex-UK', 'sku' => 'HP-840',
        ]);
    }

    public function test_direct_and_external_visits_redirect_to_the_product(): void
    {
        foreach ([[], ['Sec-Fetch-Dest' => 'document'], ['Sec-Fetch-Dest' => 'iframe', 'Sec-Fetch-Site' => 'cross-site']] as $headers) {
            $this->get('/e-commerce/quick-view/elitebook', $headers)->assertRedirect(route('product', 'elitebook'));
        }
        $this->get('/e-commerce/quick-view/missing')->assertNotFound();
    }

    public function test_same_origin_preview_shows_product_and_respects_stock(): void
    {
        $url = route('quick-view', 'elitebook');
        $this->get($url, self::FRAME)->assertOk()->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertSee('noindex, follow')->assertSee(route('product', 'elitebook'))->assertSee('KES 30,000.00')
            ->assertSee('Show photo 2')->assertDontSee('Show photo 3')->assertSee(route('add-to-cart', 7));
        DB::table('products')->update(['stock' => null, 'image_two' => null, 'price_raw' => 0]);
        $this->get($url, self::FRAME)->assertOk()->assertSee('Currently unavailable')
            ->assertDontSee('Add to cart')->assertDontSee('Show photo 2');
    }
}
