<table class="table table-bordered">
    <tr>
        <th>Código</th>
        <td>{{ $presupuesto->codigo }}</td>
    </tr>
    <tr>
        <th>Título</th>
        <td>{{ $presupuesto->titulo }}</td>
    </tr>
    <tr>
        <th>Fecha</th>
        <td>{{ $presupuesto->fecha }}</td>
    </tr>
    <tr>
        <th>Estado</th>
        <td>{{ $presupuesto->estado }}</td>
    </tr>
    <tr>
        <th>Total</th>
        <td>{{ $presupuesto->total ?? '-' }}</td>
    </tr>
    <tr>
        <th>Cliente</th>
        <td>{{ $presupuesto->cliente ? $presupuesto->cliente->nombre . ' ' . $presupuesto->cliente->apellidos : '-' }}</td>
    </tr>
    <tr>
        <th>Provincia</th>
        <td>{{ $presupuesto->cliente && $presupuesto->cliente->provincia ? $presupuesto->cliente->provincia->nombre : '-' }}</td>
    </tr>
</table>
