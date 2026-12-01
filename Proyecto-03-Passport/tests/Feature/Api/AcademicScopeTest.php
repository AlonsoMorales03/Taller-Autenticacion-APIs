<?php

namespace Tests\Feature\Api;

use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class AcademicScopeTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_status_is_public(): void
    {
        $this->getJson('/api/status')
            ->assertOk()
            ->assertJsonPath('status', 'ok');
    }

    public function test_returns_401_when_access_token_is_missing_or_invalid(): void
    {
        $this->getJson('/api/estudiantes')->assertUnauthorized();
        $this->withToken('token-invalido')->getJson('/api/estudiantes')->assertUnauthorized();
    }

    public function test_estudiantes_read_scope_allows_reading_but_returns_403_for_writing(): void
    {
        $student = Estudiante::factory()->create();
        Passport::actingAs(User::factory()->create(), ['estudiantes:read']);

        $this->getJson('/api/estudiantes')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/estudiantes/'.$student->id)
            ->assertOk()
            ->assertJsonPath('data.id', $student->id);

        $this->postJson('/api/estudiantes', $this->validStudentPayload())
            ->assertForbidden();
    }

    public function test_each_resource_requires_its_corresponding_scope(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, ['materias:read']);
        $this->getJson('/api/materias')->assertOk();
        $this->getJson('/api/matriculas')->assertForbidden();

        Passport::actingAs($user, ['matriculas:read']);
        $this->getJson('/api/matriculas')->assertOk();
        $this->getJson('/api/materias')->assertForbidden();
    }

    public function test_me_returns_authenticated_identity_without_exposing_password(): void
    {
        $user = User::factory()->create();
        Passport::actingAs($user);

        $this->getJson('/api/me')
            ->assertOk()
            ->assertExactJson([
                'message' => 'Identidad consultada correctamente.',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ]);
    }

    private function validStudentPayload(): array
    {
        return [
            'nombre' => 'Ana',
            'apellidos' => 'Mora Vega',
            'correo' => 'ana.mora@example.test',
            'identificacion' => 'EST-9001',
            'fecha_nacimiento' => '2001-05-20',
        ];
    }
}
