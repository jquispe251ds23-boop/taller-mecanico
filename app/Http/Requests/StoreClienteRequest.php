<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dni' => ['required', 'digits:8', 'unique:clientes,dni'],
            'nombres' => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'telefono' => ['nullable', 'digits:9', 'starts_with:9'],
            'direccion' => ['nullable', 'string', 'max:150'],

            // Datos opcionales del vehículo inicial al registrar cliente nuevo (RN01)
            'placa' => ['nullable', 'string', 'max:10', 'unique:vehiculos,placa'],
            'marca' => ['required_with:placa', 'nullable', 'string', 'max:50'],
            'modelo' => ['required_with:placa', 'nullable', 'string', 'max:50'],
            'anio' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'color' => ['nullable', 'string', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'required_with' => 'El campo :attribute es obligatorio cuando ingresas una placa.',
            'max' => 'El campo :attribute admite hasta :max caracteres.',
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique' => 'Ya existe un cliente con este DNI.',
            'telefono.digits' => 'El celular debe tener 9 dígitos.',
            'telefono.starts_with' => 'El celular debe empezar con 9.',
            'placa.unique' => 'Esta placa ya está registrada en el taller.',
            'anio.integer' => 'El año debe ser un número válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'dni' => 'DNI',
            'telefono' => 'celular',
            'direccion' => 'dirección',
            'anio' => 'año',
        ];
    }
}