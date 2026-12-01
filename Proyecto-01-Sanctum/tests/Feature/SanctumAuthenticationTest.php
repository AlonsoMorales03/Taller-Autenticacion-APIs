<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SanctumAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::factory()->create([
            'password' => Hash::make('PasswordTest123!'),
        ]);
    }

    public function test_login_correcto(): void
    {
        $user = $this->createUser();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'PasswordTest123!',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'expires_in',
                'data',
            ]);

        $this->assertDatabaseCount(
            'personal_access_tokens', 1
        );
    }

    public function test_login_incorrecto(): void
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

        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonMissingPath('data.password');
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

    public function test_token_valido(): void
    {
        $user = $this->createUser();

        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/estudiantes')
            ->assertOk();
    }

    public function test_token_expirado(): void
    {
        $user = $this->createUser();

        $token = $user->createToken(
            'expirado',
            ['*'],
            now()->subMinute()
        )->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/estudiantes')
            ->assertUnauthorized();
    }

    public function test_logout_revoca_token_actual(): void
    {
        $user = $this->createUser();

        $token = $user->createToken('test');

        $this->withToken($token->plainTextToken)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseMissing(
            'personal_access_tokens',
            ['id' => $token->accessToken->id]
        );

        $this->app['auth']->forgetGuards();

        $this->withToken($token->plainTextToken)
            ->getJson('/api/estudiantes')
            ->assertUnauthorized();
    }

    public function test_revocacion_individual_de_tokens(): void
    {
        $user = $this->createUser();

        $tokenA = $user->createToken('Token A');
        $tokenB = $user->createToken('Token B');

        $this->withToken($tokenA->plainTextToken)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseMissing(
            'personal_access_tokens',
            ['id' => $tokenA->accessToken->id]
        );

        $this->assertDatabaseHas(
            'personal_access_tokens',
            ['id' => $tokenB->accessToken->id]
        );

        $this->app['auth']->forgetGuards();

        $this->withToken($tokenA->plainTextToken)
            ->getJson('/api/estudiantes')
            ->assertUnauthorized();

        $this->app['auth']->forgetGuards();

        $this->withToken($tokenB->plainTextToken)
            ->getJson('/api/estudiantes')
            ->assertOk();
    }
}
