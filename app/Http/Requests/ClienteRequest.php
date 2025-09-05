<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
{
    /**
     * Autorizar request
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación
     */
    public function rules(): array
    {
        $clienteId = $this->route('id'); // Para excluir el mismo cliente al actualizar

        return [
            'dni' => 'required|string|max:20|unique:clientes,dni,' . $clienteId,
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:255',
            'provincia_id' => 'nullable|exists:provincias,id',
        ];
    }

    /**
     * Mensajes personalizados
     */
    public function messages(): array
    {
        return [
            'dni.required' => 'El DNI es obligatorio.',
            'dni.unique' => 'Ya existe un cliente con este DNI.',
            'nombre.required' => 'El nombre es obligatorio.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'correo.email' => 'El correo debe ser válido.',
            'provincia_id.exists' => 'La provincia seleccionada no es válida.',
        ];
    }

    /**
     * Nombres personalizados de atributos
     */
    public function attributes(): array
    {
        return [
            'dni' => 'DNI',
            'nombre' => 'nombre',
            'apellidos' => 'apellidos',
            'telefono' => 'teléfono',
            'correo' => 'correo electrónico',
            'provincia_id' => 'provincia'
        ];
    }
}
