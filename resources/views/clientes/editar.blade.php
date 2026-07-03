@extends('plantilla')

@section('titulo', 'Editar cliente')
@section('subtitulo', $cliente->nombre)

@section('contenido')
    <div class="card card-pad" style="max-width:680px;">
        <div class="alert alert-success" style="margin-bottom:20px;">
            <x-icono n="moneda" /> Saldo actual: <b>${{ number_format($cliente->saldo, 2) }}</b>
            &nbsp;·&nbsp; Disponible: <b>${{ number_format($cliente->creditoDisponible(), 2) }}</b>
        </div>
        <form method="POST" action="{{ route('clientes.actualizar', $cliente) }}">
            @csrf @method('PUT')
            @include('clientes._formulario')
            <div class="flex gap mt" style="justify-content:flex-end;">
                <a href="{{ route('clientes.indice') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
@endsection
