<?php

namespace App\Http\Requests;

use App\Enums\Rol;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UsuarioRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        $usuario = $this->route('usuario');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($usuario)],
            'rol' => ['required', Rule::enum(Rol::class)],
            'password' => [$usuario ? 'nullable' : 'required', 'string', Password::min(12), 'max:72'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Escribe el nombre.',
            'email.required' => 'Escribe el correo.',
            'email.email' => 'Revisa el correo. Debe ser como nombre@gmail.com.',
            'email.unique' => 'Ya hay una cuenta con ese correo.',
            'rol' => 'Elige un rol.',
            'password.required' => 'Escribe una clave.',
            'password.min' => 'La clave debe tener 12 letras o más.',
            'password.max' => 'La clave es muy larga.',
        ];
    }
}
