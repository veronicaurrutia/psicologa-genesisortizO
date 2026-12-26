<?php

use App\Enums\Rol;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

use function Laravel\Prompts\error;
use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

Artisan::command('panel:usuario', function () {
    $nombre = text('Nombre', required: 'Escribe un nombre.');
    $correo = text('Correo para entrar', required: 'Escribe un correo.',
        validate: fn (string $valor) => filter_var($valor, FILTER_VALIDATE_EMAIL) ? null : 'El correo no es válido.');

    $rol = select('Rol', collect(Rol::cases())->mapWithKeys(fn (Rol $rol) => [$rol->value => "{$rol->nombre()}: {$rol->permisos()}"])->all());

    while (true) {
        $clave = password('Clave (12 letras o más)', required: 'Escribe una clave.',
            validate: fn (string $valor) => mb_strlen($valor) >= 12 ? null : 'La clave debe tener 12 letras o más.');

        if (password('Repite la clave') === $clave) {
            break;
        }

        error('Las claves no son iguales. Escríbelas de nuevo.');
    }

    User::updateOrCreate(['email' => $correo], ['name' => $nombre, 'rol' => $rol, 'password' => $clave]);
    $this->info('Listo. Ya puedes entrar en '.route('login'));
})->purpose('Crear una cuenta del panel, o cambiarle el rol y la clave');
