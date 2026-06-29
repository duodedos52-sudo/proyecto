@extends('layouts.app')

@section('title', 'Editar producto')
@section('subtitle', $product->name)

@section('content')
    <div class="card card-pad" style="max-width:760px;">
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('products._form')
            <div class="flex gap mt" style="justify-content:flex-end;">
                <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
@endsection
