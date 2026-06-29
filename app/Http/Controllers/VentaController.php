<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    /** Pantalla de punto de venta. */
    public function nueva(Request $solicitud)
    {
        $busqueda = trim((string) $solicitud->get('q'));

        $productos = Producto::where('activo', true)
            ->where('existencias', '>', 0)
            ->when($busqueda, function ($consulta) use ($busqueda) {
                $consulta->where('nombre', 'like', "%{$busqueda}%")
                    ->orWhere('codigo', 'like', "%{$busqueda}%");
            })
            ->orderBy('nombre')
            ->get();

        return view('ventas.nueva', compact('productos', 'busqueda'));
    }

    /** Historial de ventas. */
    public function historial()
    {
        $ventas = Venta::with('usuario')->latest()->paginate(12);
        return view('ventas.historial', compact('ventas'));
    }

    /** Detalle / ticket de una venta. */
    public function detalle(Venta $venta)
    {
        $venta->load('detalles', 'usuario');
        return view('ventas.detalle', compact('venta'));
    }

    /** Registra la venta (confirmada desde la ventana modal). */
    public function guardar(Request $solicitud)
    {
        $datos = $solicitud->validate([
            'cliente'         => ['nullable', 'string', 'max:150'],
            'metodo_pago'     => ['required', 'string', 'in:Efectivo,Tarjeta,Transferencia'],
            'articulos'       => ['required', 'array', 'min:1'],
            'articulos.*.id'  => ['required', 'exists:productos,id'],
            'articulos.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [
            'articulos.required' => 'Agrega al menos un producto a la venta.',
        ]);

        try {
            $venta = DB::transaction(function () use ($datos) {
                $subtotal = 0;
                $lineas   = [];

                foreach ($datos['articulos'] as $articulo) {
                    /** @var Producto $producto */
                    $producto = Producto::lockForUpdate()->findOrFail($articulo['id']);

                    if ($producto->existencias < $articulo['cantidad']) {
                        throw new \RuntimeException("Existencias insuficientes para «{$producto->nombre}». Disponible: {$producto->existencias}.");
                    }

                    $importe = $producto->precio * $articulo['cantidad'];
                    $subtotal += $importe;

                    $lineas[] = [
                        'producto'        => $producto,
                        'cantidad'        => $articulo['cantidad'],
                        'precio_unitario' => $producto->precio,
                        'subtotal'        => $importe,
                    ];
                }

                $impuesto = round($subtotal * 0.16, 2); // IVA 16%
                $total    = $subtotal + $impuesto;

                $venta = Venta::create([
                    'folio'       => 'V-' . str_pad((string) (Venta::max('id') + 1), 6, '0', STR_PAD_LEFT),
                    'usuario_id'  => Auth::id(),
                    'cliente'     => $datos['cliente'] ?? null,
                    'subtotal'    => $subtotal,
                    'impuesto'    => $impuesto,
                    'total'       => $total,
                    'metodo_pago' => $datos['metodo_pago'],
                ]);

                foreach ($lineas as $linea) {
                    DetalleVenta::create([
                        'venta_id'        => $venta->id,
                        'producto_id'     => $linea['producto']->id,
                        'nombre_producto' => $linea['producto']->nombre,
                        'cantidad'        => $linea['cantidad'],
                        'precio_unitario' => $linea['precio_unitario'],
                        'subtotal'        => $linea['subtotal'],
                    ]);

                    // Descuenta existencias automáticamente
                    $linea['producto']->decrement('existencias', $linea['cantidad']);
                }

                return $venta;
            });
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('ventas.detalle', $venta)
            ->with('exito', "Venta {$venta->folio} registrada correctamente.");
    }
}
