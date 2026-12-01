<?php

namespace App\Console\Commands;

use App\Models\ApiClient;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Throwable;

class CreateApiClient extends Command
{
    protected $signature = 'api-client:create {name : Nombre de la aplicación} {--expires-at= : Fecha de expiración ISO 8601}';

    protected $description = 'Registra una aplicación y muestra su clave una sola vez';

    public function handle(): int
    {
        $name = trim($this->argument('name'));
        if ($name === '' || mb_strlen($name) > 255) {
            $this->error('El nombre debe contener entre 1 y 255 caracteres.');

            return self::FAILURE;
        }
        try {
            $expiresAt = $this->option('expires-at') ? Carbon::parse($this->option('expires-at')) : null;
        } catch (Throwable $e) {
            $this->error('La fecha de expiración no es válida.');

            return self::FAILURE;
        }
        if ($expiresAt && $expiresAt->isPast()) {
            $this->error('La fecha de expiración debe estar en el futuro.');

            return self::FAILURE;
        }

        $key = bin2hex(random_bytes(32));
        $client = ApiClient::create(['name' => $name, 'key_hash' => hash('sha256', $key), 'expires_at' => $expiresAt]);
        $this->info("Cliente creado con ID {$client->id}. Guarde esta clave: no se volverá a mostrar.");
        $this->line($key);

        return self::SUCCESS;
    }
}
