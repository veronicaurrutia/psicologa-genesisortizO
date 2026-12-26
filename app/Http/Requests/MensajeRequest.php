<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MensajeRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'string', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\s-]{8,}$/'],
            'mensaje' => ['required', 'string', 'max:2000'],
            'acepta' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe tu nombre.',
            'nombre.max' => 'El nombre es muy largo.',
            'correo.required' => 'Escribe tu correo para poder responderte.',
            'correo.email' => 'Revisa tu correo. Debe ser como nombre@gmail.com.',
            'correo.max' => 'El correo es muy largo.',
            'telefono.regex' => 'Revisa tu teléfono. Debe ser como +56 9 1234 5678.',
            'telefono.max' => 'El teléfono es muy largo.',
            'mensaje.required' => 'Escribe tu mensaje.',
            'mensaje.max' => 'El mensaje es muy largo. Puedes usar hasta 2.000 letras.',
            'acepta.accepted' => 'Marca esta casilla para poder enviar tu mensaje.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('inicio').'#escribir';
    }
}
