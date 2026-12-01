<x-layouts.app title="Iniciar sesion">
    <h1>Iniciar sesion</h1>
    <p class="muted">Autentiquese para autorizar al cliente Sistema de Biblioteca.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Correo</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">

        <label for="password">Contrasena</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">

        <p><button type="submit">Iniciar sesion</button></p>
    </form>
</x-layouts.app>
