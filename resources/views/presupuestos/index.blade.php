@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Listado de Presupuestos</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('presupuestos.crear') }}" class="btn btn-primary mb-3">Nuevo Presupuesto</a>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Código</th>
                <th>Cliente</th>
                <th>Provincia</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($presupuestos as $presupuesto)
                <tr>
                    <td>{{ $presupuesto->codigo }}</td>
                    <td>{{ $presupuesto->cliente ? $presupuesto->cliente->nombre . ' ' . $presupuesto->cliente->apellidos : '-' }}</td>
                    <td>{{ $presupuesto->cliente && $presupuesto->cliente->provincia ? $presupuesto->cliente->provincia->nombre : '-' }}</td>
                    <td>{{ $presupuesto->total ?? '-' }}</td>
                    <td>
                        <a href="{{ route('presupuestos.mostrar', $presupuesto->id) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('presupuestos.editar', $presupuesto->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('presupuestos.eliminar', $presupuesto->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar presupuesto?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No hay presupuestos registrados</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
