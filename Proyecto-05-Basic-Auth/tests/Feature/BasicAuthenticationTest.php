<?php

namespace Tests\Feature;

use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BasicAuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function credentials(string $email, string $password): array
    {
        return ['Authorization' => 'Basic '.base64_encode($email.':'.$password)];
    }

    public function test_status_is_public_and_all_academic_routes_are_protected(): void
    {
        $this->getJson('/api/status')->assertOk();
        foreach ([['GET', '/api/me'], ['GET', '/api/estudiantes'], ['GET', '/api/estudiantes/1'], ['POST', '/api/estudiantes'], ['GET', '/api/materias'], ['GET', '/api/matriculas']] as [$method, $url]) {
            $this->json($method, $url)->assertUnauthorized()->assertHeader('WWW-Authenticate', 'Basic realm="API Academica", charset="UTF-8"');
        }
    }

    public function test_both_users_authenticate_and_passwords_are_not_exposed(): void
    {
        foreach (['admin@example.test', 'usuario@example.test'] as $email) {
            $user = User::factory()->create(['email' => $email, 'password' => 'secret:with:colons']);
            $response = $this->getJson('/api/me', ['Authorization' => 'bAsIc '.base64_encode($email.':secret:with:colons')]);
            $response->assertOk()->assertExactJson(['data' => ['id' => $user->id, 'name' => $user->name, 'email' => $email]])->assertDontSee('secret:with:colons')->assertDontSee($user->password);
        }
    }

    public function test_invalid_credentials_are_rejected_uniformly(): void
    {
        User::factory()->create(['email' => 'admin@example.test', 'password' => 'test-password']);
        foreach (['Bearer abc', 'Basic !!!', 'Basic '.base64_encode('no-separator'), 'Basic '.base64_encode('admin@example.test:wrong'), 'Basic '.base64_encode('unknown@example.test:test-password')] as $header) {
            $this->getJson('/api/me', ['Authorization' => $header])->assertUnauthorized()->assertExactJson(['message' => 'Credenciales invalidas.'])->assertHeader('WWW-Authenticate', 'Basic realm="API Academica", charset="UTF-8"');
        }
    }

    public function test_authenticated_academic_routes_and_validation(): void
    {
        $user = User::factory()->create(['password' => 'test-password']);
        $headers = $this->credentials($user->email, 'test-password');
        $student = Estudiante::factory()->create();
        $this->getJson('/api/estudiantes', $headers)->assertOk();
        $this->getJson('/api/estudiantes/'.$student->id, $headers)->assertOk();
        $this->getJson('/api/estudiantes/999999', $headers)->assertNotFound();
        $this->getJson('/api/materias', $headers)->assertOk();
        $this->getJson('/api/matriculas', $headers)->assertOk();
        $payload = Estudiante::factory()->make()->only(['nombre', 'apellidos', 'correo', 'identificacion', 'fecha_nacimiento']);
        $this->postJson('/api/estudiantes', $payload, $headers)->assertCreated();
        $this->postJson('/api/estudiantes', array_merge($payload, ['identificacion' => 'unique-id']), $headers)->assertUnprocessable()->assertJsonValidationErrors('correo');
        $this->postJson('/api/estudiantes', array_merge($payload, ['correo' => 'different@example.test']), $headers)->assertUnprocessable()->assertJsonValidationErrors('identificacion');
        $this->postJson('/api/estudiantes', [], $headers)->assertUnprocessable()->assertJsonValidationErrors(['nombre', 'apellidos', 'correo', 'identificacion', 'fecha_nacimiento']);
    }
}
