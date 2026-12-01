<x-layouts.app title="Demostracion OAuth 2.0">
    <h1>OAuth 2.0 con PKCE</h1>
    <p>Cliente publico: <strong>{{ $client->name }}</strong></p>
    <p class="muted">Authorization Code + PKCE S256, redirect URI registrada y validacion de state.</p>

    @auth
        <p>Sesion web: {{ auth()->user()->email }}</p>
        <form class="inline" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="secondary" type="submit">Cerrar sesion web</button>
        </form>
    @endauth

    <p><a class="button" href="{{ route('oauth.redirect') }}">Iniciar autorizacion</a></p>

    @if ($hasToken)
        <p class="notice">Existe un token en la sesion cifrada. Expira en {{ $tokenExpiresIn }} segundos.</p>

        <form class="inline" method="POST" action="{{ route('oauth.identity') }}">
            @csrf
            <button type="submit">Consultar /api/me</button>
        </form>

        <form class="inline" method="POST" action="{{ route('oauth.refresh') }}">
            @csrf
            <button class="secondary" type="submit">Renovar tokens</button>
        </form>

        <form class="inline" method="POST" action="{{ route('oauth.revoke') }}">
            @csrf
            <button class="danger" type="submit">Revocar tokens</button>
        </form>
    @endif

    @if (is_array($apiResult))
        <h2>Resultado de /api/me</h2>
        <p>{{ data_get($apiResult, 'data.name') }} — {{ data_get($apiResult, 'data.email') }}</p>
    @endif

    <p class="muted">Los access tokens y refresh tokens nunca se muestran en esta pagina.</p>
</x-layouts.app>
