<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'rol',
        'contrasena',
        'saldo',
        'limite_credito',
        'credito_usado',
        'tarjeta_credito_activa',
    ];

    protected $hidden = [
        'contrasena',
        'remember_token',
        'codigo_verificacion',
    ];

    protected $casts = [
        'email_verificado_en'    => 'datetime',
        'codigo_expira_en'       => 'datetime',
        'saldo'                  => 'decimal:2',
        'limite_credito'         => 'decimal:2',
        'credito_usado'          => 'decimal:2',
        'tarjeta_credito_activa' => 'boolean',
    ];

    /** Niveles de límite de crédito que el administrador puede asignar a un cliente. */
    public const NIVELES_CREDITO = [10000, 20000, 30000, 50000, 100000];

    /** Correo de la cuenta de sistema que registra las compras de autoservicio. */
    public const EMAIL_AUTOSERVICIO = 'autoservicio@pos.com';

    /** ¿Es una cuenta interna del sistema (no editable por el administrador)? */
    public function esCuentaSistema(): bool
    {
        return $this->email === self::EMAIL_AUTOSERVICIO;
    }

    /** Indica a Laravel que la contraseña vive en la columna "contrasena". */
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    /** Ventas que este usuario hizo como cajero (staff). */
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'usuario_id');
    }

    /** Compras hechas a nombre de este usuario cuando actúa como cliente. */
    public function compras()
    {
        return $this->hasMany(Venta::class, 'cliente_id');
    }

    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    public function esStaff(): bool
    {
        return in_array($this->rol, ['admin', 'empleado'], true);
    }

    public function esCliente(): bool
    {
        return $this->rol === 'cliente';
    }

    public function correoVerificado(): bool
    {
        return ! is_null($this->email_verificado_en);
    }

    /** Genera y guarda un código de 6 dígitos válido por 15 minutos. */
    public function generarCodigoVerificacion(): string
    {
        $codigo = (string) random_int(100000, 999999);
        $this->forceFill([
            'codigo_verificacion' => $codigo,
            'codigo_expira_en'    => now()->addMinutes(15),
        ])->save();

        return $codigo;
    }

    public function codigoValido(string $codigo): bool
    {
        return $this->codigo_verificacion === $codigo
            && $this->codigo_expira_en
            && $this->codigo_expira_en->isFuture();
    }

    /** Dinero propio disponible (débito). */
    public function saldoDebito(): float
    {
        return (float) $this->saldo;
    }

    /** Crédito que todavía puede usar en la tarjeta (límite menos lo ya gastado). */
    public function creditoDisponible(): float
    {
        if (! $this->tarjeta_credito_activa) {
            return 0.0;
        }
        return max(0.0, (float) $this->limite_credito - (float) $this->credito_usado);
    }

    /** ¿Puede pagar este monto a crédito? (redondeado a centavos para evitar errores de punto flotante) */
    public function puedeUsarCredito(float $monto): bool
    {
        return $this->tarjeta_credito_activa && round($this->creditoDisponible(), 2) >= round($monto, 2);
    }

    /** ¿Puede pagar este monto con su saldo de débito? (redondeado a centavos) */
    public function puedeUsarDebito(float $monto): bool
    {
        return round($this->saldoDebito(), 2) >= round($monto, 2);
    }

    /** Cuenta de sistema usada para registrar compras de autoservicio (el cliente compra sin cajero). */
    public static function autoservicioId(): int
    {
        return static::firstOrCreate(
            ['email' => self::EMAIL_AUTOSERVICIO],
            ['nombre' => 'Autoservicio (cliente)', 'rol' => 'empleado', 'contrasena' => bin2hex(random_bytes(16))]
        )->id;
    }
}
