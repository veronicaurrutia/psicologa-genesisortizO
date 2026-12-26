<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensajes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('correo')->index();
            $table->string('telefono', 30)->nullable();
            $table->text('mensaje'); // cifrado
            $table->text('nota')->nullable(); // cifrada, solo la ve Genesis
            $table->string('estado', 20)->default('nuevo')->index();
            $table->timestamp('acepto_privacidad_en');
            $table->timestamps();
        });

        Schema::create('correos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mensaje_id')->constrained('mensajes')->cascadeOnDelete();
            $table->string('tipo', 20);
            $table->string('para');
            $table->string('asunto', 150);
            $table->text('cuerpo'); // cifrado
            $table->string('estado', 20)->default('pendiente')->index();
            $table->text('error')->nullable();
            $table->timestamp('enviado_en')->nullable();
            $table->timestamps();
        });

        Schema::create('clics', function (Blueprint $table) {
            $table->id();
            $table->string('canal', 20);
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clics');
        Schema::dropIfExists('correos');
        Schema::dropIfExists('mensajes');
    }
};
