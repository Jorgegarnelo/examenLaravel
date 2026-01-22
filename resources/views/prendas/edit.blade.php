@extends('layout')

@section('content')
    <h1>Editar Prenda</h1>
    <form action="{{ route('prendas.update', $prenda->id) }}" method="POST">
        @csrf
        @method('PUT')
        <p>Nombre: <input type="text" name="nombre" value="{{ $prenda->nombre }}" required></p>
        <p>Descripción: <textarea name="description" required>{{ $prenda->description }}</textarea></p>
        <p>Precio: <input type="number" step="0.01" name="precio" value="{{ $prenda->precio }}" required></p>
        <button type="submit">Actualizar</button>
    </form>
@endsection