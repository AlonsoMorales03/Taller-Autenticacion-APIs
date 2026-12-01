<?php

namespace App\Services\OAuth;

use Laravel\Passport\Client;
use Laravel\Passport\Passport;
use RuntimeException;

class LibraryClient
{
    public function active(): Client
    {
        $client = Passport::client()
            ->newQuery()
            ->where('name', config('oauth.library.client_name'))
            ->where('revoked', false)
            ->latest()
            ->first();

        if (! $client instanceof Client || $client->confidential()) {
            throw new RuntimeException(
                'El cliente OAuth publico no esta configurado. Ejecute oauth:setup-library-client.'
            );
        }

        return $client;
    }
}
