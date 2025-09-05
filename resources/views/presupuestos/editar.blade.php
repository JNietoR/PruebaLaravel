@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Editar Presupuesto</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('presupuestos.actualizar', $presupuesto->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="fecha">Fecha</label>
            <input type="date" name="fecha" id="fecha" class="form-control" value="{{ old('fecha', $presupuesto->fecha) }}" required>
        </div>

        <div class="form-group">
            <label for="titulo">Título</label>
            <input type="text" name="titulo" id="titulo" class="form-control" value="{{ old('titulo', $presupuesto->titulo) }}" required>
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select name="estado" id="estado" class="form-control" required>
                <option value="Pendiente" {{ old('estado', $presupuesto->estado) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="Aceptado" {{ old('estado', $presupuesto->estado) == 'Aceptado' ? 'selected' : '' }}>Aceptado</option>
                <option value="Denegado" {{ old('estado', $presupuesto->estado) == 'Denegado' ? 'selected' : '' }}>Denegado</option>
            </select>
        </div>

        <div class="form-group">
            <label for="total">Total</label>
            <input type="number" name="total" id="total" class="form-control" value="{{ old('total', $presupuesto->total) }}" step="0.01">
        </div>

        <div class="form-group">
            <label for="cliente_id">Cliente</label>
            <select name="cliente_id" id="cliente_id" class="form-control">
                <option value="">-- Selecciona un cliente --</option>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ old('cliente_id', $presupuesto->cliente_id) == $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombre }} {{ $cliente->apellidos }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('presupuestos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
