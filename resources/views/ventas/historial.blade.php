@extends('plantilla')

@section('titulo', 'Historial de ventas')
@section('subtitulo', 'Todas las ventas registradas')

@section('acciones')
    <a href="{{ route('ventas.nueva') }}" class="btn btn-primary">🛒 Nueva venta</a>
@endsection

@section('contenido')
    <div class="card">
        @if ($ventas->isEmpty())
            <div class="empty-state"><div class="e-ic">🧾</div>Todavía no hay ventas registradas.</div>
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
                            <td><span class="pill pill-gray">{{ $venta->metodo_pago }}</span></td>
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
