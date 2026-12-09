<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVehiculoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('placa')) {
            $this->merge([
                'placa' => strtoupper(trim((string) $this->input('placa'))),
            ]);
        }
    }

    public function rules(): array
    {
        $anioMaximo = (int) date('Y') + 1;

        return [
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'placa' => [
                'required',
                'string',
                'max:10',
                'regex:/^[A-Z0-9-]+$/',
                Rule::unique('vehiculos', 'placa'),
            ],
            'marca' => ['required', 'string', 'max:50'],
            'modelo' => ['required', 'string', 'max:50'],
            'anio' => ['nullable', 'integer', 'min:1950', "max:{$anioMaximo}"],
            'color' => ['nullable', 'string', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Debes seleccionar un propietario para el vehículo.',
            'cliente_id.exists' => 'El cliente seleccionado no es válido.',
            'placa.required' => 'La placa del vehículo es obligatoria.',
            'placa.max' => 'La placa no puede tener más de 10 caracteres.',
            'placa.regex' => 'La placa solo puede contener letras, números y guiones (ej. ABC-123).',
            'placa.unique' => 'Ya existe un vehículo registrado con esa placa.',
            'marca.required' => 'La marca del vehículo es obligatoria.',
            'modelo.required' => 'El modelo del vehículo es obligatorio.',
            'anio.integer' => 'El año debe ser un número entero.',
            'anio.min' => 'El año no puede ser anterior a 1950.',
            'anio.max' => 'El año ingresado no es válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'cliente_id' => 'propietario',
            'placa' => 'placa',
            'marca' => 'marca',
            'modelo' => 'modelo',
            'anio' => 'año',
            'color' => 'color',
        ];
    }
}