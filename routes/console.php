<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

use function Laravel\Prompts\error;
use function Laravel\Prompts\password;

Artisan::command('panel:clave', function () {
    $this->info('Cuenta del panel: '.config('agenda.correo'));

    while (true) {
        $clave = password('Clave (12 letras o más)', required: 'Escribe una clave.',
            validate: fn (string $valor) => mb_strlen($valor) >= 12 ? null : 'La clave debe tener 12 letras o más.');

        if (password('Repite la clave') === $clave) {
            break;
        }

        error('Las claves no son iguales. Escríbelas de nuevo.');
    }

    User::updateOrCreate(['email' => config('agenda.correo')], ['name' => config('agenda.nombre'), 'password' => $clave]);
    $this->info('Listo. Ya puedes entrar en '.route('login'));
})->purpose('Crear la cuenta de Genesis, o cambiarle la clave');
