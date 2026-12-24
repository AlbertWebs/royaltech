<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductStockTest extends TestCase
{
    public function test_only_admins_can_change_product_stock(): void
    {
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        config(['database.default' => 'stock_test', 'database.connections.stock_test' => [
            'driver' => 'sqlite', 'database' => ':memory:',
        ]]);
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('stock');
            $table->integer('price');
        });
        DB::table('products')->insert([
            ['id' => 69, 'stock' => 'Out Of Stock', 'price' => 100],
            ['id' => 70, 'stock' => 'Out Of Stock', 'price' => 200],
        ]);

        $url = route('admin.products.stock', 69);
        $user = new User();
        $user->is_admin = 0;
        $this->actingAs($user)->postJson($url, ['stock' => '1'])->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => 69, 'stock' => 'Out Of Stock']);

        $user->is_admin = 1;
        $this->postJson($url, ['stock' => '1', 'price' => 0])->assertOk()->assertJson(['inStock' => true]);
        $this->assertDatabaseHas('products', ['id' => 69, 'stock' => 'In Stock', 'price' => 100]);
        $this->assertDatabaseHas('products', ['id' => 70, 'stock' => 'Out Of Stock']);
        $this->postJson($url, ['stock' => 'invalid'])->assertUnprocessable();
        $this->postJson($url, ['stock' => '0'])->assertOk()->assertJson(['inStock' => false]);
        $this->assertDatabaseHas('products', ['id' => 69, 'stock' => 'Out Of Stock']);
    }
}
