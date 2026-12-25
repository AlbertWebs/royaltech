<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InformationPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'info_test',
            'database.connections.info_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        DB::statement('create table services (id integer primary key, slung text, title text)');
        DB::statement('create table _site_settings (id integer primary key)');
        DB::statement('create table privacy (title text, content text)');
        DB::statement('create table terms (title text, content text)');
    }

    public function test_contact_options_and_legal_navigation(): void
    {
        $this->get('/contact-us')->assertOk()->assertSee('Send us a message')
            ->assertSee('https://wa.me/254724404935')->assertSee(route('message'))->assertSee('Get directions');
        $this->get('/copyright')->assertOk()->assertSee('footer back-links')->assertSee('Written permission');
        foreach (['privacy' => 'privacy-policy', 'terms' => 'terms-and-conditions'] as $table => $path) {
            $this->get('/'.$path)->assertOk()->assertSee('currently unavailable');
            DB::table($table)->insert([
                ['title' => 'Introduction', 'content' => '&lt;p&gt;First paragraph&lt;/p&gt;'],
                ['title' => 'Contact information', 'content' => 'Second paragraph'],
            ]);
            $this->get('/'.$path)->assertOk()->assertSee('href="#section-2"', false)
                ->assertSee('<p>First paragraph</p>', false)->assertSee('Second paragraph')
                ->assertSee(route('copyright'))->assertSee('Print or save PDF');
        }
    }

    public function test_enquiry_validation_and_mail_status(): void
    {
        Mail::fake();
        $target = route('contact-us').'#enquiry';
        $data = ['name' => 'Shopper', 'email' => 'shopper@example.org', 'subject' => 'Equipment hire', 'message' => 'I need five laptops.'];
        $this->post('/send-message', ['message' => 'https://example.org'])->assertRedirect($target)
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
        config(['mail.default' => 'log']);
        $this->post('/send-message', $data)->assertSessionHasErrors('delivery')->assertSessionHasInput('message', $data['message']);
        config(['mail.default' => 'smtp']);
        $this->post('/send-message', $data)->assertRedirect($target)->assertSessionHas('enquiry_sent');
        $this->get('/contact-us')->assertSee('Your message was sent');
    }
}
