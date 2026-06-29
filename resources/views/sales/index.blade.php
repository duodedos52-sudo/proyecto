@extends('layouts.app')

@section('title', 'Historial de ventas')
@section('subtitle', 'Todas las ventas registradas')

@section('actions')
    <a href="{{ route('sales.create') }}" class="btn btn-primary">🛒 Nueva venta</a>
@endsection

@section('content')
    <div class="card">
        @if ($sales->isEmpty())
            <div class="empty-state"><div class="e-ic">🧾</div>Todavía no hay ventas registradas.</div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr><th>Folio</th><th>Cliente</th><th>Vendedor</th><th>Pago</th><th>Fecha</th><th class="right">Total</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($sales as $sale)
                        <tr onclick="location='{{ route('sales.show', $sale) }}'" style="cursor:pointer;">
                            <td><b>{{ $sale->folio }}</b></td>
                            <td>{{ $sale->customer ?: 'Público general' }}</td>
                            <td class="muted">{{ $sale->user->name ?? '—' }}</td>
                            <td><span class="pill pill-gray">{{ $sale->payment_method }}</span></td>
                            <td class="muted">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                            <td class="right"><b>${{ number_format($sale->total, 2) }}</b></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-pad">{{ $sales->links() }}</div>
        @endif
    </div>
@endsection
