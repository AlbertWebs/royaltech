<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ShoppingCartTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'cart_test',
            'database.connections.cart_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        foreach (['services', 'categories', 'brands', '_site_settings'] as $table) {
            DB::statement("create table $table (id integer primary key)");
        }
        DB::statement('create table products (id integer primary key, slung text, name text, price integer, image_one text)');
        DB::table('products')->insert([
            ['id' => 1, 'slung' => 'elitebook', 'name' => 'HP EliteBook', 'price' => 30000, 'image_one' => '1040-G8.webp'],
            ['id' => 2, 'slung' => 'mouse', 'name' => 'Mouse', 'price' => 900, 'image_one' => 'mouse.jpg'],
        ]);
    }

    public function test_cart_updates_and_checkout_use_all_units_for_shipping(): void
    {
        $this->getJson(route('add-to-cart', 1))->assertOk();
        $this->get(route('cart.list'))->assertOk()->assertSee('gtm.js?id=GTM-KD8ZMH8G')->assertSee('1 item')->assertSee('KES 30,700.00');
        $this->getJson(route('add-to-cart', 2))->assertOk();

        $this->postJson(route('updateCartQuantity', 1), ['quantity' => 1, 'step' => 1])
            ->assertOk()->assertJson(['quantity' => 2, 'count' => 3, 'lineTotal' => 60000,
                'subtotal' => 60900, 'shipping' => 2100, 'total' => 63000]);
        $this->get(route('cart.list'))->assertSee('3 items')->assertSee('KES 63,000.00');
        $this->actingAs(new User())->get(route('checkout'))->assertOk()
            ->assertSeeInOrder(['Your personal details', 'Your address', 'Shopping cart', 'Unit price',
                'HP EliteBook', 'KES 30,000.00', 'KES 60,000.00',
                'KES 2,100.00', 'KES 63,000.00', 'Order comments', 'Continue to payment'])
            ->assertSeeInOrder(['Mouse', 'KES 900.00', 'KES 900.00'])
            ->assertSee('uploads/products/1040-G8.webp')
            ->assertSee(route('cart.list').'#cart-item-1')
            ->assertSessionHas('amount', 63000);
    }

    public function test_quantity_validation_and_last_item_removal(): void
    {
        $this->getJson(route('add-to-cart', 1))->assertOk();
        foreach ([0, -1, 1.25, 1001] as $invalid) {
            $this->postJson(route('updateCartQuantity', 1), ['quantity' => $invalid])->assertUnprocessable();
        }
        $this->postJson(route('updateCartQuantity', 2), ['quantity' => 2])->assertNotFound();
        $this->post(route('removeCart', 1))->assertRedirect(route('cart.list'));
        $this->get(route('cart.list'))->assertOk()->assertSee('Your cart is empty')->assertDontSee('Proceed to Checkout');
    }
}
