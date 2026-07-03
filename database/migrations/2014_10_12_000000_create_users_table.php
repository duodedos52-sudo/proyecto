<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Una sola tabla para todas las cuentas: personal (admin/empleado) y clientes.
     * El "rol" decide qué puede ver y hacer cada cuenta; todos se registran e
     * inician sesión desde las mismas dos páginas.
     */
    public function up()
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            // Nullable: un cajero puede registrar un cliente rápido sin correo (sin acceso al sistema).
            $table->string('email')->nullable()->unique();
            $table->string('telefono')->nullable();
            $table->enum('rol', ['admin', 'empleado', 'cliente'])->default('cliente');
            $table->string('contrasena')->nullable();

            // Verificación de correo (se usa cuando alguien se autorregistra como cliente).
            $table->timestamp('email_verificado_en')->nullable();
            $table->string('codigo_verificacion', 6)->nullable();
            $table->timestamp('codigo_expira_en')->nullable();

            // Saldo y tarjeta de crédito (solo aplican a cuentas de cliente).
            $table->decimal('saldo', 10, 2)->default(0);
            $table->decimal('limite_credito', 10, 2)->default(0);
            $table->boolean('tarjeta_credito_activa')->default(false);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuarios');
    }
};
