<?php

namespace App\Console\Commands;

use App\Models\ApiClient;
use Illuminate\Console\Command;

class DeactivateApiClient extends Command
{
    protected $signature = 'api-client:deactivate {id : ID del cliente}';

    protected $description = 'Desactiva la clave de una aplicación';

    public function handle(): int
    {
        $client = ApiClient::find($this->argument('id'));
        if (! $client) {
            $this->error('Cliente no encontrado.');

            return self::FAILURE;
        }
        $client->update(['is_active' => false]);
        $this->info('Cliente desactivado.');

        return self::SUCCESS;
    }
}
