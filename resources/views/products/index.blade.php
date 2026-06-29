@extends('layouts.app')

@section('title', 'Productos')
@section('subtitle', 'Consulta y administra tu inventario')

@section('actions')
    <a href="{{ route('products.create') }}" class="btn btn-primary">＋ Agregar producto</a>
@endsection

@section('content')
    <div class="card card-pad" style="margin-bottom:18px;">
        <form method="GET" action="{{ route('products.index') }}" class="flex gap">
            <input type="text" name="q" value="{{ $search }}"
                   placeholder="Buscar por nombre o código…"
                   style="flex:1;padding:11px 14px;border:1px solid var(--line-strong);border-radius:12px;font-size:15px;font-family:inherit;">
            <button class="btn btn-primary" type="submit">Buscar</button>
            @if ($search)
                <a href="{{ route('products.index') }}" class="btn btn-ghost">Limpiar</a>
            @endif
        </form>
    </div>

    <div class="card">
        @if ($products->isEmpty())
            <div class="empty-state">
                <div class="e-ic">📦</div>
                {{ $search ? 'No se encontraron productos con esa búsqueda.' : 'Todavía no hay productos. Agrega el primero.' }}
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th></th><th>Producto</th><th>Código</th><th>Categoría</th>
                        <th class="right">Precio</th><th>Stock</th><th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td><img src="{{ $product->image_url }}" class="thumb" alt=""></td>
                            <td><b>{{ $product->name }}</b></td>
                            <td class="muted">{{ $product->code }}</td>
                            <td>{{ $product->category->name ?? '—' }}</td>
                            <td class="right"><b>${{ number_format($product->price, 2) }}</b></td>
                            <td>
                                <span class="pill {{ $product->stock == 0 ? 'pill-red' : ($product->stock <= 5 ? 'pill-amber' : 'pill-green') }}">
                                    {{ $product->stock }} uds
                                </span>
                            </td>
                            <td class="right">
                                <div class="flex gap" style="justify-content:flex-end;">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-ghost" style="padding:7px 13px;">Editar</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                                          onsubmit="return confirm('¿Eliminar «{{ $product->name }}»?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger" style="padding:7px 13px;" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-pad">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
