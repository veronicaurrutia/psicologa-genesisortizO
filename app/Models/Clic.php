<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** Un toque en un botón de la página. No guarda quién lo hizo. */
#[Fillable(['canal'])]
class Clic extends Model
{
    public const UPDATED_AT = null;

    public const CANALES = ['medilink' => 'Medilink', 'whatsapp' => 'WhatsApp', 'correo' => 'Correo'];
}
