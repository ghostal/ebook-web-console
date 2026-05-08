<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;

class LoginTest extends TestCase
{
    public function test_users_can_login(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200);

        $response->assertHeader('set-cookie');
    }

    public function test_wrong_passwords_fail(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson(route('login.store'), [
            'email' => $user->email,
            'password' => 'whatever',
        ]);

        $response->assertStatus(422);
    }
}
