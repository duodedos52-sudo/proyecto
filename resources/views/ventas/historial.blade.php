@extends('plantilla')

@section('titulo', 'Historial de ventas')
@section('subtitulo', 'Todas las ventas registradas')

@section('acciones')
    <div class="flex gap">
        <a href="{{ route('ventas.exportar', ['rango' => $rango]) }}" class="btn btn-ghost"><x-icono n="descargar" /> Exportar Excel</a>
        <button onclick="window.print()" class="btn btn-ghost"><x-icono n="imprimir" /> Imprimir</button>
        <a href="{{ route('ventas.nueva') }}" class="btn btn-primary"><x-icono n="venta" /> Nueva venta</a>
    </div>
@endsection

@section('contenido')
    <div class="flex gap" style="margin-bottom:18px;">
        @foreach (['todo' => 'Todo', 'hoy' => 'Hoy', 'semana' => 'Esta semana', 'mes' => 'Este mes'] as $clave => $etiqueta)
            <a href="{{ route('ventas.historial', ['rango' => $clave]) }}"
               class="btn {{ $rango == $clave ? 'btn-primary' : 'btn-ghost' }}">{{ $etiqueta }}</a>
        @endforeach
    </div>

    <div class="stat-strip" style="margin-bottom:18px;grid-template-columns:repeat(2,1fr);">
        <div class="stat-seg stat-azul">
            <div class="label"><x-icono n="recibo" />Ventas en este periodo</div>
            <div class="value">{{ $resumen['cantidad'] }}</div>
        </div>
        <div class="stat-seg stat-verde">
            <div class="label"><x-icono n="moneda" />Ingresos en este periodo</div>
            <div class="value">${{ number_format($resumen['ingresos'], 2) }}</div>
        </div>
    </div>

    <div class="card">
        @if ($ventas->isEmpty())
            <div class="empty-state"><x-icono n="recibo" />No hay ventas registradas en este periodo.</div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr><th>Folio</th><th>Cliente</th><th>Vendedor</th><th>Pago</th><th>Fecha</th><th class="right">Total</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($ventas as $venta)
                        <tr onclick="location='{{ route('ventas.detalle', $venta) }}'" style="cursor:pointer;">
                            <td><b>{{ $venta->folio }}</b></td>
                            <td>{{ $venta->cliente ?: 'Público general' }}</td>
                            <td class="muted">{{ $venta->usuario->nombre ?? '—' }}</td>
                            <td><span class="pill pill-gris">{{ $venta->metodo_pago }}</span></td>
                            <td class="muted">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                            <td class="right"><b>${{ number_format($venta->total, 2) }}</b></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-pad">{{ $ventas->links() }}</div>
        @endif
    </div>
@endsection
