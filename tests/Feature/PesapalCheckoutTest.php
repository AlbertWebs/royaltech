<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PesapalCheckoutTest extends TestCase
{
    private const DETAILS = [
        'name' => 'Test Shopper', 'mobile' => '0700000000', 'email' => 'buyer@example.org',
        'address' => 'Nairobi', 'country' => 'Kenya', 'terms' => '1',
    ];

    private int $amount = 61400;
    private int $code = 1;
    private string $reference = '';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
        Http::preventStrayRequests();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'payment_test',
            'database.connections.payment_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'services.pesapal' => ['environment' => 'sandbox', 'key' => 'example', 'secret' => 'example', 'ipn' => 'fixture'],
        ]);
        DB::statement('create table users (id integer primary key, name text, email text, mobile text, country text, address text, created_at text, updated_at text)');
        DB::statement('create table orders (id integer primary key, user_id integer, total integer, status text, created_at text, updated_at text)');
        DB::statement('create table orders_product (orders_id integer, product_id integer, qty integer, tax integer, total integer)');
        DB::statement('create table notifications (id integer primary key, type text, content text, created_at text, updated_at text)');
        DB::statement('create table payments (id integer primary key, order_id integer, businessid integer, transactionid text unique, trackingid text, amount integer, currency text, status text, user_id integer, created_at text, updated_at text)');
        $this->actingAs(User::create(self::DETAILS));
        \Cart::add(['id' => 11, 'name' => 'Laptop', 'price' => 30000, 'quantity' => 2, 'attributes' => []]);
    }

    private function fakeGateway(): void
    {
        Http::fake([
            'https://cybqa.pesapal.com/pesapalv3/api/Auth/RequestToken' => Http::response(['status' => '200', 'token' => 'fake']),
            '*/Transactions/SubmitOrderRequest' => function (Request $request) {
                $this->reference = $request['id'];

                return Http::response([
                    'status' => '200', 'order_tracking_id' => 'tracking', 'merchant_reference' => $this->reference,
                    'redirect_url' => 'https://cybqa.pesapal.com/payment/fixture',
                ]);
            },
            '*/Transactions/GetTransactionStatus*' => fn () => Http::response([
                'status' => '200', 'order_tracking_id' => 'tracking', 'merchant_reference' => $this->reference,
                'currency' => 'KES', 'amount' => $this->amount, 'status_code' => $this->code,
            ]),
        ]);
    }

    private function callbackUrl(string $route): string
    {
        return route($route, ['OrderTrackingId' => 'tracking', 'OrderMerchantReference' => $this->reference]);
    }

    public function test_checkout_locks_without_a_database_cache_locks_table(): void
    {
        config(['cache.default' => 'database']);
        $this->fakeGateway();
        $this->withoutExceptionHandling();

        $this->post(route('checkout-update'), self::DETAILS)->assertRedirect(route('payment'));
        $this->assertDatabaseCount('payments', 1);
        $this->assertSame(60, app('router')->getRoutes()->getByName('checkout-update')->locksFor());
    }

    public function test_checkout_uses_full_total_and_reuses_the_same_payment(): void
    {
        $this->fakeGateway();
        $this->get(route('payment'))->assertRedirect(route('checkout'));
        for ($i = 0; $i < 2; $i++) {
            $this->post(route('checkout-update'), self::DETAILS)->assertRedirect(route('payment'));
            $this->get(route('payment'))->assertOk()->assertSee('KES 61,400.00')->assertSee('https://cybqa.pesapal.com/payment/fixture');
        }
        Http::assertSentCount(2);
        Http::assertSent(fn (Request $r) => $r->hasHeader('Authorization', 'Bearer fake')
            && $r['amount'] == 61400 && $r['currency'] === 'KES' && $r['callback_url'] === route('paymentsuccess'));
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseHas('payments', ['amount' => 61400, 'order_id' => 1, 'status' => 'PENDING']);
        $this->assertDatabaseHas('orders_product', ['qty' => 2, 'total' => 60000]);

        $this->get($this->callbackUrl('pesapal.ipn'))->assertOk()->assertJson(['status' => 200]);
        $this->assertSame('Confirmed', Payment::first()->status);
        $this->assertSame(2, \Cart::getTotalQuantity());
        $this->get($this->callbackUrl('paymentsuccess'))->assertOk()->assertSee('Payment confirmed');
        $this->assertSame(0, \Cart::getTotalQuantity());
    }

    public function test_mismatched_or_unconfirmed_returns_do_not_clear_cart(): void
    {
        $this->fakeGateway();
        $this->post(route('checkout-update'), self::DETAILS);
        $this->get(route('paymentsuccess', ['OrderTrackingId' => 'other', 'OrderMerchantReference' => $this->reference]))->assertNotFound();
        $this->amount = 1000;
        $this->get($this->callbackUrl('pesapal.ipn'))->assertStatus(503)->assertJson(['status' => 500]);
        $this->get($this->callbackUrl('paymentsuccess'))->assertStatus(503);
        $this->assertSame('PENDING', Payment::first()->status);
        $this->amount = 61400;
        $this->code = 2;
        $this->get($this->callbackUrl('paymentsuccess'))->assertSee('Payment failed');
        $this->assertSame(2, \Cart::getTotalQuantity());
    }

    public function test_verified_notifications_preserve_a_changed_cart_and_handle_reversals(): void
    {
        $this->fakeGateway();
        $this->post(route('checkout-update'), self::DETAILS);
        \Cart::add(['id' => 22, 'name' => 'Mouse', 'price' => 900, 'quantity' => 1, 'attributes' => []]);
        $this->get($this->callbackUrl('paymentsuccess'))->assertSee('Payment confirmed');
        $this->assertSame(3, \Cart::getTotalQuantity());
        $this->code = 0;
        $this->get($this->callbackUrl('pesapal.ipn'))->assertOk();
        $this->assertSame('Confirmed', Payment::first()->status);
        $this->code = 3;
        $this->get($this->callbackUrl('pesapal.ipn'))->assertOk();
        $this->assertSame('REVERSED', Payment::first()->status);
    }

    public function test_no_configuration_or_gateway_failure_leaves_cart_intact_without_orders(): void
    {
        Http::fake(['*' => Http::response(['status' => '500'], 200)]);
        config(['services.pesapal.ipn' => null]);
        $this->post(route('checkout-update'), self::DETAILS)->assertRedirect(route('payment'));
        Http::assertNothingSent();
        config(['services.pesapal.ipn' => 'fixture']);
        $this->post(route('checkout-update'), self::DETAILS)->assertRedirect(route('payment'));
        $this->get(route('payment'))->assertOk()->assertSee('temporarily unavailable');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('payments', 0);
        $this->assertSame(2, \Cart::getTotalQuantity());
    }
}
