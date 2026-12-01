<x-layouts.app title="Autorizar aplicacion">
    <h1>Autorizar aplicacion</h1>
    <p><strong>{{ $client->name }}</strong> solicita acceso a la cuenta de {{ $user->email }}.</p>

    <h2>Permisos solicitados</h2>
    <ul>
        @forelse ($scopes as $scope)
            <li>{{ $scope->description }}</li>
        @empty
            <li>No se solicitaron permisos adicionales.</li>
        @endforelse
    </ul>

    <form class="inline" method="POST" action="{{ route('passport.authorizations.approve') }}">
        @csrf
        <input type="hidden" name="state" value="{{ $request->state }}">
        <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
        <input type="hidden" name="auth_token" value="{{ $authToken }}">
        <button type="submit">Autorizar</button>
    </form>

    <form class="inline" method="POST" action="{{ route('passport.authorizations.deny') }}">
        @csrf
        @method('DELETE')
        <input type="hidden" name="state" value="{{ $request->state }}">
        <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
        <input type="hidden" name="auth_token" value="{{ $authToken }}">
        <button class="danger" type="submit">Denegar</button>
    </form>
</x-layouts.app>
