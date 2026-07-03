<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->index(['rol', 'nombre']);
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->index(['activo', 'existencias']);
            $table->index('nombre');
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropIndex(['rol', 'nombre']);
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->dropIndex(['activo', 'existencias']);
            $table->dropIndex(['nombre']);
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
    }
};
