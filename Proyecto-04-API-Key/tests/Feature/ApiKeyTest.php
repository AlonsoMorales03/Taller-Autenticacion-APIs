<?php

namespace Tests\Feature;

use App\Models\ApiClient;
use App\Models\Estudiante;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ApiKeyTest extends TestCase
{
    use RefreshDatabase;

    private function clientWithKey(string $key, array $attributes = []): ApiClient
    {
        return ApiClient::factory()->create(array_merge(['key_hash' => hash('sha256', $key)], $attributes));
    }

    public function test_status_is_public_and_missing_invalid_or_malformed_keys_are_rejected(): void
    {
        $this->getJson('/api/status')->assertOk();
        $this->getJson('/api/estudiantes')->assertUnauthorized();
        $this->withHeader('X-API-Key', str_repeat('a', 64))->getJson('/api/estudiantes')->assertUnauthorized();
        $this->withHeader('X-API-Key', 'invalid')->getJson('/api/me')->assertUnauthorized();
    }

    public function test_two_clients_are_identified_and_usage_is_recorded_without_exposing_hashes(): void
    {
        $first = $this->clientWithKey(str_repeat('a', 64));
        $second = $this->clientWithKey(str_repeat('b', 64));
        foreach ([$first, $second] as $index => $client) {
            $key = str_repeat($index === 0 ? 'a' : 'b', 64);
            $this->withHeader('X-API-Key', $key)->getJson('/api/me')->assertOk()
                ->assertJsonPath('data.id', $client->id)->assertJsonMissingPath('data.key_hash');
            $this->assertNotNull($client->fresh()->last_used_at);
        }
    }

    public function test_expired_and_deactivated_keys_are_rejected_independently(): void
    {
        $expired = $this->clientWithKey(str_repeat('a', 64), ['expires_at' => now()->subSecond()]);
        $active = $this->clientWithKey(str_repeat('b', 64));
        $other = $this->clientWithKey(str_repeat('c', 64), ['expires_at' => now()->addHour()]);
        $this->withHeader('X-API-Key', str_repeat('a', 64))->getJson('/api/me')->assertUnauthorized();
        $this->artisan('api-client:deactivate', ['id' => $active->id])->assertSuccessful();
        $this->withHeader('X-API-Key', str_repeat('b', 64))->getJson('/api/me')->assertUnauthorized();
        $this->withHeader('X-API-Key', str_repeat('c', 64))->getJson('/api/me')->assertOk()->assertJsonPath('data.id', $other->id);
        $this->assertNull($expired->fresh()->last_used_at);
    }

    public function test_administrative_creation_stores_a_hash_and_reports_missing_clients(): void
    {
        $this->assertSame(0, Artisan::call('api-client:create', ['name' => 'Biblioteca']));
        $output = Artisan::output();
        $this->assertMatchesRegularExpression('/\\b[a-f0-9]{64}\\b/', $output);
        preg_match('/\\b[a-f0-9]{64}\\b/', $output, $matches);
        $client = ApiClient::firstOrFail();
        $this->assertSame(hash('sha256', $matches[0]), $client->key_hash);
        $this->assertNotSame($matches[0], $client->key_hash);
        $this->withHeader('X-API-Key', $matches[0])->getJson('/api/me')->assertOk();
        $this->assertSame(64, strlen($client->key_hash));
        $this->assertSame('Biblioteca', $client->name);
        $this->artisan('api-client:deactivate', ['id' => 999])->assertFailed();
        $this->artisan('api-client:create', ['name' => 'No válido', '--expires-at' => 'yesterday'])->assertFailed();
    }

    public function test_academic_routes_and_validation_with_a_valid_key(): void
    {
        $key = str_repeat('c', 64);
        $this->clientWithKey($key);
        $this->withHeader('X-API-Key', $key);
        $student = Estudiante::factory()->create();
        $this->getJson('/api/estudiantes')->assertOk();
        $this->getJson('/api/estudiantes/'.$student->id)->assertOk();
        $this->getJson('/api/estudiantes/99999')->assertNotFound();
        $this->getJson('/api/materias')->assertOk();
        $this->getJson('/api/matriculas')->assertOk();
        $input = Estudiante::factory()->make()->toArray();
        $this->postJson('/api/estudiantes', $input)->assertCreated();
        $this->postJson('/api/estudiantes', [])->assertUnprocessable();
        $this->postJson('/api/estudiantes', array_merge($input, ['identificacion' => 'otra']))->assertUnprocessable()->assertJsonValidationErrors('correo');
        $this->postJson('/api/estudiantes', array_merge($input, ['correo' => 'otro@example.test']))->assertUnprocessable()->assertJsonValidationErrors('identificacion');
    }
}
