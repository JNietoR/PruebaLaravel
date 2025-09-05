@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Detalles del Cliente</h1>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $cliente->id }}</td>
        </tr>
        <tr>
            <th>DNI</th>
            <td>{{ $cliente->dni }}</td>
        </tr>
        <tr>
            <th>Nombre</th>
            <td>{{ $cliente->nombre }}</td>
        </tr>
        <tr>
            <th>Apellidos</th>
            <td>{{ $cliente->apellidos }}</td>
        </tr>
        <tr>
            <th>Teléfono</th>
            <td>{{ $cliente->telefono ?? '-' }}</td>
        </tr>
        <tr>
            <th>Correo</th>
            <td>{{ $cliente->correo ?? '-' }}</td>
        </tr>
        <tr>
            <th>Provincia</th>
            <td>{{ $cliente->provincia ? $cliente->provincia->nombre : '-' }}</td>
        </tr>
        <tr>
            <th>Creado</th>
            <td>{{ $cliente->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <th>Actualizado</th>
            <td>{{ $cliente->updated_at->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
