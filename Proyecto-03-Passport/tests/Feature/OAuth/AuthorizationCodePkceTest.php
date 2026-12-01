<?php

namespace Tests\Feature\OAuth;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;
use Laravel\Passport\Token;
use Tests\TestCase;

class AuthorizationCodePkceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_demo_redirect_uses_registered_uri_state_and_s256_pkce(): void
    {
        $client = $this->createPublicClient();

        $response = $this->get('/oauth/redirect');

        $response->assertRedirect();
        parse_str((string) parse_url((string) $response->headers->get('Location'), PHP_URL_QUERY), $query);
        $codeVerifier = session('oauth.library.code_verifier');
        $expectedChallenge = strtr(
            rtrim(base64_encode(hash('sha256', $codeVerifier, true)), '='),
            '+/',
            '-_'
        );

        $this->assertSame((string) $client->getKey(), $query['client_id']);
        $this->assertSame(config('oauth.library.redirect_uri'), $query['redirect_uri']);
        $this->assertSame(session('oauth.library.state'), $query['state']);
        $this->assertSame('S256', $query['code_challenge_method']);
        $this->assertSame($expectedChallenge, $query['code_challenge']);
    }

    public function test_callback_returns_400_when_state_does_not_match(): void
    {
        $this->createPublicClient();

        $this->withSession([
            'oauth.library.state' => 'estado-esperado',
            'oauth.library.code_verifier' => Str::random(128),
        ])->get('/oauth/callback?state=estado-incorrecto&code=codigo')
            ->assertBadRequest();
    }

    public function test_token_endpoint_rejects_an_incorrect_pkce_verifier(): void
    {
        $client = $this->createPublicClient();
        $user = User::factory()->create();
        $state = Str::random(40);
        $codeVerifier = Str::random(128);
        $codeChallenge = strtr(
            rtrim(base64_encode(hash('sha256', $codeVerifier, true)), '='),
            '+/',
            '-_'
        );
        $query = http_build_query([
            'client_id' => $client->getKey(),
            'redirect_uri' => config('oauth.library.redirect_uri'),
            'response_type' => 'code',
            'scope' => 'estudiantes:read',
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'consent',
        ]);

        $authorization = $this->actingAs($user, 'web')->get('/oauth/authorize?'.$query);
        $authorization->assertOk();
        $approval = $this->post('/oauth/authorize', [
            'state' => $state,
            'client_id' => $client->getKey(),
            'auth_token' => session('authToken'),
        ]);
        parse_str((string) parse_url((string) $approval->headers->get('Location'), PHP_URL_QUERY), $callbackQuery);

        $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $client->getKey(),
            'redirect_uri' => config('oauth.library.redirect_uri'),
            'code_verifier' => Str::random(128),
            'code' => $callbackQuery['code'],
        ], ['Accept' => 'application/json'])
            ->assertBadRequest()
            ->assertJsonPath('error', 'invalid_grant');
    }

    public function test_real_pkce_flow_issues_refreshes_and_revokes_tokens(): void
    {
        $client = $this->createPublicClient();
        $user = User::factory()->create();
        $state = Str::random(40);
        $codeVerifier = Str::random(128);
        $codeChallenge = strtr(
            rtrim(base64_encode(hash('sha256', $codeVerifier, true)), '='),
            '+/',
            '-_'
        );
        $scopes = ['estudiantes:read', 'materias:read'];
        $authorizationQuery = http_build_query([
            'client_id' => $client->getKey(),
            'redirect_uri' => config('oauth.library.redirect_uri'),
            'response_type' => 'code',
            'scope' => implode(' ', $scopes),
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'consent',
        ]);

        $authorization = $this->actingAs($user, 'web')
            ->get('/oauth/authorize?'.$authorizationQuery);

        $authorization->assertOk()->assertViewIs('auth.oauth.authorize');
        $authToken = session('authToken');

        $approval = $this->post('/oauth/authorize', [
            'state' => $state,
            'client_id' => $client->getKey(),
            'auth_token' => $authToken,
        ]);

        $approval->assertRedirect();
        parse_str((string) parse_url((string) $approval->headers->get('Location'), PHP_URL_QUERY), $callbackQuery);
        $this->assertSame($state, $callbackQuery['state']);
        $this->assertArrayHasKey('code', $callbackQuery);

        $tokenResponse = $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $client->getKey(),
            'redirect_uri' => config('oauth.library.redirect_uri'),
            'code_verifier' => $codeVerifier,
            'code' => $callbackQuery['code'],
        ], ['Accept' => 'application/json']);

        $tokenResponse->assertOk()
            ->assertJsonStructure(['token_type', 'expires_in', 'access_token', 'refresh_token']);
        $accessToken = $tokenResponse->json('access_token');
        $refreshToken = $tokenResponse->json('refresh_token');
        $this->assertSame(900, $tokenResponse->json('expires_in'));

        $this->withToken($accessToken)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.email', $user->email);

        $refreshResponse = $this->post('/oauth/token', [
            'grant_type' => 'refresh_token',
            'client_id' => $client->getKey(),
            'refresh_token' => $refreshToken,
        ], ['Accept' => 'application/json']);

        $refreshResponse->assertOk()
            ->assertJsonStructure(['access_token', 'refresh_token']);
        $renewedAccessToken = $refreshResponse->json('access_token');
        $this->assertNotSame($accessToken, $renewedAccessToken);
        $this->assertNotSame($refreshToken, $refreshResponse->json('refresh_token'));

        $activeToken = Token::query()->findOrFail($this->accessTokenId($renewedAccessToken));
        $activeRefreshToken = $activeToken->refreshToken()->firstOrFail();

        Auth::forgetGuards();
        $this->withToken($renewedAccessToken)
            ->getJson('/api/me')
            ->assertOk();

        $this->withToken($renewedAccessToken)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath(
                'message',
                'Token de acceso y refresh token revocados correctamente.'
            );

        $this->assertTrue($activeToken->fresh()->revoked);
        $this->assertTrue($activeRefreshToken->fresh()->revoked);
        Auth::forgetGuards();
        $this->withToken($renewedAccessToken)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_expired_access_token_is_rejected(): void
    {
        $client = $this->createPublicClient();
        $user = User::factory()->create();
        $state = Str::random(40);
        $codeVerifier = Str::random(128);
        $codeChallenge = strtr(
            rtrim(base64_encode(hash('sha256', $codeVerifier, true)), '='),
            '+/',
            '-_'
        );

        Passport::tokensExpireIn(now()->subMinute());

        $authorization = $this->actingAs($user, 'web')->get('/oauth/authorize?'.http_build_query([
            'client_id' => $client->getKey(),
            'redirect_uri' => config('oauth.library.redirect_uri'),
            'response_type' => 'code',
            'scope' => 'estudiantes:read',
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'consent',
        ]));

        $authorization->assertOk();
        $approval = $this->post('/oauth/authorize', [
            'state' => $state,
            'client_id' => $client->getKey(),
            'auth_token' => session('authToken'),
        ]);
        parse_str(
            (string) parse_url((string) $approval->headers->get('Location'), PHP_URL_QUERY),
            $callbackQuery
        );

        $tokenResponse = $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $client->getKey(),
            'redirect_uri' => config('oauth.library.redirect_uri'),
            'code_verifier' => $codeVerifier,
            'code' => $callbackQuery['code'],
        ], ['Accept' => 'application/json']);

        $tokenResponse->assertOk();
        Auth::forgetGuards();
        $this->withToken($tokenResponse->json('access_token'))
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    private function createPublicClient(): Client
    {
        return app(ClientRepository::class)->createAuthorizationCodeGrantClient(
            name: config('oauth.library.client_name'),
            redirectUris: [config('oauth.library.redirect_uri')],
            confidential: false,
        );
    }

    private function accessTokenId(string $accessToken): string
    {
        $segments = explode('.', $accessToken);
        $encodedPayload = strtr($segments[1], '-_', '+/');
        $encodedPayload .= str_repeat('=', (4 - strlen($encodedPayload) % 4) % 4);
        $payload = json_decode(base64_decode($encodedPayload, true), true, flags: JSON_THROW_ON_ERROR);

        return $payload['jti'];
    }
}
