@extends('layout')

@section('content')
    <h1>Nueva Prenda</h1>
    <form action="{{ route('prendas.store') }}" method="POST">
        @csrf
        <p>Nombre: <input type="text" name="nombre" required></p>
        <p>Descripción: <textarea name="description" required></textarea></p>
        <p>Precio: <input type="number" step="0.01" name="precio" required></p>
        <button type="submit">Crear</button>
    </form>
@endsection