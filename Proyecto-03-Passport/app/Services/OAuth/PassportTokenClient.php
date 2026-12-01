<?php

namespace App\Services\OAuth;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class PassportTokenClient
{
    /**
     * @return array<string, mixed>
     */
    public function exchangeAuthorizationCode(
        string $clientId,
        string $code,
        string $codeVerifier,
        string $redirectUri
    ): array {
        return $this->postToken([
            'grant_type' => 'authorization_code',
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'code_verifier' => $codeVerifier,
            'code' => $code,
        ]);
    }

    /** @return array<string, mixed> */
    public function refresh(string $clientId, string $refreshToken): array
    {
        return $this->postToken([
            'grant_type' => 'refresh_token',
            'client_id' => $clientId,
            'refresh_token' => $refreshToken,
        ]);
    }

    /** @return array<string, mixed> */
    public function identity(string $accessToken): array
    {
        return $this->request()
            ->withToken($accessToken)
            ->get($this->applicationUrl('/api/me'))
            ->throw()
            ->json();
    }

    public function revoke(string $accessToken): void
    {
        $this->request()
            ->withToken($accessToken)
            ->post($this->applicationUrl('/api/logout'))
            ->throw();
    }

    /**
     * @param  array<string, string>  $parameters
     * @return array<string, mixed>
     */
    private function postToken(array $parameters): array
    {
        return $this->request()
            ->asForm()
            ->post($this->applicationUrl('/oauth/token'), $parameters)
            ->throw()
            ->json();
    }

    private function request(): PendingRequest
    {
        $request = Http::acceptJson()->timeout(10);
        $caCertificate = config('oauth.library.ca_certificate');

        if (is_string($caCertificate) && $caCertificate !== '') {
            $request->withOptions(['verify' => $caCertificate]);
        }

        return $request;
    }

    private function applicationUrl(string $path): string
    {
        return rtrim((string) config('app.url'), '/').$path;
    }
}
