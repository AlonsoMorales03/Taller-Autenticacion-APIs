<?php

namespace Tests\Feature\Api;

use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class AcademicValidationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_write_scope_creates_student_and_returns_201(): void
    {
        Passport::actingAs(User::factory()->create(), ['estudiantes:write']);
        $payload = $this->validPayload();

        $this->postJson('/api/estudiantes', $payload)
            ->assertCreated()
            ->assertJsonPath('data.correo', $payload['correo']);

        $this->assertDatabaseHas('estudiantes', [
            'correo' => $payload['correo'],
            'identificacion' => $payload['identificacion'],
        ]);
    }

    public function test_returns_422_for_missing_required_fields(): void
    {
        Passport::actingAs(User::factory()->create(), ['estudiantes:write']);

        $this->postJson('/api/estudiantes', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'nombre', 'apellidos', 'correo', 'identificacion', 'fecha_nacimiento',
            ])
            ->assertJsonPath('errors.nombre.0', 'El nombre es obligatorio.');
    }

    public function test_returns_422_for_duplicate_email(): void
    {
        $existing = Estudiante::factory()->create();
        Passport::actingAs(User::factory()->create(), ['estudiantes:write']);
        $payload = $this->validPayload();
        $payload['correo'] = $existing->correo;

        $this->postJson('/api/estudiantes', $payload)
            ->assertUnprocessable()
            ->assertJsonPath('errors.correo.0', 'El correo ya esta registrado.');

        $this->assertDatabaseCount('estudiantes', 1);
    }

    public function test_returns_422_for_duplicate_identification(): void
    {
        $existing = Estudiante::factory()->create();
        Passport::actingAs(User::factory()->create(), ['estudiantes:write']);
        $payload = $this->validPayload();
        $payload['identificacion'] = $existing->identificacion;

        $this->postJson('/api/estudiantes', $payload)
            ->assertUnprocessable()
            ->assertJsonPath('errors.identificacion.0', 'La identificacion ya esta registrada.');

        $this->assertDatabaseCount('estudiantes', 1);
    }

    public function test_returns_404_for_unknown_student(): void
    {
        Passport::actingAs(User::factory()->create(), ['estudiantes:read']);

        $this->getJson('/api/estudiantes/999999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Estudiante no encontrado.');
    }

    private function validPayload(): array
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
