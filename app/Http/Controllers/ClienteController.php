<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /** Lista de cuentas de cliente (con buscador). */
    public function indice(Request $solicitud)
    {
        $busqueda = trim((string) $solicitud->get('q'));

        $clientes = Usuario::where('rol', 'cliente')
            ->when($busqueda, function ($consulta) use ($busqueda) {
                $consulta->where(function ($q) use ($busqueda) {
                    $q->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('telefono', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();

        return view('clientes.lista', compact('clientes', 'busqueda'));
    }

    /** Búsqueda en vivo (JSON) para el selector del punto de venta. */
    public function buscarJson(Request $solicitud)
    {
        $busqueda = trim((string) $solicitud->get('q'));

        $clientes = Usuario::where('rol', 'cliente')
            ->when($busqueda, function ($consulta) use ($busqueda) {
                $consulta->where('nombre', 'like', "%{$busqueda}%");
            })
            ->orderBy('nombre')
            ->limit(8)
            ->get()
            ->map(fn (Usuario $c) => [
                'id'                  => $c->id,
                'nombre'              => $c->nombre,
                'saldo'               => (float) $c->saldo,
                'limite_credito'      => (float) $c->limite_credito,
                'credito_disponible'  => $c->creditoDisponible(),
            ]);

        return response()->json($clientes);
    }

    public function crear()
    {
        return view('clientes.crear');
    }

    public function guardar(Request $solicitud)
    {
        $datos = $this->validarCliente($solicitud);
        $datos['rol']   = 'cliente';
        $datos['saldo'] = 0;

        Usuario::create($datos);

        return redirect()
            ->route('clientes.indice')
            ->with('exito', 'Cliente registrado correctamente.');
    }

    public function editar(Usuario $cliente)
    {
        abort_unless($cliente->esCliente(), 404);
        return view('clientes.editar', compact('cliente'));
    }

    public function actualizar(Request $solicitud, Usuario $cliente)
    {
        abort_unless($cliente->esCliente(), 404);

        $datos = $this->validarCliente($solicitud);
        $cliente->update($datos);

        return redirect()
            ->route('clientes.indice')
            ->with('exito', 'Cliente actualizado correctamente.');
    }

    public function eliminar(Usuario $cliente)
    {
        abort_unless($cliente->esCliente(), 404);

        $cliente->delete();

        return redirect()
            ->route('clientes.indice')
            ->with('exito', 'Cliente eliminado.');
    }

    /** Recarga puntos (pesos) al saldo de un solo cliente. */
    public function recargar(Request $solicitud, Usuario $cliente)
    {
        abort_unless($cliente->esCliente(), 404);

        $datos = $solicitud->validate([
            'monto' => ['required', 'numeric', 'min:1'],
        ], [
            'monto.required' => 'Indica cuánto quieres recargar.',
            'monto.min'      => 'El monto debe ser mayor a cero.',
        ]);

        $cliente->increment('saldo', $datos['monto']);

        return redirect()
            ->route('clientes.indice')
            ->with('exito', "Se agregaron \${$datos['monto']} al saldo de {$cliente->nombre}.");
    }

    /** El administrador recarga el mismo monto a TODOS los clientes de un solo golpe. */
    public function recargarTodos(Request $solicitud)
    {
        $datos = $solicitud->validate([
            'monto' => ['required', 'numeric', 'min:1'],
        ], [
            'monto.required' => 'Indica cuánto quieres recargar.',
            'monto.min'      => 'El monto debe ser mayor a cero.',
        ]);

        $consulta = Usuario::where('rol', 'cliente');
        $total    = $consulta->count();
        $consulta->increment('saldo', $datos['monto']);

        return redirect()
            ->route('clientes.indice')
            ->with('exito', "Se agregaron \${$datos['monto']} de saldo a los {$total} clientes registrados.");
    }

    private function validarCliente(Request $solicitud): array
    {
        $nivelesValidos = implode(',', Usuario::NIVELES_CREDITO);

        $datos = $solicitud->validate([
            'nombre'                 => ['required', 'string', 'max:150'],
            'telefono'               => ['nullable', 'string', 'max:30'],
            'tarjeta_credito_activa' => ['nullable', 'boolean'],
            'limite_credito'         => ['nullable', "in:{$nivelesValidos}"],
        ], [
            'nombre.required'      => 'El nombre es obligatorio.',
            'limite_credito.in'    => 'Elige uno de los niveles de crédito disponibles.',
        ]);

        // Solo el administrador activa la tarjeta de crédito; si está apagada, no hay límite.
        $activa = $solicitud->boolean('tarjeta_credito_activa');
        $datos['tarjeta_credito_activa'] = $activa;
        $datos['limite_credito'] = $activa ? ($datos['limite_credito'] ?? Usuario::NIVELES_CREDITO[0]) : 0;

        return $datos;
    }
}
