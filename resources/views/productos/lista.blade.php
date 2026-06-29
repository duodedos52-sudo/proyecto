@extends('plantilla')

@section('titulo', 'Productos')
@section('subtitulo', 'Consulta y administra tu inventario')

@section('acciones')
    <a href="{{ route('productos.crear') }}" class="btn btn-primary">＋ Agregar producto</a>
@endsection

@section('contenido')
    <div class="card card-pad" style="margin-bottom:18px;">
        <form method="GET" action="{{ route('productos.indice') }}" class="flex gap">
            <input type="text" name="q" value="{{ $busqueda }}"
                   placeholder="Buscar por nombre o código…"
                   style="flex:1;padding:11px 14px;border:1px solid var(--line-strong);border-radius:12px;font-size:15px;font-family:inherit;">
            <button class="btn btn-primary" type="submit">Buscar</button>
            @if ($busqueda)
                <a href="{{ route('productos.indice') }}" class="btn btn-ghost">Limpiar</a>
            @endif
        </form>
    </div>

    <div class="card">
        @if ($productos->isEmpty())
            <div class="empty-state">
                <div class="e-ic">📦</div>
                {{ $busqueda ? 'No se encontraron productos con esa búsqueda.' : 'Todavía no hay productos. Agrega el primero.' }}
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th></th><th>Producto</th><th>Código</th><th>Categoría</th>
                        <th class="right">Precio</th><th>Existencias</th><th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($productos as $producto)
                        <tr>
                            <td><img src="{{ $producto->url_imagen }}" class="thumb" alt=""></td>
                            <td><b>{{ $producto->nombre }}</b></td>
                            <td class="muted">{{ $producto->codigo }}</td>
                            <td>{{ $producto->categoria->nombre ?? '—' }}</td>
                            <td class="right"><b>${{ number_format($producto->precio, 2) }}</b></td>
                            <td>
                                <span class="pill {{ $producto->existencias == 0 ? 'pill-red' : ($producto->existencias <= 5 ? 'pill-amber' : 'pill-green') }}">
                                    {{ $producto->existencias }} uds
                                </span>
                            </td>
                            <td class="right">
                                <div class="flex gap" style="justify-content:flex-end;">
                                    <a href="{{ route('productos.editar', $producto) }}" class="btn btn-ghost" style="padding:7px 13px;">Editar</a>
                                    <form method="POST" action="{{ route('productos.eliminar', $producto) }}"
                                          onsubmit="return confirm('¿Eliminar «{{ $producto->nombre }}»?');">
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
            <div class="card-pad">{{ $productos->links() }}</div>
        @endif
    </div>
@endsection
