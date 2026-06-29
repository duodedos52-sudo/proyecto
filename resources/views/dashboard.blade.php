@extends('layouts.app')

@section('title', 'Inicio')
@section('subtitle', 'Resumen de tu negocio')

@section('actions')
    <a href="{{ route('sales.create') }}" class="btn btn-primary">🛒 Nueva venta</a>
@endsection

@section('content')
    <div class="grid grid-stats">
        <div class="card stat">
            <div class="ic ic-blue">📦</div>
            <div class="label">Productos registrados</div>
            <div class="value">{{ $stats['products'] }}</div>
        </div>
        <div class="card stat">
            <div class="ic ic-green">💵</div>
            <div class="label">Ingresos de hoy</div>
            <div class="value">${{ number_format($stats['revenue_today'], 2) }}</div>
        </div>
        <div class="card stat">
            <div class="ic ic-amber">🧾</div>
            <div class="label">Ventas de hoy</div>
            <div class="value">{{ $stats['sales_today'] }}</div>
        </div>
        <div class="card stat">
            <div class="ic ic-red">⚠️</div>
            <div class="label">Productos con bajo stock</div>
            <div class="value">{{ $stats['low_stock'] }}</div>
        </div>
    </div>

    <div class="grid grid-2 mt">
        <div class="card card-pad">
            <h3 class="section-title">Ventas recientes</h3>
            @if ($recentSales->isEmpty())
                <div class="empty-state"><div class="e-ic">🧾</div>Aún no hay ventas registradas.</div>
            @else
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>Folio</th><th>Vendedor</th><th>Fecha</th><th class="right">Total</th></tr></thead>
                        <tbody>
                        @foreach ($recentSales as $sale)
                            <tr onclick="location='{{ route('sales.show', $sale) }}'" style="cursor:pointer;">
                                <td><b>{{ $sale->folio }}</b></td>
                                <td>{{ $sale->user->name ?? '—' }}</td>
                                <td class="muted">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                <td class="right"><b>${{ number_format($sale->total, 2) }}</b></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card card-pad">
            <h3 class="section-title">Bajo inventario</h3>
            @if ($lowStock->isEmpty())
                <div class="empty-state"><div class="e-ic">✅</div>Todo el inventario está en buen nivel.</div>
            @else
                @foreach ($lowStock as $product)
                    <div class="flex between" style="padding:10px 0;border-bottom:1px solid var(--line);">
                        <div class="flex gap">
                            <img src="{{ $product->image_url }}" class="thumb" alt="">
                            <div>
                                <b style="font-size:14px;">{{ $product->name }}</b><br>
                                <span class="muted" style="font-size:12.5px;">{{ $product->code }}</span>
                            </div>
                        </div>
                        <span class="pill {{ $product->stock == 0 ? 'pill-red' : 'pill-amber' }}">{{ $product->stock }} uds</span>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
