@extends('plantilla')

@section('titulo', 'Editar usuario')
@section('subtitulo', $usuario->nombre)

@section('contenido')
    <div class="card card-pad" style="max-width:640px;">
        <form method="POST" action="{{ route('usuarios.actualizar', $usuario) }}">
            @csrf @method('PUT')
            @include('usuarios._formulario')
            <div class="flex gap mt" style="justify-content:flex-end;">
                <a href="{{ route('usuarios.indice') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
@endsection
