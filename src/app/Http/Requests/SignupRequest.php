<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class SignupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El Nombre es obligatorio',
            'email.required' => 'El E-mail es obligaorio',
            'email.email' => 'E-mail no valido',
            'email.unique'=> 'Este correo ya esta registrado',
            'password.required' => 'La Contraseña es obligatoria',
            'password.confirmed' => 'La Contraseña no coinciden',
            'password.min' => 'La Contraseña debe tener al menos :min caracteres',
            'password.mixed' => 'La Contraseña debe tener al menos 1 letra mayuscula y 1 letra minuscula',
            'password.symbols' => 'La Contraseña debe tener al menos 1 coracter especial (@_-$*.)',
            'password.numbers' => 'La Contraseña debe tener al menos 1 numero',
            'password.uncompromised' => 'La Contraseña ha aparecido en filtraciones de datos . Elige una mas segura',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'string', 'email','unique:users,email' ,'max:255'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->symbols()
                    ->numbers()
                    ->uncompromised()
            ],

        ];
    }
}
