<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;

#[Signature('oauth:setup-library-client')]
#[Description('Crea o actualiza el cliente OAuth publico Sistema de Biblioteca')]
class SetupLibraryOAuthClient extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(ClientRepository $clients): int
    {
        $name = (string) config('oauth.library.client_name');
        $redirectUri = (string) config('oauth.library.redirect_uri');

        $client = Passport::client()
            ->newQuery()
            ->where('name', $name)
            ->where('revoked', false)
            ->latest()
            ->first();

        if ($client instanceof Client) {
            $client->forceFill([
                'secret' => null,
                'redirect_uris' => [$redirectUri],
                'grant_types' => ['authorization_code', 'refresh_token'],
            ])->save();

            $this->components->info('Cliente OAuth publico actualizado correctamente.');
        } else {
            $client = $clients->createAuthorizationCodeGrantClient(
                name: $name,
                redirectUris: [$redirectUri],
                confidential: false,
            );

            $this->components->info('Cliente OAuth publico creado correctamente.');
        }

        $this->line('Client ID: '.$client->getKey());
        $this->line('Redirect URI: '.$redirectUri);

        return self::SUCCESS;
    }
}
