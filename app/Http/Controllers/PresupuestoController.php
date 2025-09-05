<?php

namespace App\Http\Controllers;

use App\Http\Requests\PresupuestoRequest;
use App\Models\Cliente;
use App\Models\Presupuesto;
use Illuminate\Http\Request;

class PresupuestoController extends Controller
{
    /**
     * Listar presupuestos
     */
    public function index()
    {
        $presupuestos = Presupuesto::with('cliente.provincia')->get();

        return view('presupuestos.index', compact('presupuestos'));
    }

    /**
     * Formulario para crear presupuesto
     */
    public function crear()
    {
        $clientes = Cliente::with('provincia')->get();
        return view('presupuestos.crear', compact('clientes'));
    }

    /**
     * Guardar nuevo presupuesto
     */
    public function guardar(PresupuestoRequest $request)
    {
        $presupuesto = new Presupuesto($request->validated());
        $presupuesto->generarCodigo(); // Generar código antes de guardar
        $presupuesto->save();

        return redirect()->route('presupuestos.index')
            ->with('success', 'Presupuesto creado correctamente.');
    }

    /**
     * Formulario para editar presupuesto
     */
    public function editar($id)
    {
        $presupuesto = Presupuesto::findOrFail($id);
        $clientes = Cliente::with('provincia')->get();

        return view('presupuestos.editar', compact('presupuesto', 'clientes'));
    }

    /**
     * Actualizar presupuesto
     */
    public function actualizar(PresupuestoRequest $request, $id)
    {
        $presupuesto = Presupuesto::findOrFail($id);
        $presupuesto->update($request->validated());

        return redirect()->route('presupuestos.index')
            ->with('success', 'Presupuesto actualizado correctamente.');
    }

    /**
     * Eliminar presupuesto
     */
    public function eliminar($id)
    {
        $presupuesto = Presupuesto::findOrFail($id);
        $presupuesto->delete();

        return redirect()->route('presupuestos.index')
            ->with('success', 'Presupuesto eliminado correctamente.');
    }

    /**
     * Mostrar detalles de un presupuesto
     */
    public function mostrar($id)
    {
        $presupuesto = Presupuesto::with('cliente.provincia')->findOrFail($id);
        return view('presupuestos.mostrar', compact('presupuesto'));
    }
}
