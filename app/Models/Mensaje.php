<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'correo', 'telefono', 'mensaje', 'nota', 'estado', 'acepto_privacidad_en'])]
class Mensaje extends Model
{
    public const ESTADOS = ['nuevo' => 'Nuevo', 'respondido' => 'Respondido', 'archivado' => 'Archivado'];

    protected $attributes = ['estado' => 'nuevo'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'mensaje' => 'encrypted',
            'nota' => 'encrypted',
            'acepto_privacidad_en' => 'datetime',
        ];
    }

    /** @return HasMany<Correo, $this> */
    public function correos(): HasMany
    {
        return $this->hasMany(Correo::class);
    }
}
