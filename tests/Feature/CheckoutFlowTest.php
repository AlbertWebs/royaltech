<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CheckoutFlowTest extends TestCase
{
    private const DETAILS = [
        'name' => 'Test Customer', 'email' => 'customer@example.org',
        'mobile' => '0700000000', 'country' => 'Kenya', 'company' => 'Example',
        'address' => 'Nairobi',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'services.pesapal.ipn' => null,
            'database.default' => 'checkout_test',
            'database.connections.checkout_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        foreach (['mobile', 'country', 'company', 'address', 'notes', 'is_admin'] as $field) {
            DB::statement("alter table users add column $field text");
        }
        DB::statement('create table _site_settings (id integer primary key)');
    }

    private function fillCart(): void
    {
        \Cart::add(['id' => 5, 'name' => 'HP EliteBook', 'price' => 30000, 'quantity' => 2, 'attributes' => []]);
    }

    public function test_sign_in_preserves_the_cart_and_delivery_submission_redirects_once(): void
    {
        User::create(self::DETAILS + ['password' => Hash::make('fixture-password')]);
        $this->get('/login')->assertOk()->assertSee('Create an account')->assertDontSee('Order Summary');
        $this->fillCart();
        $this->get(route('checkout'))->assertRedirect(route('login'));
        $this->get('/login')->assertOk()->assertSee('KES 61,400.00')->assertSee('HP EliteBook');
        $this->post('/login', ['email' => self::DETAILS['email'], 'password' => 'wrong'])
            ->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->post('/login', ['email' => self::DETAILS['email'], 'password' => 'fixture-password'])
            ->assertRedirect(route('checkout'));
        $this->get(route('checkout'))->assertOk()->assertSee('KES 61,400.00')->assertSee('Continue to payment');
        $this->post(route('checkout-update'), self::DETAILS)->assertSessionHasErrors('terms');
        $this->post(route('checkout-update'), self::DETAILS + ['terms' => '1', 'notes' => 'Call first'])
            ->assertRedirect(route('payment'));
        $this->assertDatabaseHas('users', ['notes' => 'Call first']);
    }

    public function test_sign_in_without_a_cart_opens_the_account_dashboard(): void
    {
        User::create(self::DETAILS + ['password' => Hash::make('fixture-password')]);
        $this->post('/login', ['email' => self::DETAILS['email'], 'password' => 'fixture-password'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_registration_returns_shoppers_to_their_order(): void
    {
        $this->fillCart();
        $this->get('/register')->assertOk()->assertSee('KES 61,400.00');
        $this->post('/register', self::DETAILS + [
            'password' => 'fixture-password', 'password_confirmation' => 'fixture-password', 'agree' => '1',
        ])->assertRedirect(route('checkout'));
        $this->assertAuthenticated();
    }

    public function test_reset_link_uses_the_password_broker_and_returns_to_login(): void
    {
        Notification::fake();
        $user = User::create(self::DETAILS + ['password' => Hash::make('fixture-password')]);
        $this->get(route('password.request'))->assertOk();
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');
        $notification = Notification::sent($user, ResetPassword::class)->first();
        $this->assertNotNull($notification);
        $this->get(route('password.reset', ['token' => $notification->token, 'email' => $user->email]))
            ->assertOk()->assertSee($user->email);
        $this->post(route('password.update'), [
            'token' => $notification->token, 'email' => $user->email,
            'password' => 'replacement-password', 'password_confirmation' => 'replacement-password',
        ])->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('replacement-password', $user->fresh()->password));
    }
}
