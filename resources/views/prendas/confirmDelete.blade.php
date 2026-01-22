@extends('layout')

@section('content')
    <h1>¿Borrar prenda?</h1>
    <p>¿Estás seguro de que quieres borrar <strong>{{ $prenda->nombre }}</strong>?</p>
    <form action="{{ route('prendas.destroy', $prenda->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Sí, borrar</button>
        <a href="{{ route('prendas.index') }}">Cancelar</a>
    </form>
@endsection