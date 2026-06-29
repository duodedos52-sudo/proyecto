<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Support\Carbon;

class PanelController extends Controller
{
    public function indice()
    {
        $hoy = Carbon::today();

        $estadisticas = [
            'productos'       => Producto::count(),
            'pocas_existencias' => Producto::where('existencias', '<=', 5)->count(),
            'ventas_hoy'      => Venta::whereDate('created_at', $hoy)->count(),
            'ingresos_hoy'    => Venta::whereDate('created_at', $hoy)->sum('total'),
        ];

        $ventasRecientes = Venta::with('usuario')->latest()->take(6)->get();
        $bajoInventario  = Producto::where('existencias', '<=', 5)->orderBy('existencias')->take(6)->get();

        return view('panel', compact('estadisticas', 'ventasRecientes', 'bajoInventario'));
    }
}
