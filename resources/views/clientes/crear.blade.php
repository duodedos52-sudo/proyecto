@extends('plantilla')

@section('titulo', 'Agregar cliente')
@section('subtitulo', 'Crea una cuenta de cliente con saldo y crédito')

@section('contenido')
    <div class="card card-pad" style="max-width:680px;">
        <form method="POST" action="{{ route('clientes.guardar') }}">
            @csrf
            @include('clientes._formulario')
            <div class="flex gap mt" style="justify-content:flex-end;">
                <a href="{{ route('clientes.indice') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar cliente</button>
            </div>
        </form>
    </div>
@endsection
