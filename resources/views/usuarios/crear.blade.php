@extends('plantilla')

@section('titulo', 'Agregar usuario')
@section('subtitulo', 'Crea un nuevo acceso para el personal')

@section('contenido')
    <div class="card card-pad" style="max-width:640px;">
        <form method="POST" action="{{ route('usuarios.guardar') }}">
            @csrf
            @include('usuarios._formulario')
            <div class="flex gap mt" style="justify-content:flex-end;">
                <a href="{{ route('usuarios.indice') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar usuario</button>
            </div>
        </form>
    </div>
@endsection
