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
        'contrasena',
    ];

    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    protected $casts = [
        'email_verificado_en' => 'datetime',
    ];

    /** Indica a Laravel que la contraseña vive en la columna "contrasena". */
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'usuario_id');
    }
}
