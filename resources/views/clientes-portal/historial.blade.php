@extends('clientes-portal.plantilla')

@section('titulo', 'Mis compras')
@section('subtitulo', 'Historial completo de tus ventas')

@section('acciones')
    <a href="{{ route('clientes-portal.comprar') }}" class="btn btn-primary"><x-icono n="venta" /> Comprar</a>
@endsection

@section('contenido')
    <div class="card">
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
            <div class="card-pad">{{ $ventas->links() }}</div>
        @endif
    </div>
@endsection
