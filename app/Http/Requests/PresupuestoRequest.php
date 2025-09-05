<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PresupuestoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        return [
            'fecha' => 'required|date',
            'titulo' => 'required|string|max:255',
            'estado' => 'required|in:Pendiente,Aceptado,Denegado',
            'total' => 'nullable|numeric|min:0',
            'cliente_id' => 'nullable|exists:clientes,id',
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'La fecha no es válida.',
            'titulo.required' => 'El título es obligatorio.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser: Pendiente, Aceptado o Denegado.',
            'total.numeric' => 'El total debe ser un número.',
            'cliente_id.exists' => 'El cliente seleccionado no existe.',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function attributes(): array
    {
        return [
            'fecha' => 'fecha',
            'titulo' => 'título',
            'estado' => 'estado',
            'total' => 'total',
            'cliente_id' => 'cliente'
        ];
    }
}
