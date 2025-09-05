<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use App\Models\Provincia;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Mostrar listado de clientes
     */
    public function index()
    {
        $clientes = Cliente::with('provincia')->get();
        return view('clientes.index', compact('clientes'));
    }

    /**
     * Mostrar formulario para crear nuevo cliente
     */
    public function crear()
    {
        $provincias = Provincia::all();
        return view('clientes.crear', compact('provincias'));
    }

    /**
     * Guardar nuevo cliente
     */
    public function guardar(ClienteRequest $request)
    {
        Cliente::create($request->validated());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado exitosamente.');
    }

    /**
     * Mostrar detalles de un cliente
     */
    public function mostrar($id)
    {
        $cliente = Cliente::with('provincia')->findOrFail($id);
        return view('clientes.mostrar', compact('cliente'));
    }

    /**
     * Mostrar formulario para editar cliente
     */
    public function editar($id)
    {
        $cliente = Cliente::findOrFail($id);
        $provincias = Provincia::all();
        return view('clientes.editar', compact('cliente', 'provincias'));
    }

    /**
     * Actualizar cliente
     */
    public function actualizar(ClienteRequest $request, $id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->validated());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado.');
    }

    /**
     * Eliminar cliente
     */
    public function eliminar($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado.');
    }
}
