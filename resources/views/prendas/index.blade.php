@extends('layout')

@section('content')
    <h1>Listado de Prendas</h1>
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
        @foreach ($prendas as $prenda)
            <tr>
                <td><a href="{{ route('prendas.show', $prenda->id) }}">{{ $prenda->nombre }}</a></td>
                <td>{{ $prenda->precio }}</td>
                <td>
                    <a href="{{ route('prendas.edit', $prenda->id) }}">Modificar</a>
                    <a href="{{ route('prendas.confirmDelete', $prenda->id) }}">Borrar</a>
                </td>
            </tr>
        @endforeach
    </table>
@endsection