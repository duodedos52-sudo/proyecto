<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $fillable = [
        'folio', 'usuario_id', 'cliente_id', 'cliente', 'subtotal', 'impuesto', 'total', 'metodo_pago',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'impuesto' => 'decimal:2',
        'total'    => 'decimal:2',
    ];

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /** Cuenta de cliente ligada a la venta (distinto de la columna "cliente", que guarda el nombre en texto). */
    public function clienteCuenta()
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }
}
