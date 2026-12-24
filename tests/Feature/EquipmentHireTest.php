<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EquipmentHireTest extends TestCase
{
    public function test_hire_pages_share_the_layout_and_identify_the_requested_equipment(): void
    {
        $this->withoutVite();
        Mail::fake();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'hire' => null, // Simulate a configuration cache built before the hire pages were added.
            'database.default' => 'hire_test',
            'database.connections.hire_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        DB::statement('create table services(id integer primary key, slung text, title text)');
        DB::statement('create table _site_settings(id integer primary key)');
        foreach (glob(database_path('migrations/*_laptop_hire_requests_table.php')) as $migration) {
            (require $migration)->up();
        }

        foreach (['laptops-for-hire' => 'Laptop', 'macbook-for-hire' => 'MacBook',
            'tablets-for-hire' => 'Tablet', 'projectors-for-hire' => 'Projector'] as $path => $name) {
            $this->get('/'.$path)->assertOk()
                ->assertViewIs('front.equipment-hire')
                ->assertSee('class="rent-hero"', false)
                ->assertSee($name.'s for hire')
                ->assertSee($name === 'MacBook' ? 'Tablets' : 'MacBooks')
                ->assertSee('name="equipment" value="'.$path.'"', false);

            $this->postJson(route('hire'), [
                'equipment' => $path, 'name' => 'Test User', 'email' => 'test@example.org',
                'phone' => '0700000000', 'number' => 2, 'date' => now()->addDay()->toDateString(),
                'message' => 'Weekend workshop', 'verify_contact' => 10, 'verify_contact_input' => 10,
            ])->assertOk()->assertJson(['success' => true]);

            $this->assertDatabaseHas('laptop_hire_requests', [
                'desired_specs' => $name." hire\nWeekend workshop",
            ]);
        }
    }
}
