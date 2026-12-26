<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('rol'));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->string('rol', 20)->default('psicologa')->after('email'));
    }
};
