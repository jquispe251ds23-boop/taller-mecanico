<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateClienteRequest extends StoreClienteRequest
{
    public function rules(): array
    {
        return [
            'dni' => [
                'required',
                'digits:8',
                Rule::unique('clientes', 'dni')->ignore($this->route('cliente')),
            ],
            'nombres' => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'telefono' => ['nullable', 'digits:9', 'starts_with:9'],
            'direccion' => ['nullable', 'string', 'max:150'],
        ];
    }
}