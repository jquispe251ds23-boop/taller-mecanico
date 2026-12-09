<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMovimientoInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tipo' => ['required', Rule::in(['entrada', 'salida'])],
            'cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
            'motivo' => ['required', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'tipo.required' => 'Debes seleccionar el tipo de movimiento (entrada o salida).',
            'tipo.in' => 'El tipo de movimiento seleccionado no es válido.',
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser al menos 1 unidad.',
            'motivo.required' => 'Debes indicar el motivo del movimiento.',
            'motivo.max' => 'El motivo no puede superar los 150 caracteres.',
        ];
    }
}