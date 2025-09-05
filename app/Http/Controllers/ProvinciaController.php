<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Provincia;
use App\Http\Requests\ProvinciaRequest;

class ProvinciaController extends Controller
{
    /**
     * Mostrar listado de provincias
     */
    public function index()
    {
        $provincias = Provincia::all();
        return view('provincias.index', compact('provincias'));
    }

    /**
     * Mostrar formulario para crear nueva provincia
     */
    public function crear()
    {
        return view('provincias.crear');
    }

    /**
     * Guardar nueva provincia 
     */
    public function guardar(ProvinciaRequest $request)
    {
        Provincia::create($request->validated());

        return redirect()->route('provincias.index')
            ->with('success', 'Provincia creada exitosamente.');
    }

    /**
     * Mostrar detalles de una provincia 
     */
    public function mostrar($id)
    {
        $provincia = Provincia::findOrFail($id);
        return view('provincias.mostrar', compact('provincia'));
    }

    /**
     * Mostrar formulario para editar provincia
     */
    public function editar($id)
    {
        $provincia = Provincia::findOrFail($id);
        return view('provincias.editar', compact('provincia'));
    }

    /**
     * Actualizar provincia 
     */
    public function actualizar(ProvinciaRequest $request, $id)
    {
        $provincia = Provincia::findOrFail($id);
        $provincia->update($request->validated());

        return redirect()->route('provincias.index')
            ->with('success', 'Provincia actualizada');
    }

    /**
     * Eliminar provincia 
     */
    public function eliminar($id)
    {
        $provincia = Provincia::findOrFail($id);
        $provincia->delete();

        return redirect()->route('provincias.index')
            ->with('success', 'Provincia eliminada');
    }
}