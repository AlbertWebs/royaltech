<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPasswordTest extends TestCase
{
    public function test_only_admins_can_change_their_password_with_the_current_password(): void
    {
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'admin_test',
            'database.connections.admin_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'cache.default' => 'array',
        ]);
        DB::statement('create table users (id integer primary key, name text, email text, password text, is_admin integer, remember_token text, created_at text, updated_at text)');
        $user = User::create(['name' => 'Admin', 'email' => 'admin@example.org', 'password' => Hash::make('OldPass123'), 'is_admin' => 0]);
        $payload = ['current_password' => 'OldPass123', 'password' => 'NewPass123', 'password_confirmation' => 'NewPass123'];
        $this->actingAs($user)->post(route('admin.password.update'), $payload)->assertRedirect();
        $this->assertTrue(Hash::check('OldPass123', $user->fresh()->password));
        $user->update(['is_admin' => 1]);
        $this->post(route('admin.password.update'), array_merge($payload, ['current_password' => 'wrong']))
            ->assertSessionHasErrors('current_password');
        $this->post(route('admin.password.update'), $payload)->assertRedirect(route('admin.password.edit'));
        $this->assertTrue(Hash::check('NewPass123', $user->fresh()->password));
    }
}
