<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'dashboard_test',
            'database.connections.dashboard_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        DB::statement('create table users (id integer primary key, name text, email text, email_verified_at text, password text, mobile text, company text, country text, address text, created_at text, updated_at text)');
        DB::statement('create table orders (id integer primary key, user_id integer, total integer, status text, created_at text, updated_at text)');
        DB::statement('create table orders_product (orders_id integer, product_id integer, qty integer, total integer)');
        DB::statement('create table products (id integer primary key, name text, image_one text, slung text)');
        DB::statement('create table payments (id integer primary key, order_id integer, user_id integer, transactionid text, trackingid text, amount integer, currency text, status text, created_at text)');
        $this->buyer = User::create(['name' => 'Albert Example', 'email' => 'buyer@example.org', 'mobile' => '0700000000',
            'address' => 'Nairobi', 'country' => 'Kenya', 'password' => Hash::make('test-password')]);
    }

    public function test_guest_redirect_and_empty_account(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->actingAs($this->buyer)->get('/dashboard')->assertOk()->assertSee('Albert!')->assertSee('No orders yet');
        $this->get('/dashboard/transaction-history')->assertOk()->assertSee('No transactions yet');
        $this->get('/dashboard/profile')->assertOk()->assertSee('buyer@example.org');
    }

    public function test_overview_and_history_only_show_the_customers_own_records(): void
    {
        $this->actingAs($this->buyer);
        DB::statement("insert into orders values (72,1,61400,'pending','2026-12-25',null),(73,2,99000,'pending','2026-12-25',null)");
        DB::statement("insert into products values (15,'HP EliteBook 840 G7','1040-G8.webp','elitebook'),(16,'Private order',null,'other')");
        DB::statement('insert into orders_product values (72,15,2,60000),(73,16,1,99000)');
        DB::statement("insert into payments values (1,72,1,'my-reference','track',61400,'KES','Confirmed','2026-12-25'),(2,73,2,'private-reference','other',99000,'KES','Confirmed','2026-12-25')");
        foreach (['/dashboard', '/dashboard/order-history', '/dashboard/order-history/72'] as $url) {
            $this->get($url)->assertOk()->assertSee('HP EliteBook')->assertSee('KES 61,400.00')->assertDontSee('Private order');
        }
        $this->get('/dashboard/order-history/72')->assertSee('KES 60,000.00')->assertSee('Quantity 2')
            ->assertSee('KES 1,400.00')->assertSee('Confirmed')->assertSee(route('add-to-cart', 15));
        $this->get('/dashboard/order-history/73')->assertNotFound();
        $this->get('/dashboard/transaction-history')->assertOk()->assertSee('my-reference')->assertDontSee('private-reference');
    }

    public function test_profile_changes_are_validated_and_never_redirect_to_checkout(): void
    {
        $this->actingAs($this->buyer);
        $data = ['name' => 'New Name', 'email' => $this->buyer->email, 'country' => 'Kenya', 'address' => 'Westlands'];
        $this->post('/dashboard/update-info', $data)->assertRedirect(route('dashboard'))->assertSessionHas('profile_saved');
        $this->assertDatabaseHas('users', $data);
        $data['email'] = 'new@example.org';
        $this->post('/dashboard/update-info', $data)->assertSessionHasErrors('current_password');
        $this->assertDatabaseMissing('users', ['email' => $data['email']]);
        $this->post('/dashboard/update-info', $data + ['current_password' => 'test-password'])->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', $data);
    }
}
