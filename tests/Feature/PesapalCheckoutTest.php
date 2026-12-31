<?php

namespace Tests\Feature;

use App\Mail\OfflineOrder;
use App\Mail\OrderConfirmation;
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
        $live = config('services.pesapal.environment') === 'live';
        $host = $live ? 'pay.pesapal.com' : 'cybqa.pesapal.com';
        $api = $live ? 'v3' : 'pesapalv3';
        Http::fake([
            "https://$host/$api/api/Auth/RequestToken" => Http::response(['status' => '200', 'token' => 'fake']),
            '*/Transactions/SubmitOrderRequest' => function (Request $request) use ($host) {
                $this->reference = $request['id'];

                return Http::response([
                    'status' => '200', 'order_tracking_id' => 'tracking', 'merchant_reference' => $this->reference,
                    'redirect_url' => "https://$host/payment/fixture",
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
        $this->get($this->callbackUrl('paymentsuccess'))->assertOk()->assertSee('Payment confirmed')
            ->assertDontSee("gtag('event', 'conversion'", false);
        $this->assertSame(0, \Cart::getTotalQuantity());
    }

    public function test_google_ads_purchase_uses_verified_live_payment_and_stable_reference(): void
    {
        config(['services.pesapal.environment' => 'live']);
        $this->fakeGateway();
        $label = 'AW-18665656419/Q0ugCP2QxNgdEOOgvcRF';
        $this->post(route('checkout-update'), self::DETAILS)->assertRedirect(route('payment'));
        $this->get(route('payment'))->assertOk()->assertDontSee($label);
        $this->code = 0;
        $this->get($this->callbackUrl('paymentsuccess'))->assertSee('Payment pending')->assertDontSee($label);
        $this->code = 1;
        foreach (['first visit', 'refresh'] as $visit) {
            $response = $this->get($this->callbackUrl('paymentsuccess'))->assertOk();
            $response->assertSeeInOrder(["gtag('config', 'AW-18665656419')", "gtag('event', 'conversion'",
                $label, "'value': 61400", "'currency': 'KES'", "'transaction_id': '$this->reference'", '</head>'], false);
            $this->assertSame(1, substr_count($response->getContent(), $label));
        }
        $this->actingAs(User::create(['name' => 'Another shopper', 'email' => 'other@example.org']));
        $this->get($this->callbackUrl('paymentsuccess'))->assertOk()->assertDontSee($label);
        $this->code = 3;
        $this->actingAs(User::findOrFail(1));
        $this->get($this->callbackUrl('paymentsuccess'))->assertSee('Payment reversed')->assertDontSee($label);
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

    public function test_offline_order_sends_the_verified_cart_once_and_offers_a_private_whatsapp_draft(): void
    {
        config(['services.pesapal.ipn' => null, 'mail.default' => 'smtp', 'mail.orders_to' => 'orders@example.org']);
        $this->post(route('checkout-update'), self::DETAILS);
        $reference = session('pesapal_checkout.reference');
        $this->get(route('payment'))->assertOk()->assertSee('Place order')
            ->assertSee('https://wa.me/254724404935?text=')
            ->assertSee(rawurlencode('2 × Laptop'))->assertSee(rawurlencode('KES 61,400.00'))
            ->assertDontSee(rawurlencode(self::DETAILS['email']))->assertDontSee(self::DETAILS['address']);
        Mail::assertNothingSent();

        $receipt = route('offline.receipt', $reference);
        $this->post(route('offline.store'), ['reference' => $reference, 'total' => 1])->assertRedirect($receipt);
        $this->get($receipt)->assertOk()->assertSee('Payment pending')->assertSee('KES 61,400.00');
        $this->post(route('offline.store'), compact('reference'))->assertRedirect($receipt);
        $this->post(route('offline.retry', $reference))->assertRedirect($receipt);
        Mail::assertSent(OrderConfirmation::class, 1);
        Mail::assertSent(OrderConfirmation::class, function (OrderConfirmation $mail) {
            $mail->assertSeeInHtml('Laptop')->assertSeeInHtml('KES 61,400.00')
                ->assertSeeInHtml('Payment pending')->assertSeeInHtml('https://wa.me/254724404935')
                ->assertSeeInText('KES 61,400.00')->assertDontSeeInHtml('albertmuhatia@gmail.com');

            return $mail->hasTo(self::DETAILS['email']) && count($mail->to) === 1
                && $mail->hasBcc('albertmuhatia@gmail.com') && empty($mail->cc);
        });
        Mail::assertSent(OfflineOrder::class, 1);
        Mail::assertSent(OfflineOrder::class, function (OfflineOrder $mail) {
            $mail->assertSeeInHtml('Laptop')->assertSeeInHtml('KES 61,400.00')->assertSeeInHtml(self::DETAILS['email']);
            return $mail->hasTo('info@royaltech.co.ke') && count($mail->to) === 1
                && $mail->hasBcc('albertmuhatia@gmail.com') && empty($mail->cc);
        });
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('orders', ['total' => 61400, 'status' => 'pending']);
        $this->assertDatabaseCount('payments', 0);
        $this->assertSame(0, \Cart::getTotalQuantity());
    }

    public function test_hire_inbox_cannot_redirect_admin_orders(): void
    {
        config(['services.pesapal.ipn' => null, 'mail.default' => 'smtp', 'mail.orders_to' => null]);
        DB::statement('create table _site_settings (email_one text)');
        DB::table('_site_settings')->insert(['email_one' => 'hire@example.org']);
        $this->post(route('checkout-update'), self::DETAILS);
        $this->post(route('offline.store'), ['reference' => session('pesapal_checkout.reference')]);

        Mail::assertSent(OfflineOrder::class, fn (OfflineOrder $mail) => $mail->hasTo('info@royaltech.co.ke') && count($mail->to) === 1);
    }

    public function test_cached_settings_cannot_make_the_copy_recipient_the_admin(): void
    {
        config(['services.pesapal.ipn' => null, 'mail.default' => 'smtp', 'mail.orders_to' => 'AlbertMuhatia@gmail.com']);
        $this->post(route('checkout-update'), self::DETAILS);
        $this->post(route('offline.store'), ['reference' => session('pesapal_checkout.reference')]);

        Mail::assertSent(OfflineOrder::class, fn (OfflineOrder $mail) => $mail->hasTo('info@royaltech.co.ke')
            && count($mail->to) === 1 && $mail->hasBcc('albertmuhatia@gmail.com') && empty($mail->cc));
    }

    public function test_email_retry_does_not_place_a_second_order(): void
    {
        config(['services.pesapal.ipn' => null, 'mail.default' => 'log', 'mail.orders_to' => '']);
        $this->post(route('checkout-update'), self::DETAILS);
        $reference = session('pesapal_checkout.reference');
        $this->post(route('offline.store'), compact('reference'));
        $this->get(route('offline.receipt', $reference))->assertSee('Retry email');
        Mail::assertNothingSent();
        config(['mail.default' => 'smtp']);
        $this->post(route('offline.retry', $reference))->assertRedirect(route('offline.receipt', $reference));
        $this->get(route('offline.receipt', $reference))->assertDontSee('Retry email');
        Mail::assertSent(OfflineOrder::class, 1);
        Mail::assertSent(OfflineOrder::class, fn (OfflineOrder $mail) => $mail->hasTo('info@royaltech.co.ke')
            && $mail->hasBcc('albertmuhatia@gmail.com') && empty($mail->cc));
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_confirmation_retry_only_sends_the_missing_customer_email(): void
    {
        config(['services.pesapal.ipn' => null, 'mail.default' => 'smtp']);
        $this->post(route('checkout-update'), self::DETAILS);
        $reference = session('pesapal_checkout.reference');
        $this->post(route('offline.store'), compact('reference'));
        Mail::fake();
        $this->withSession(['offline_order.confirmation_sent' => false]);
        $this->get(route('offline.receipt', $reference))->assertSee('Retry email');
        $this->post(route('offline.retry', $reference));
        $this->get(route('offline.receipt', $reference))->assertSee('We sent a confirmation')->assertDontSee('Retry email');
        Mail::assertNotSent(OfflineOrder::class);
        Mail::assertSent(OrderConfirmation::class, 1);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_changed_carts_and_active_payments_cannot_be_placed_offline(): void
    {
        config(['services.pesapal.ipn' => null]);
        $this->post(route('checkout-update'), self::DETAILS);
        $reference = session('pesapal_checkout.reference');
        \Cart::update(11, ['quantity' => 1]);
        $this->post(route('offline.store'), compact('reference'))->assertRedirect(route('checkout'));
        $this->assertDatabaseCount('orders', 0);
        $this->fakeGateway();
        config(['services.pesapal.ipn' => 'fixture']);
        $this->post(route('checkout-update'), self::DETAILS);
        $this->post(route('offline.store'), ['reference' => session('pesapal_checkout.reference')])->assertRedirect(route('checkout'));
        $this->assertDatabaseCount('orders', 1);
        Mail::assertNotSent(OfflineOrder::class);
    }
}
