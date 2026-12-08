<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateUserRequest extends StoreUserRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();
        $id = $this->route('tecnico');

        $reglas['email'] = [
            'required',
            'email',
            'max:100',
            Rule::unique('users', 'email')->ignore($id),
        ];

        $reglas['password'] = ['nullable', 'string', 'min:8', 'confirmed'];

        return $reglas;
    }
}