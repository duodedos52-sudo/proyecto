<?php

namespace App\Http\Controllers;

use App\Mail\TicketVentaMail;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PortalClienteController extends Controller
{
    public function panel()
    {
        $cliente = Auth::user();
        $ventas  = $cliente->compras()->latest()->take(8)->get();

        return view('clientes-portal.panel', compact('cliente', 'ventas'));
    }

    public function historial()
    {
        $cliente = Auth::user();
        $ventas  = $cliente->compras()->latest()->paginate(12);

        return view('clientes-portal.historial', compact('cliente', 'ventas'));
    }

    /** Catálogo de autoservicio: el cliente compra usando su propio saldo/crédito. */
    public function comprar(Request $solicitud)
    {
        $cliente  = Auth::user();
        $busqueda = trim((string) $solicitud->get('q'));

        $productos = Producto::where('activo', true)
            ->where('existencias', '>', 0)
            ->when($busqueda, function ($consulta) use ($busqueda) {
                $consulta->where(function ($q) use ($busqueda) {
                    $q->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('codigo', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->get();

        return view('clientes-portal.comprar', compact('productos', 'busqueda', 'cliente'));
    }

    /** Confirma la compra hecha por el propio cliente (siempre pagada con su saldo/crédito). */
    public function confirmarCompra(Request $solicitud)
    {
        $cliente = Auth::user();

        $datos = $solicitud->validate([
            'metodo'               => ['required', 'in:Débito,Crédito'],
            'articulos'            => ['required', 'array', 'min:1'],
            'articulos.*.id'       => ['required', 'exists:productos,id'],
            'articulos.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [
            'articulos.required' => 'Agrega al menos un producto a tu compra.',
            'metodo.required'    => 'Elige cómo quieres pagar.',
            'metodo.in'          => 'Método de pago no válido.',
        ]);

        try {
            $venta = DB::transaction(function () use ($datos, $cliente) {
                $clienteBloqueado = Usuario::lockForUpdate()->findOrFail($cliente->id);

                $subtotal = 0;
                $lineas   = [];

                foreach ($datos['articulos'] as $articulo) {
                    /** @var Producto $producto */
                    $producto = Producto::lockForUpdate()->findOrFail($articulo['id']);

                    if ($producto->existencias < $articulo['cantidad']) {
                        throw new \RuntimeException("Existencias insuficientes para «{$producto->nombre}». Disponible: {$producto->existencias}.");
                    }

                    $importe   = $producto->precio * $articulo['cantidad'];
                    $subtotal += $importe;

                    $lineas[] = [
                        'producto'        => $producto,
                        'cantidad'        => $articulo['cantidad'],
                        'precio_unitario' => $producto->precio,
                        'subtotal'        => $importe,
                    ];
                }

                $impuesto = round($subtotal * 0.16, 2);
                $total    = $subtotal + $impuesto;

                if ($datos['metodo'] === 'Débito') {
                    // Débito: gasta su dinero propio (saldo). No toca el crédito.
                    if (! $clienteBloqueado->puedeUsarDebito($total)) {
                        $saldo = number_format($clienteBloqueado->saldo, 2);
                        throw new \RuntimeException("Tu saldo de débito (\${$saldo}) no alcanza para el total. Elige crédito o recarga saldo.");
                    }
                } else {
                    // Crédito: usa la línea de crédito (área separada). No toca el saldo de débito.
                    if (! $clienteBloqueado->tarjeta_credito_activa) {
                        throw new \RuntimeException('No tienes una tarjeta de crédito activa. Pide al administrador que la active.');
                    }
                    if (! $clienteBloqueado->puedeUsarCredito($total)) {
                        $disponible = number_format($clienteBloqueado->creditoDisponible(), 2);
                        throw new \RuntimeException("Crédito insuficiente para esta compra. Disponible: \${$disponible}.");
                    }
                }

                // El folio definitivo sale del id real de la venta: así dos compras
                // simultáneas nunca chocan por el mismo folio.
                $venta = Venta::create([
                    'folio'       => 'TMP-' . bin2hex(random_bytes(6)),
                    'usuario_id'  => Usuario::autoservicioId(),
                    'cliente_id'  => $clienteBloqueado->id,
                    'cliente'     => $clienteBloqueado->nombre,
                    'subtotal'    => $subtotal,
                    'impuesto'    => $impuesto,
                    'total'       => $total,
                    'metodo_pago' => $datos['metodo'],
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

                    $linea['producto']->decrement('existencias', $linea['cantidad']);
                }

                // Débito baja el saldo; crédito sube la deuda (crédito usado). Áreas separadas.
                if ($datos['metodo'] === 'Débito') {
                    $clienteBloqueado->decrement('saldo', $total);
                } else {
                    $clienteBloqueado->increment('credito_usado', $total);
                }

                return $venta;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'No se pudo registrar tu compra. Intenta de nuevo.')->withInput();
        }

        if ($cliente->email) {
            dispatch(function () use ($cliente, $venta) {
                try {
                    Mail::to($cliente->email)->send(new TicketVentaMail($venta));
                } catch (\Throwable $e) {
                    // El correo es un extra: si falla, la compra ya quedó registrada.
                }
            })->afterResponse();
        }

        return redirect()
            ->route('clientes-portal.compra.detalle', $venta)
            ->with('exito', "Tu compra {$venta->folio} se registró correctamente.");
    }

    /** Paga (abona) la tarjeta de crédito usando el dinero de débito (como en el banco). */
    public function pagarCredito(Request $solicitud)
    {
        $cliente = Auth::user();

        // "pagar_todo" abona el máximo posible (el menor entre la deuda y el saldo).
        if ($solicitud->boolean('pagar_todo')) {
            $solicitud->merge([
                'monto' => min((float) $cliente->credito_usado, (float) $cliente->saldo),
            ]);
        }

        $datos = $solicitud->validate([
            'monto' => ['required', 'numeric', 'min:0.01'],
        ], [
            'monto.required' => 'Indica cuánto quieres abonar a tu tarjeta.',
            'monto.min'      => 'El monto debe ser mayor a cero.',
        ]);

        try {
            DB::transaction(function () use ($datos, $cliente) {
                $c     = Usuario::lockForUpdate()->findOrFail($cliente->id);
                $monto = round((float) $datos['monto'], 2);

                if ((float) $c->credito_usado <= 0) {
                    throw new \RuntimeException('No tienes deuda de crédito por pagar.');
                }
                if ($monto > (float) $c->credito_usado) {
                    $deuda = number_format($c->credito_usado, 2);
                    throw new \RuntimeException("Tu deuda es de \${$deuda}. No puedes abonar más que eso.");
                }
                if ($monto > (float) $c->saldo) {
                    $saldo = number_format($c->saldo, 2);
                    throw new \RuntimeException("Tu saldo de débito (\${$saldo}) no alcanza para abonar ese monto.");
                }

                $c->decrement('saldo', $monto);
                $c->decrement('credito_usado', $monto);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'No se pudo aplicar el abono. Intenta de nuevo.');
        }

        return back()->with('exito', 'Abono aplicado a tu tarjeta de crédito.');
    }

    /** Ticket de una compra propia (no puede ver compras de otros clientes). */
    public function detalleCompra(Venta $venta)
    {
        $cliente = Auth::user();

        if ($venta->cliente_id !== $cliente->id) {
            abort(403);
        }

        $venta->load('detalles');

        return view('clientes-portal.detalle-compra', compact('venta'));
    }
}
