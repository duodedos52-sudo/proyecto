@extends('plantilla')

@section('titulo', 'Editar producto')
@section('subtitulo', $producto->nombre)

@section('contenido')
    <div class="card card-pad" style="max-width:760px;">
        <form method="POST" action="{{ route('productos.actualizar', $producto) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('productos._formulario')
            <div class="flex gap mt" style="justify-content:flex-end;">
                <a href="{{ route('productos.indice') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
@endsection
