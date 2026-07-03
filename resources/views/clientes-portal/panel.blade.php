@extends('clientes-portal.plantilla')

@section('titulo', 'Resumen')
@section('subtitulo', 'Bienvenido, ' . $cliente->nombre)

@section('acciones')
    <a href="{{ route('clientes-portal.comprar') }}" class="btn btn-primary"><x-icono n="venta" /> Comprar ahora</a>
@endsection

@section('contenido')
    <div class="stat-strip">
        <div class="stat-seg stat-verde">
            <div class="label"><x-icono n="moneda" />Saldo débito (tu dinero)</div>
            <div class="value">${{ number_format($cliente->saldo, 2) }}</div>
        </div>
        <div class="stat-seg stat-azul">
            <div class="label"><x-icono n="tarjeta" />Tarjeta de crédito</div>
            <div class="value" style="font-size:18px;">{{ $cliente->tarjeta_credito_activa ? 'Activa' : 'Inactiva' }}</div>
        </div>
        <div class="stat-seg {{ $cliente->credito_usado > 0 ? 'stat-rojo' : 'stat-amber' }}">
            <div class="label"><x-icono n="tarjeta" />Crédito usado (deuda)</div>
            <div class="value">${{ number_format($cliente->credito_usado, 2) }}</div>
        </div>
        <div class="stat-seg stat-verde">
            <div class="label"><x-icono n="check" />Crédito disponible</div>
            <div class="value">${{ number_format($cliente->creditoDisponible(), 2) }}</div>
        </div>
    </div>

    @if ($cliente->tarjeta_credito_activa && $cliente->credito_usado > 0)
        <div class="card card-pad mt">
            <h3 class="section-title"><x-icono n="tarjeta" />Pagar mi tarjeta de crédito</h3>
            <p style="color:var(--texto-suave);margin:0 0 14px;font-size:13.5px;">
                Abona a tu tarjeta usando tu saldo de débito. Debes
                <b>${{ number_format($cliente->credito_usado, 2) }}</b> y tienes
                <b>${{ number_format($cliente->saldo, 2) }}</b> de saldo.
            </p>
            @php $maxAbono = min((float) $cliente->saldo, (float) $cliente->credito_usado); @endphp
            @if ($maxAbono > 0)
                <div class="flex gap" style="align-items:flex-end;flex-wrap:wrap;">
                    <form method="POST" action="{{ route('clientes-portal.pagar-credito') }}" class="flex gap" style="align-items:flex-end;flex-wrap:wrap;margin:0;">
                        @csrf
                        <div class="field" style="margin:0;">
                            <label for="monto">Monto a abonar ($)</label>
                            <input type="number" step="0.01" min="0.01"
                                   max="{{ number_format($maxAbono, 2, '.', '') }}"
                                   id="monto" name="monto" required
                                   style="padding:10px 13px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);font-size:14.5px;">
                        </div>
                        <button class="btn btn-primary" type="submit"><x-icono n="moneda" /> Abonar</button>
                    </form>
                    <form method="POST" action="{{ route('clientes-portal.pagar-credito') }}" style="margin:0;">
                        @csrf
                        <input type="hidden" name="pagar_todo" value="1">
                        <button class="btn btn-ghost" type="submit"><x-icono n="check" /> Pagar toda la deuda (${{ number_format($maxAbono, 2) }})</button>
                    </form>
                </div>
            @endif
            @if ($maxAbono < $cliente->credito_usado)
                <p class="hint" style="margin-top:10px;">Tu saldo solo alcanza para abonar ${{ number_format($maxAbono, 2) }} de los ${{ number_format($cliente->credito_usado, 2) }} que debes. Recarga saldo para poder pagar el resto.</p>
            @endif
        </div>
    @endif

    <div class="card card-pad mt">
        <h3 class="section-title"><x-icono n="recibo" />Tus compras recientes</h3>
        @if ($ventas->isEmpty())
            <div class="empty-state"><x-icono n="recibo" />Todavía no tienes compras registradas.</div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Folio</th><th>Fecha</th><th>Pago</th><th class="right">Total</th></tr></thead>
                    <tbody>
                    @foreach ($ventas as $venta)
                        <tr onclick="location='{{ route('clientes-portal.compra.detalle', $venta) }}'" style="cursor:pointer;">
                            <td><b>{{ $venta->folio }}</b></td>
                            <td class="muted">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="pill pill-gris">{{ $venta->metodo_pago }}</span></td>
                            <td class="right"><b>${{ number_format($venta->total, 2) }}</b></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
