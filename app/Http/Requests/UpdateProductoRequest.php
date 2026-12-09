<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateProductoRequest extends StoreProductoRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['codigo'] = [
            'required',
            'string',
            'max:20',
            'regex:/^[A-Z0-9-]+$/',
            Rule::unique('productos', 'codigo')->ignore($this->route('producto')),
        ];

        // El stock actual no se sobrescribe al editar ficha; se ajusta vía Kardex
        unset($rules['stock']);

        return $rules;
    }
}