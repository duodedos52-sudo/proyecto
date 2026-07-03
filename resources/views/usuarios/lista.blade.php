@extends('plantilla')

@section('titulo', 'Usuarios')
@section('subtitulo', 'Administra el acceso del personal')

@section('acciones')
    <a href="{{ route('usuarios.crear') }}" class="btn btn-primary"><x-icono n="mas" /> Agregar usuario</a>
@endsection

@section('contenido')
    <div class="card">
        @if ($usuarios->isEmpty())
            <div class="empty-state"><x-icono n="usuario" />No hay usuarios registrados.</div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td><b>{{ $usuario->nombre }}</b></td>
                            <td class="muted">{{ $usuario->email }}</td>
                            <td><span class="pill {{ $usuario->esAdmin() ? 'pill-verde' : 'pill-gris' }}">{{ ucfirst($usuario->rol) }}</span></td>
                            <td class="right">
                                <div class="flex gap" style="justify-content:flex-end;">
                                    <a href="{{ route('usuarios.editar', $usuario) }}" class="btn btn-ghost" style="padding:6px 12px;"><x-icono n="editar" /></a>
                                    <form method="POST" action="{{ route('usuarios.eliminar', $usuario) }}"
                                          onsubmit="return confirm('¿Eliminar a «{{ $usuario->nombre }}»?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger" style="padding:6px 12px;" type="submit"><x-icono n="borrar" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-pad">{{ $usuarios->links() }}</div>
        @endif
    </div>
@endsection
