@extends('layouts.app')

@section('title', 'Agregar producto')
@section('subtitle', 'Registra un nuevo artículo en el inventario')

@section('content')
    <div class="card card-pad" style="max-width:760px;">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            @include('products._form')
            <div class="flex gap mt" style="justify-content:flex-end;">
                <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar producto</button>
            </div>
        </form>
    </div>
@endsection
