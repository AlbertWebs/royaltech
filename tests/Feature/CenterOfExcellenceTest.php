<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CenterOfExcellenceTest extends TestCase
{
    public function test_services_keep_editor_content_and_provide_relevant_next_steps(): void
    {
        $this->withoutVite();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'service_test',
            'database.connections.service_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        DB::statement('create table services(id integer primary key, slung text, title text, image text, content text, content_one text)');
        DB::statement('create table _site_settings(id integer primary key)');
        $pages = require resource_path('data/excellence.php');
        $pages['new-service'] = ['New service'];
        foreach ($pages as $slug => [$title]) {
            DB::table('services')->insert([
                'slung' => $slug, 'title' => $title, 'image' => 'hire.jpg',
                'content' => 'Service overview', 'content_one' => 'Additional details',
            ]);
        }

        foreach ($pages as $slug => [$title]) {
            $response = $this->get('/center-of-excellence/'.$slug)->assertOk()
                ->assertSee('<h1 id="coe-title">'.e($title).'</h1>', false)
                ->assertSee('Service overview')->assertSee('Additional details')
                ->assertSee('https://wa.me/254724404935')
                ->assertSee('Explore other services');
            if ($slug === 'laptops-for-hires') {
                $response->assertSee(route('laptops-for-hire').'#hire');
            }
            if (str_starts_with($slug, 'ai-')) {
                $response->assertSee('Demand forecasting')->assertSee('Request a consultation');
            }
        }
    }
}
