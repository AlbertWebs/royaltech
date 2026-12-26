<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CompanyPageTest extends TestCase
{
    public function test_company_page_shows_current_articles_and_works_without_them(): void
    {
        $this->withoutVite();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'company_test',
            'database.connections.company_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        DB::statement('create table services (id integer primary key, slung text, title text)');
        DB::statement('create table blogs (slung text, title text, created_at text)');
        DB::statement('create table _site_settings (id integer primary key)');

        $this->get('/our-projects')->assertOk()
            ->assertSeeInOrder(['Our Services', 'Our Projects', 'Guaranty Trust Bank', 'Muthaiga Golf Club', 'IEBC'])
            ->assertSee('data-fancybox="project-0"', false)
            ->assertSee('Mwalimu Sacco')->assertSee('Conference laptop hire')->assertSee('Office workstations')
            ->assertSee(route('laptops-for-hire'));

        $this->get('/the-company')->assertOk()
            ->assertSee('Kennedy Kigen')
            ->assertSee('id="story"', false)
            ->assertSee('aria-label="Next photo"', false)
            ->assertSee(route('laptops-for-hire'))
            ->assertSee(route('contact-us'))
            ->assertDontSee('Latest articles');

        foreach (range(1, 4) as $day) {
            DB::table('blogs')->insert([
                'slung' => 'article-'.$day,
                'title' => 'Article '.$day,
                'created_at' => '2025-01-0'.$day,
            ]);
        }

        $this->get('/the-company')->assertOk()
            ->assertSeeInOrder(['Latest articles', 'Article 4', 'Article 3', 'Article 2'])
            ->assertDontSee('Article 1')
            ->assertSee(route('blogs', 'article-4'));
    }
}
