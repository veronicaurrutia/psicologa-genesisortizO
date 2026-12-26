<?php

namespace App\Enums;

enum Rol: string
{
    case Administradora = 'administradora';
    case Psicologa = 'psicologa';

    public function nombre(): string
    {
        return match ($this) {
            self::Administradora => 'Administradora',
            self::Psicologa => 'Psicóloga',
        };
    }

    public function permisos(): string
    {
        return match ($this) {
            self::Administradora => 'Crea cuentas y asigna roles. No ve los mensajes.',
            self::Psicologa => 'Ve, responde y borra los mensajes.',
        };
    }
}
