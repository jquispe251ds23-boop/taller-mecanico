<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateVehiculoRequest extends StoreVehiculoRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['placa'] = [
            'required',
            'string',
            'max:10',
            'regex:/^[A-Z0-9-]+$/',
            Rule::unique('vehiculos', 'placa')->ignore($this->route('vehiculo')),
        ];

        return $rules;
    }
}