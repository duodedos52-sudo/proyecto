<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'precio', 'existencias', 'imagen', 'categoria_id', 'activo',
    ];

    protected $casts = [
        'precio'      => 'decimal:2',
        'existencias' => 'integer',
        'activo'      => 'boolean',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'producto_id');
    }

    /** URL pública de la imagen (o un marcador si no tiene). */
    public function getUrlImagenAttribute(): string
    {
        if ($this->imagen && file_exists(public_path($this->imagen))) {
            return asset($this->imagen);
        }
        return asset('img/marcador.svg');
    }
}
