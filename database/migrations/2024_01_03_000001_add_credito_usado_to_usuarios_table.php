<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Crédito ya gastado en la tarjeta (deuda). Es un área SEPARADA del saldo
            // de débito: al comprar a crédito sube esto, no baja el saldo.
            $table->decimal('credito_usado', 10, 2)->default(0)->after('limite_credito');
        });

        // Migra datos antiguos: si el saldo quedó en negativo (modelo anterior donde
        // el crédito comía el saldo), lo convertimos en crédito usado y dejamos el
        // débito en 0. Así las dos áreas quedan separadas correctamente.
        DB::statement('UPDATE usuarios SET credito_usado = -saldo, saldo = 0 WHERE saldo < 0');
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn('credito_usado');
        });
    }
};
