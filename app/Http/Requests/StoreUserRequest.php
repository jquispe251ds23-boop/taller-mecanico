<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // El control de permisos por rol llegará en la Guía 05
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'especialidad' => ['required', Rule::in(User::ESPECIALIDADES)],
            'telefono' => ['nullable', 'digits:9', 'starts_with:9'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute admite hasta :max caracteres.',
            'email' => 'Ingrese un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'especialidad.in' => 'Seleccione una especialidad válida de la lista.',
            'telefono.digits' => 'El celular debe tener exactamente 9 dígitos.',
            'telefono.starts_with' => 'El celular debe empezar con 9.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre completo',
            'email' => 'correo electrónico',
            'especialidad' => 'especialidad',
            'telefono' => 'celular',
            'password' => 'contraseña',
        ];
    }
}