<?php

namespace App\Http\Requests;

use App\Models\OrdenReparacion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrdenReparacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tecnico_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'estado' => ['required', Rule::in(array_keys(OrdenReparacion::ESTADOS))],
            'falla_reportada' => ['required', 'string', 'min:5'],
            'diagnostico' => ['nullable', 'string'],
            'trabajos_realizados' => ['nullable', 'string'],
            'costo_mano_obra' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'tecnico_id.exists' => 'El técnico seleccionado no es válido.',
            'estado.required' => 'Debes seleccionar el estado de la orden.',
            'estado.in' => 'El estado seleccionado no es válido.',
            'falla_reportada.required' => 'La falla reportada es obligatoria.',
            'falla_reportada.min' => 'Describe la falla con al menos 5 caracteres.',
            'costo_mano_obra.required' => 'El costo de mano de obra es obligatorio (usa 0 si aún no aplica).',
            'costo_mano_obra.numeric' => 'El costo de mano de obra debe ser un número válido.',
            'costo_mano_obra.min' => 'El costo de mano de obra no puede ser negativo.',
        ];
    }
}