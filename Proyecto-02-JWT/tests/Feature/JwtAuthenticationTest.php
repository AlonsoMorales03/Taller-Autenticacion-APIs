<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class JwtAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'jwt.secret' => str_repeat('a', 64),
            'jwt.algo' => 'HS256',
            'jwt.blacklist_enabled' => true,
            'cache.default' => 'array',
        ]);
    }

    private function createUser(): User
    {
        return User::factory()->create([
            'password' => 'PasswordTest123!',
        ]);
    }

    public function test_login_correcto(): void
    {
        $user = $this->createUser();

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'PasswordTest123!',
        ])->assertOk()
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'expires_in',
            ]);
    }

    public function test_password_incorrecta(): void
    {
        $user = $this->createUser();

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'incorrecta',
        ])->assertUnauthorized();
    }

    public function test_usuario_autenticado(): void
    {
        $user = $this->createUser();
        $token = Auth::guard('api')->login($user);

        Auth::forgetGuards();

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('email', $user->email)
            ->assertJsonMissingPath('password');
    }

    public function test_acceso_sin_token(): void
    {
        $this->getJson('/api/estudiantes')
            ->assertUnauthorized();
    }

    public function test_token_invalido(): void
    {
        $this->withToken('token-invalido')
            ->getJson('/api/estudiantes')
            ->assertUnauthorized();
    }

    public function test_token_alterado(): void
    {
        $user = $this->createUser();
        $token = Auth::guard('api')->login($user);

        $parts = explode('.', $token);

        $parts[2][0] = $parts[2][0] === 'A' ? 'B' : 'A';

        Auth::forgetGuards();

        $this->withToken(implode('.', $parts))
            ->getJson('/api/estudiantes')
            ->assertUnauthorized();
    }

    public function test_token_expirado(): void
    {
        $user = $this->createUser();
        $token = Auth::guard('api')->login($user);

        Auth::forgetGuards();

        $this->travel(61)->minutes();

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    public function test_revocacion_token(): void
    {
        $user = $this->createUser();
        $token = Auth::guard('api')->login($user);

        Auth::forgetGuards();

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();

        Auth::forgetGuards();

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    public function test_status_publico(): void
    {
        $this->getJson('/api/status')
            ->assertOk();
    }
}
