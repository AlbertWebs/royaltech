<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    public function test_logout_requires_post_and_invalidates_the_session(): void
    {
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        $this->get('/logout')->assertRedirect(route('login'));

        $user = new User(['is_admin' => 1]);
        $user->id = 1;
        $this->actingAs($user)->withSession(['private_data' => 'example'])
            ->get('/logout')->assertOk()->assertSee('method="POST"', false)
            ->assertSee('name="_token"', false)->assertSee(route('admin.home'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/')->assertSessionMissing('private_data');
        $this->assertGuest();
    }
}
