@extends('plantilla')

@section('titulo', 'Venta ' . $venta->folio)
@section('subtitulo', $venta->created_at->format('d/m/Y H:i'))

@section('acciones')
    <a href="{{ route('ventas.nueva') }}" class="btn btn-primary"><x-icono n="venta" /> Nueva venta</a>
@endsection

@section('contenido')
    <div class="card ticket">
        <div class="head">
            <div class="flex gap" style="justify-content:center;margin-bottom:8px;">
                <span class="logo" style="width:22px;height:22px;background:var(--azul);clip-path:polygon(0 0,100% 0,100% 60%,60% 100%,0 100%);"></span>
                <span style="font-weight:800;text-transform:uppercase;letter-spacing:.05em;font-size:14px;">POS Extra</span>
            </div>
            <div class="muted" style="font-size:12.5px;">Comprobante de venta</div>
            <h2 style="margin:6px 0 0;">{{ $venta->folio }}</h2>
        </div>
        <div class="rows">
            <div class="r"><span class="muted">Cliente</span><span>{{ $venta->cliente ?: 'Público general' }}</span></div>
            <div class="r"><span class="muted">Vendedor</span><span>{{ $venta->usuario->nombre ?? '—' }}</span></div>
            <div class="r"><span class="muted">Pago</span><span>{{ $venta->metodo_pago }}</span></div>
            <div class="r"><span class="muted">Fecha</span><span>{{ $venta->created_at->format('d/m/Y H:i') }}</span></div>

            <div style="border-top:1px dashed var(--borde-fuerte);margin:12px 0;"></div>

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
            <div class="r" style="font-size:19px;font-weight:800;margin-top:8px;font-family:Consolas,monospace;">
                <span>Total</span><span>${{ number_format($venta->total, 2) }}</span>
            </div>
        </div>
    </div>

    <div class="flex gap mt" style="justify-content:center;">
        <a href="{{ route('ventas.historial') }}" class="btn btn-ghost"><x-icono n="flecha-izq" /> Ver historial</a>
        <button onclick="window.print()" class="btn btn-ghost"><x-icono n="imprimir" /> Imprimir</button>
    </div>
@endsection
