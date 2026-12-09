<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrdenReparacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehiculo_id' => ['required', 'integer', Rule::exists('vehiculos', 'id')],
            'tecnico_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'falla_reportada' => ['required', 'string', 'min:5'],
            'diagnostico' => ['nullable', 'string'],
            'costo_mano_obra' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'vehiculo_id.required' => 'Debes seleccionar el vehículo que ingresa al taller.',
            'vehiculo_id.exists' => 'El vehículo seleccionado no existe.',
            'tecnico_id.exists' => 'El técnico seleccionado no es válido.',
            'falla_reportada.required' => 'Debes describir la falla reportada por el cliente.',
            'falla_reportada.min' => 'Describe la falla con al menos 5 caracteres.',
            'costo_mano_obra.numeric' => 'El costo de mano de obra debe ser un número válido.',
            'costo_mano_obra.min' => 'El costo de mano de obra no puede ser negativo.',
        ];
    }
}