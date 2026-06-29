@extends('layouts.app')

@section('title', 'Venta ' . $sale->folio)
@section('subtitle', $sale->created_at->format('d/m/Y H:i'))

@section('actions')
    <a href="{{ route('sales.create') }}" class="btn btn-primary">🛒 Nueva venta</a>
@endsection

@section('content')
    <div class="card ticket">
        <div class="head">
            <div class="brand" style="justify-content:center;padding:0 0 8px;">
                <span class="logo">◧</span><span>POS Extra</span>
            </div>
            <div class="muted" style="font-size:13px;">Comprobante de venta</div>
            <h2 style="margin:6px 0 0;">{{ $sale->folio }}</h2>
        </div>
        <div class="rows">
            <div class="r"><span class="muted">Cliente</span><span>{{ $sale->customer ?: 'Público general' }}</span></div>
            <div class="r"><span class="muted">Vendedor</span><span>{{ $sale->user->name ?? '—' }}</span></div>
            <div class="r"><span class="muted">Pago</span><span>{{ $sale->payment_method }}</span></div>
            <div class="r"><span class="muted">Fecha</span><span>{{ $sale->created_at->format('d/m/Y H:i') }}</span></div>

            <div style="border-top:1px dashed var(--line-strong);margin:12px 0;"></div>

            @foreach ($sale->items as $item)
                <div class="r">
                    <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                    <span>${{ number_format($item->subtotal, 2) }}</span>
                </div>
            @endforeach
        </div>
        <div class="foot">
            <div class="r"><span class="muted">Subtotal</span><span>${{ number_format($sale->subtotal, 2) }}</span></div>
            <div class="r"><span class="muted">IVA (16%)</span><span>${{ number_format($sale->tax, 2) }}</span></div>
            <div class="r" style="font-size:20px;font-weight:700;margin-top:8px;">
                <span>Total</span><span>${{ number_format($sale->total, 2) }}</span>
            </div>
        </div>
    </div>

    <div class="flex gap mt" style="justify-content:center;">
        <a href="{{ route('sales.index') }}" class="btn btn-ghost">← Ver historial</a>
        <button onclick="window.print()" class="btn btn-ghost">🖨️ Imprimir</button>
    </div>
@endsection
