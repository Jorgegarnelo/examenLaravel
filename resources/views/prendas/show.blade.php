@extends('layout')

@section('content')
    <h1>Detalle de la Prenda</h1>
    <ul>
        <li><strong>Nombre:</strong> {{ $prenda->nombre }}</li>
        <li><strong>Descripción:</strong> {{ $prenda->descripcion }}</li>
        <li><strong>Precio:</strong> {{ $prenda->precio }} €</li>
    </ul>
    <a href="{{ route('prendas.index') }}">Volver al listado</a>
@endsection