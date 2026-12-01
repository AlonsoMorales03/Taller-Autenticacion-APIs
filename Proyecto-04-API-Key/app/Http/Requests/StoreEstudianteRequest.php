<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEstudianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => [
                'required', 'string', 'max:100',
            ],
            'apellidos' => [
                'required', 'string', 'max:150',
            ],
            'correo' => [
                'required', 'email', 'max:255',
                'unique:estudiantes,correo',
            ],
            'identificacion' => [
                'required', 'string', 'max:30',
                'unique:estudiantes,identificacion',
            ],
            'fecha_nacimiento' => [
                'required', 'date', 'before_or_equal:today',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo debe ser valido.',
            'correo.unique' => 'El correo ya esta registrado.',
            'identificacion.required' => 'La identificacion es obligatoria.',
            'identificacion.unique' => 'La identificacion ya esta registrada.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'La fecha debe ser valida.',
            'fecha_nacimiento.before_or_equal' => 'La fecha no puede ser futura.',
        ];
    }
}
