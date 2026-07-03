@extends('plantilla')

@section('titulo', 'Productos')
@section('subtitulo', 'Consulta y administra tu inventario')

@section('acciones')
    <a href="{{ route('productos.crear') }}" class="btn btn-primary"><x-icono n="mas" /> Agregar producto</a>
@endsection

@section('contenido')
    <div class="card card-pad" style="margin-bottom:18px;">
        <form method="GET" action="{{ route('productos.indice') }}" class="flex gap" style="flex-wrap:wrap;">
            <input type="text" name="q" value="{{ $busqueda }}"
                   placeholder="Buscar por nombre o código…"
                   style="flex:1;min-width:200px;padding:10px 13px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);font-size:14.5px;font-family:inherit;">

            <select name="categoria_id" style="padding:10px 13px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);font-family:inherit;">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $cat)
                    <option value="{{ $cat->id }}" @selected($categoriaId == $cat->id)>{{ $cat->nombre }}</option>
                @endforeach
            </select>

            <select name="orden" style="padding:10px 13px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);font-family:inherit;">
                <option value="recientes"  @selected($orden == 'recientes')>Más recientes</option>
                <option value="nombre"     @selected($orden == 'nombre')>Nombre (A-Z)</option>
                <option value="precio_asc" @selected($orden == 'precio_asc')>Precio: menor a mayor</option>
                <option value="precio_desc" @selected($orden == 'precio_desc')>Precio: mayor a menor</option>
            </select>

            <button class="btn btn-primary" type="submit"><x-icono n="filtro" /> Filtrar</button>
            @if ($busqueda || $categoriaId)
                <a href="{{ route('productos.indice') }}" class="btn btn-ghost">Limpiar</a>
            @endif
        </form>
    </div>

    <div class="card">
        @if ($productos->isEmpty())
            <div class="empty-state">
                <x-icono n="paquete" />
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
                                <span class="pill {{ $producto->existencias == 0 ? 'pill-rojo' : ($producto->existencias <= 5 ? 'pill-amber' : 'pill-verde') }}">
                                    {{ $producto->existencias }} uds
                                </span>
                            </td>
                            <td class="right">
                                <div class="flex gap" style="justify-content:flex-end;">
                                    <a href="{{ route('productos.editar', $producto) }}" class="btn btn-ghost" style="padding:6px 12px;"><x-icono n="editar" /> Editar</a>
                                    <form method="POST" action="{{ route('productos.eliminar', $producto) }}"
                                          onsubmit="return confirm('¿Eliminar «{{ $producto->nombre }}»?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger" style="padding:6px 12px;" type="submit"><x-icono n="borrar" /> Eliminar</button>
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
