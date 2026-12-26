<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('panel:usuario', function () {
    $datos = [
        'name' => $this->ask('Nombre'),
        'email' => $this->ask('Correo para entrar al panel'),
        'password' => $this->secret('Clave (12 letras o más)'),
    ];

    $revision = Validator::make($datos, [
        'name' => ['required', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'password' => ['required', Password::min(12)],
    ], ['required' => 'Falta un dato.', 'email' => 'El correo no es válido.', 'password.min' => 'La clave debe tener 12 letras o más.']);

    if ($revision->fails()) {
        $this->error($revision->errors()->first());

        return 1;
    }

    User::updateOrCreate(['email' => $datos['email']], $datos);
    $this->info('Listo. Ya puedes entrar en '.route('login'));

    return 0;
})->purpose('Crear una cuenta para el panel, o cambiarle la clave');
