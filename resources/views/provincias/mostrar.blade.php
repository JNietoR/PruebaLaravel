@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Detalles de la Provincia</h1>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $provincia->id }}</td>
        </tr>
        <tr>
            <th>Nombre</th>
            <td>{{ $provincia->nombre }}</td>
        </tr>
        <tr>
            <th>Creada</th>
            <td>{{ $provincia->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <th>Última modificación</th>
            <td>{{ $provincia->updated_at->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <a href="{{ route('provincias.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
