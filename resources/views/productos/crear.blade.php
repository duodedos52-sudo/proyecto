@extends('plantilla')

@section('titulo', 'Agregar producto')
@section('subtitulo', 'Registra un nuevo artículo en el inventario')

@section('contenido')
    <div class="card card-pad" style="max-width:760px;">
        <form method="POST" action="{{ route('productos.guardar') }}" enctype="multipart/form-data">
            @csrf
            @include('productos._formulario')
            <div class="flex gap mt" style="justify-content:flex-end;">
                <a href="{{ route('productos.indice') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar producto</button>
            </div>
        </form>
    </div>
@endsection
