<?php

namespace App\Http\Controllers\OAuth;

use App\Http\Controllers\Controller;
use App\Services\OAuth\LibraryClient;
use App\Services\OAuth\PassportTokenClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LibraryAuthorizationController extends Controller
{
    public function index(Request $request, LibraryClient $libraryClient): View
    {
        return view('oauth.demo', [
            'client' => $libraryClient->active(),
            'hasToken' => $request->session()->has('oauth.library.access_token'),
            'tokenExpiresIn' => $request->session()->get('oauth.library.expires_in'),
            'apiResult' => $request->session()->get('oauth.library.api_result'),
        ]);
    }

    public function redirect(Request $request, LibraryClient $libraryClient): RedirectResponse
    {
        $client = $libraryClient->active();
        $state = Str::random(40);
        $codeVerifier = Str::random(128);
        $codeChallenge = strtr(
            rtrim(base64_encode(hash('sha256', $codeVerifier, true)), '='),
            '+/',
            '-_'
        );

        $request->session()->put('oauth.library.state', $state);
        $request->session()->put('oauth.library.code_verifier', $codeVerifier);

        $query = http_build_query([
            'client_id' => $client->getKey(),
            'redirect_uri' => config('oauth.library.redirect_uri'),
            'response_type' => 'code',
            'scope' => implode(' ', config('oauth.library.scopes')),
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'consent',
        ]);

        return redirect('/oauth/authorize?'.$query);
    }

    public function callback(
        Request $request,
        LibraryClient $libraryClient,
        PassportTokenClient $tokenClient
    ): RedirectResponse {
        $expectedState = $request->session()->pull('oauth.library.state');
        $codeVerifier = $request->session()->pull('oauth.library.code_verifier');
        $receivedState = $request->string('state')->toString();

        abort_unless(
            is_string($expectedState)
            && $expectedState !== ''
            && hash_equals($expectedState, $receivedState),
            400,
            'El parametro state de OAuth no es valido.'
        );

        abort_if($request->filled('error'), 400, 'La autorizacion OAuth fue rechazada.');

        $code = $request->string('code')->toString();
        abort_unless($code !== '' && is_string($codeVerifier), 400, 'El codigo OAuth no es valido.');

        try {
            $tokens = $tokenClient->exchangeAuthorizationCode(
                (string) $libraryClient->active()->getKey(),
                $code,
                $codeVerifier,
                (string) config('oauth.library.redirect_uri')
            );
        } catch (ConnectionException|RequestException) {
            return redirect()->route('oauth.demo')->withErrors([
                'oauth' => 'No fue posible intercambiar el codigo OAuth de forma segura.',
            ]);
        }

        $this->storeTokens($request, $tokens);

        return redirect()->route('oauth.demo')->with(
            'status',
            'Autorizacion completada. Los tokens se guardaron en la sesion cifrada.'
        );
    }

    public function identity(Request $request, PassportTokenClient $tokenClient): RedirectResponse
    {
        $accessToken = $this->accessToken($request);

        try {
            $identity = $tokenClient->identity($accessToken);
        } catch (ConnectionException|RequestException) {
            return redirect()->route('oauth.demo')->withErrors([
                'oauth' => 'No fue posible consultar la identidad con el token actual.',
            ]);
        }

        $request->session()->put('oauth.library.api_result', $identity);

        return redirect()->route('oauth.demo')->with('status', 'La identidad fue consultada correctamente.');
    }

    public function refresh(
        Request $request,
        LibraryClient $libraryClient,
        PassportTokenClient $tokenClient
    ): RedirectResponse {
        $refreshToken = $request->session()->get('oauth.library.refresh_token');
        abort_unless(is_string($refreshToken) && $refreshToken !== '', 400, 'No existe un refresh token.');

        try {
            $tokens = $tokenClient->refresh(
                (string) $libraryClient->active()->getKey(),
                $refreshToken
            );
        } catch (ConnectionException|RequestException) {
            return redirect()->route('oauth.demo')->withErrors([
                'oauth' => 'No fue posible renovar el token.',
            ]);
        }

        $this->storeTokens($request, $tokens);

        return redirect()->route('oauth.demo')->with('status', 'Los tokens se renovaron correctamente.');
    }

    public function revoke(Request $request, PassportTokenClient $tokenClient): RedirectResponse
    {
        $accessToken = $this->accessToken($request);

        try {
            $tokenClient->revoke($accessToken);
        } catch (ConnectionException|RequestException) {
            return redirect()->route('oauth.demo')->withErrors([
                'oauth' => 'No fue posible revocar el token.',
            ]);
        }

        $request->session()->forget([
            'oauth.library.access_token',
            'oauth.library.refresh_token',
            'oauth.library.expires_in',
            'oauth.library.api_result',
        ]);

        return redirect()->route('oauth.demo')->with('status', 'El token y su refresh token fueron revocados.');
    }

    /** @param array<string, mixed> $tokens */
    private function storeTokens(Request $request, array $tokens): void
    {
        abort_unless(
            isset($tokens['access_token'], $tokens['refresh_token'], $tokens['expires_in']),
            502,
            'El servidor OAuth devolvio una respuesta incompleta.'
        );

        $request->session()->put('oauth.library.access_token', $tokens['access_token']);
        $request->session()->put('oauth.library.refresh_token', $tokens['refresh_token']);
        $request->session()->put('oauth.library.expires_in', $tokens['expires_in']);
        $request->session()->forget('oauth.library.api_result');
    }

    private function accessToken(Request $request): string
    {
        $accessToken = $request->session()->get('oauth.library.access_token');
        abort_unless(is_string($accessToken) && $accessToken !== '', 400, 'No existe un access token.');

        return $accessToken;
    }
}
