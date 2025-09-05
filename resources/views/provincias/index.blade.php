@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Listado de Provincias</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('provincias.crear') }}" class="btn btn-primary mb-3">Nueva Provincia</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($provincias as $provincia)
                <tr>
                    <td>{{ $provincia->id }}</td>
                    <td>{{ $provincia->nombre }}</td>
                    <td>
                        <a href="{{ route('provincias.mostrar', $provincia->id) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('provincias.editar', $provincia->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('provincias.eliminar', $provincia->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar provincia?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No hay provincias</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
