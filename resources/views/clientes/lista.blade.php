@extends('plantilla')

@section('titulo', 'Clientes')
@section('subtitulo', 'Cuentas con saldo y crédito')

@section('acciones')
    <a href="{{ route('clientes.crear') }}" class="btn btn-primary"><x-icono n="mas" /> Agregar cliente</a>
@endsection

@section('contenido')
    <div class="card card-pad" style="margin-bottom:18px;">
        <div class="flex between gap" style="flex-wrap:wrap;">
            <form method="GET" action="{{ route('clientes.indice') }}" class="flex gap" style="flex:1;min-width:240px;">
                <input type="text" name="q" value="{{ $busqueda }}"
                       placeholder="Buscar por nombre o teléfono…"
                       style="flex:1;padding:10px 13px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);font-size:14.5px;font-family:inherit;">
                <button class="btn btn-ghost" type="submit"><x-icono n="buscar" /> Buscar</button>
            </form>

            <form method="POST" action="{{ route('clientes.recargarTodos') }}" class="flex gap"
                  onsubmit="return confirm('¿Agregar este monto al saldo de TODOS los clientes registrados?');">
                @csrf
                <span class="muted" style="font-size:12.5px;white-space:nowrap;">Recargar a todos:</span>
                <input type="number" step="0.01" min="1" name="monto" value="500" required
                       style="width:100px;padding:9px 11px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);font-family:inherit;">
                <button class="btn btn-ghost" type="submit"><x-icono n="moneda" /> Aplicar</button>
            </form>
        </div>
    </div>

    <div class="card">
        @if ($clientes->isEmpty())
            <div class="empty-state">
                <x-icono n="usuario" />
                {{ $busqueda ? 'No se encontraron clientes con esa búsqueda.' : 'Todavía no hay clientes registrados.' }}
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th>Cliente</th><th>Cuenta</th><th>Tarjeta de crédito</th>
                        <th class="right">Límite</th><th class="right">Saldo</th><th class="right">Disponible</th>
                        <th>Recargar</th><th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($clientes as $cliente)
                        <tr>
                            <td>
                                <b>{{ $cliente->nombre }}</b><br>
                                <span class="muted" style="font-size:11.5px;">{{ $cliente->telefono ?: '—' }}</span>
                            </td>
                            <td>
                                @if ($cliente->email)
                                    <span class="pill {{ $cliente->correoVerificado() ? 'pill-verde' : 'pill-amber' }}">{{ $cliente->correoVerificado() ? 'Con acceso' : 'Sin verificar' }}</span>
                                @else
                                    <span class="pill pill-gris">Sin registro</span>
                                @endif
                            </td>
                            <td><span class="pill {{ $cliente->tarjeta_credito_activa ? 'pill-verde' : 'pill-gris' }}">{{ $cliente->tarjeta_credito_activa ? 'Activa' : 'Inactiva' }}</span></td>
                            <td class="right">${{ number_format($cliente->limite_credito, 2) }}</td>
                            <td class="right">
                                <b style="color:{{ $cliente->saldo < 0 ? 'var(--rojo)' : 'var(--verde)' }};">
                                    ${{ number_format($cliente->saldo, 2) }}
                                </b>
                            </td>
                            <td class="right">${{ number_format($cliente->creditoDisponible(), 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('clientes.recargar', $cliente) }}" class="flex gap">
                                    @csrf
                                    <input type="number" step="0.01" min="1" name="monto" placeholder="$"
                                           style="width:80px;padding:7px 9px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);font-family:inherit;font-size:13px;" required>
                                    <button class="btn btn-ghost" style="padding:7px 10px;" type="submit"><x-icono n="moneda" /></button>
                                </form>
                            </td>
                            <td class="right">
                                <div class="flex gap" style="justify-content:flex-end;">
                                    <a href="{{ route('clientes.editar', $cliente) }}" class="btn btn-ghost" style="padding:6px 12px;"><x-icono n="editar" /></a>
                                    <form method="POST" action="{{ route('clientes.eliminar', $cliente) }}"
                                          onsubmit="return confirm('¿Eliminar a «{{ $cliente->nombre }}»?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger" style="padding:6px 12px;" type="submit"><x-icono n="borrar" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-pad">{{ $clientes->links() }}</div>
        @endif
    </div>
@endsection
