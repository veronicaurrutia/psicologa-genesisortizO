<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mensajes', fn (Blueprint $table) => $table->dropColumn('acepto_privacidad_en'));
    }

    public function down(): void
    {
        Schema::table('mensajes', fn (Blueprint $table) => $table->timestamp('acepto_privacidad_en')->nullable());
    }
};
