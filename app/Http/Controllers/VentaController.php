<?php

namespace App\Http\Controllers;

use App\Mail\TicketVentaMail;
use App\Models\Usuario;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class VentaController extends Controller
{
    /** Pantalla de punto de venta. */
    public function nueva(Request $solicitud)
    {
        $busqueda = trim((string) $solicitud->get('q'));

        $productos = Producto::where('activo', true)
            ->where('existencias', '>', 0)
            ->when($busqueda, function ($consulta) use ($busqueda) {
                // Agrupado para que el "o" no anule los filtros de activo/existencias.
                $consulta->where(function ($q) use ($busqueda) {
                    $q->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('codigo', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->get();

        return view('ventas.nueva', compact('productos', 'busqueda'));
    }

    /** Historial de ventas, con filtro por rango de fecha y resumen. */
    public function historial(Request $solicitud)
    {
        $rango = $solicitud->get('rango', 'todo');

        $consulta = Venta::with('usuario')->when($rango !== 'todo', fn ($c) => $this->aplicarRango($c, $rango));

        $totales = (clone $consulta)->selectRaw('COUNT(*) as cantidad, COALESCE(SUM(total), 0) as ingresos')->first();
        $resumen = [
            'cantidad' => (int) $totales->cantidad,
            'ingresos' => (float) $totales->ingresos,
        ];

        $ventas = $consulta->latest()->paginate(12)->withQueryString();

        return view('ventas.historial', compact('ventas', 'rango', 'resumen'));
    }

    /** Exporta el historial filtrado a un archivo CSV (se abre directo en Excel). */
    public function exportar(Request $solicitud)
    {
        $rango = $solicitud->get('rango', 'todo');

        $ventas = Venta::with('usuario')
            ->when($rango !== 'todo', fn ($c) => $this->aplicarRango($c, $rango))
            ->latest()
            ->get();

        $nombreArchivo = 'ventas_' . $rango . '_' . now()->format('Y-m-d_His') . '.csv';

        $callback = function () use ($ventas) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF"); // BOM para que Excel respete los acentos (UTF-8)
            fputcsv($salida, ['Folio', 'Fecha', 'Cliente', 'Vendedor', 'Metodo de pago', 'Subtotal', 'IVA', 'Total']);

            foreach ($ventas as $venta) {
                fputcsv($salida, [
                    $venta->folio,
                    $venta->created_at->format('d/m/Y H:i'),
                    $venta->cliente ?: 'Publico general',
                    $venta->usuario->nombre ?? '—',
                    $venta->metodo_pago,
                    number_format($venta->subtotal, 2, '.', ''),
                    number_format($venta->impuesto, 2, '.', ''),
                    number_format($venta->total, 2, '.', ''),
                ]);
            }

            fclose($salida);
        };

        return response()->streamDownload($callback, $nombreArchivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function aplicarRango($consulta, string $rango)
    {
        return match ($rango) {
            'hoy'    => $consulta->whereDate('created_at', now()->toDateString()),
            'semana' => $consulta->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'mes'    => $consulta->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month),
            default  => $consulta,
        };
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
            'cliente'              => ['nullable', 'string', 'max:150'],
            'metodo_pago'          => ['required', 'string', 'in:Efectivo,Tarjeta,Transferencia,Saldo'],
            'cliente_id'           => ['nullable', 'exists:usuarios,id'],
            'cliente_nuevo_nombre' => ['nullable', 'string', 'max:150'],
            'cliente_nuevo_telefono' => ['nullable', 'string', 'max:30'],
            'cliente_nuevo_deposito' => ['nullable', 'numeric', 'min:0'],
            'articulos'            => ['required', 'array', 'min:1'],
            'articulos.*.id'       => ['required', 'exists:productos,id'],
            'articulos.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [
            'articulos.required' => 'Agrega al menos un producto a la venta.',
        ]);

        if ($datos['metodo_pago'] === 'Saldo' && empty($datos['cliente_id']) && empty($datos['cliente_nuevo_nombre'])) {
            return back()->with('error', 'Para pagar con saldo, elige un cliente o registra uno nuevo.')->withInput();
        }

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

                $cliente   = null;
                $nombreCliente = $datos['cliente'] ?? null;

                if ($datos['metodo_pago'] === 'Saldo') {
                    if (! empty($datos['cliente_id'])) {
                        $cliente = Usuario::where('rol', 'cliente')->lockForUpdate()->findOrFail($datos['cliente_id']);
                    } else {
                        // Cliente nuevo registrado por el cajero (sin cuenta propia):
                        // abre su cuenta con el depósito que entrega en caja y sin
                        // tarjeta de crédito hasta que el administrador la active.
                        $cliente = Usuario::create([
                            'nombre'                 => $datos['cliente_nuevo_nombre'],
                            'telefono'               => $datos['cliente_nuevo_telefono'] ?? null,
                            'rol'                    => 'cliente',
                            'limite_credito'         => 0,
                            'tarjeta_credito_activa' => false,
                            'saldo'                  => round((float) ($datos['cliente_nuevo_deposito'] ?? 0), 2),
                        ]);
                        $cliente = Usuario::lockForUpdate()->findOrFail($cliente->id);
                    }

                    if (! $cliente->puedeUsarDebito($total)) {
                        $saldo = number_format($cliente->saldo, 2);
                        throw new \RuntimeException("El saldo de «{$cliente->nombre}» (\${$saldo}) no alcanza. Recarga saldo o cobra con otro método.");
                    }

                    $nombreCliente = $cliente->nombre;
                }

                // El folio definitivo sale del id real de la venta: así dos ventas
                // simultáneas nunca chocan por el mismo folio.
                $venta = Venta::create([
                    'folio'       => 'TMP-' . bin2hex(random_bytes(6)),
                    'usuario_id'  => Auth::id(),
                    'cliente_id'  => $cliente?->id,
                    'cliente'     => $nombreCliente,
                    'subtotal'    => $subtotal,
                    'impuesto'    => $impuesto,
                    'total'       => $total,
                    'metodo_pago' => $datos['metodo_pago'],
                ]);
                $venta->update(['folio' => 'V-' . str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT)]);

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

                if ($cliente) {
                    $cliente->decrement('saldo', $total);
                }

                return $venta;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'No se pudo registrar la venta. Intenta de nuevo.')->withInput();
        }

        $this->enviarTicketPorCorreo($venta);

        return redirect()
            ->route('ventas.detalle', $venta)
            ->with('exito', "Venta {$venta->folio} registrada correctamente.");
    }

    /** Envía el ticket por correo si la venta está ligada a un cliente con cuenta. No interrumpe la venta si falla. */
    private function enviarTicketPorCorreo(Venta $venta): void
    {
        if (! $venta->cliente_id) {
            return;
        }

        $cliente = Usuario::find($venta->cliente_id);

        if ($cliente && $cliente->email) {
            // Se envía DESPUÉS de responder al navegador: el SMTP de Gmail tarda
            // varios segundos y no debe hacer esperar al cajero para ver el ticket.
            dispatch(function () use ($cliente, $venta) {
                try {
                    Mail::to($cliente->email)->send(new TicketVentaMail($venta));
                } catch (\Throwable $e) {
                    // El correo es un extra: si falla el envío, la venta ya quedó registrada.
                }
            })->afterResponse();
        }
    }
}
