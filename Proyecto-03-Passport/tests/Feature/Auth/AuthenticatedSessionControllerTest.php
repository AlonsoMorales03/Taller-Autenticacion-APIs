<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthenticatedSessionControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_login_page_renders_successfully(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertViewIs('auth.login');
    }

    public function test_valid_credentials_authenticate_and_regenerate_the_session(): void
    {
        $user = User::factory()->create([
            'password' => 'password',
        ]);
        $previousSessionId = session()->getId();

        $response = $this->withSession([
            'url.intended' => url('/oauth/authorize'),
        ])->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(url('/oauth/authorize'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_invalid_credentials_are_rejected_without_authenticating(): void
    {
        $user = User::factory()->create([
            'password' => 'password',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'incorrecta',
        ]);

        $response->assertRedirect('/login')->assertSessionHasErrors([
            'email' => 'Las credenciales proporcionadas no son validas.',
        ]);
        $this->assertGuest();
    }
}
