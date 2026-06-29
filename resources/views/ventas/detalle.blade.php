@extends('plantilla')

@section('titulo', 'Venta ' . $venta->folio)
@section('subtitulo', $venta->created_at->format('d/m/Y H:i'))

@section('acciones')
    <a href="{{ route('ventas.nueva') }}" class="btn btn-primary">🛒 Nueva venta</a>
@endsection

@section('contenido')
    <div class="card ticket">
        <div class="head">
            <div class="brand" style="justify-content:center;padding:0 0 8px;">
                <span class="logo">◧</span><span>POS Extra</span>
            </div>
            <div class="muted" style="font-size:13px;">Comprobante de venta</div>
            <h2 style="margin:6px 0 0;">{{ $venta->folio }}</h2>
        </div>
        <div class="rows">
            <div class="r"><span class="muted">Cliente</span><span>{{ $venta->cliente ?: 'Público general' }}</span></div>
            <div class="r"><span class="muted">Vendedor</span><span>{{ $venta->usuario->nombre ?? '—' }}</span></div>
            <div class="r"><span class="muted">Pago</span><span>{{ $venta->metodo_pago }}</span></div>
            <div class="r"><span class="muted">Fecha</span><span>{{ $venta->created_at->format('d/m/Y H:i') }}</span></div>

            <div style="border-top:1px dashed var(--line-strong);margin:12px 0;"></div>

            @foreach ($venta->detalles as $detalle)
                <div class="r">
                    <span>{{ $detalle->cantidad }} × {{ $detalle->nombre_producto }}</span>
                    <span>${{ number_format($detalle->subtotal, 2) }}</span>
                </div>
            @endforeach
        </div>
        <div class="foot">
            <div class="r"><span class="muted">Subtotal</span><span>${{ number_format($venta->subtotal, 2) }}</span></div>
            <div class="r"><span class="muted">IVA (16%)</span><span>${{ number_format($venta->impuesto, 2) }}</span></div>
            <div class="r" style="font-size:20px;font-weight:700;margin-top:8px;">
                <span>Total</span><span>${{ number_format($venta->total, 2) }}</span>
            </div>
        </div>
    </div>

    <div class="flex gap mt" style="justify-content:center;">
        <a href="{{ route('ventas.historial') }}" class="btn btn-ghost">← Ver historial</a>
        <button onclick="window.print()" class="btn btn-ghost">🖨️ Imprimir</button>
    </div>
@endsection
