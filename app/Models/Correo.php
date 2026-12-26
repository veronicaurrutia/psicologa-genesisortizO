<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tipo', 'para', 'asunto', 'cuerpo', 'estado', 'error', 'enviado_en'])]
class Correo extends Model
{
    public const TIPOS = ['aviso' => 'Aviso a Génesis', 'respuesta' => 'Respuesta'];

    public const ESTADOS = ['pendiente' => 'Pendiente', 'enviado' => 'Enviado', 'fallido' => 'No se pudo enviar'];

    protected $attributes = ['estado' => 'pendiente'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['cuerpo' => 'encrypted', 'enviado_en' => 'datetime'];
    }

    /** @return BelongsTo<Mensaje, $this> */
    public function mensaje(): BelongsTo
    {
        return $this->belongsTo(Mensaje::class);
    }
}
