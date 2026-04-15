<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_bearer_token(): void
    {
        $user = User::factory()->create([
            'email' => 'dev@example.com',
            'password' => Hash::make('secret'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'dev@example.com',
            'password' => 'secret',
        ]);

        $response->assertOk();
        $response->assertJsonPath('token_type', 'Bearer');
        $this->assertNotEmpty($response->json('token'));
        $this->assertSame('dev@example.com', $response->json('user.email'));
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = User::factory()->create();
        $plain = $user->createToken('api')->plainTextToken;

        $this->assertSame(1, $user->tokens()->count());

        $this->withToken($plain)->postJson('/api/auth/logout')->assertOk();

        $this->assertSame(0, $user->fresh()->tokens()->count());
    }
}
