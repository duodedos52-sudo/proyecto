@extends('plantilla')

@section('titulo', 'Inicio')
@section('subtitulo', 'Resumen de tu negocio')

@section('acciones')
    <a href="{{ route('ventas.nueva') }}" class="btn btn-primary">🛒 Nueva venta</a>
@endsection

@section('contenido')
    <div class="grid grid-stats">
        <div class="card stat">
            <div class="ic ic-blue">📦</div>
            <div class="label">Productos registrados</div>
            <div class="value">{{ $estadisticas['productos'] }}</div>
        </div>
        <div class="card stat">
            <div class="ic ic-green">💵</div>
            <div class="label">Ingresos de hoy</div>
            <div class="value">${{ number_format($estadisticas['ingresos_hoy'], 2) }}</div>
        </div>
        <div class="card stat">
            <div class="ic ic-amber">🧾</div>
            <div class="label">Ventas de hoy</div>
            <div class="value">{{ $estadisticas['ventas_hoy'] }}</div>
        </div>
        <div class="card stat">
            <div class="ic ic-red">⚠️</div>
            <div class="label">Productos con pocas existencias</div>
            <div class="value">{{ $estadisticas['pocas_existencias'] }}</div>
        </div>
    </div>

    <div class="grid grid-2 mt">
        <div class="card card-pad">
            <h3 class="section-title">Ventas recientes</h3>
            @if ($ventasRecientes->isEmpty())
                <div class="empty-state"><div class="e-ic">🧾</div>Aún no hay ventas registradas.</div>
            @else
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>Folio</th><th>Vendedor</th><th>Fecha</th><th class="right">Total</th></tr></thead>
                        <tbody>
                        @foreach ($ventasRecientes as $venta)
                            <tr onclick="location='{{ route('ventas.detalle', $venta) }}'" style="cursor:pointer;">
                                <td><b>{{ $venta->folio }}</b></td>
                                <td>{{ $venta->usuario->nombre ?? '—' }}</td>
                                <td class="muted">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                                <td class="right"><b>${{ number_format($venta->total, 2) }}</b></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card card-pad">
            <h3 class="section-title">Pocas existencias</h3>
            @if ($bajoInventario->isEmpty())
                <div class="empty-state"><div class="e-ic">✅</div>Todo el inventario está en buen nivel.</div>
            @else
                @foreach ($bajoInventario as $producto)
                    <div class="flex between" style="padding:10px 0;border-bottom:1px solid var(--line);">
                        <div class="flex gap">
                            <img src="{{ $producto->url_imagen }}" class="thumb" alt="">
                            <div>
                                <b style="font-size:14px;">{{ $producto->nombre }}</b><br>
                                <span class="muted" style="font-size:12.5px;">{{ $producto->codigo }}</span>
                            </div>
                        </div>
                        <span class="pill {{ $producto->existencias == 0 ? 'pill-red' : 'pill-amber' }}">{{ $producto->existencias }} uds</span>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
