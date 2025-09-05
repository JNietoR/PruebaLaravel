<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presupuesto extends Model
{
    protected $table = 'presupuestos';
    protected $fillable = [
        'codigo',
        'fecha',
        'titulo',
        'estado',
        'total',
        'cliente_id'
    ];


    /**
     * Relación con Cliente
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Generar automáticamente el código incremental
     */
    /**
     * Método para generar el código en formato P0001, P0002, etc.
     */
    public function generarCodigo()
    {
        $last = self::latest('id')->first();
        $nextNumber = $last ? ((int) substr($last->codigo, 1)) + 1 : 1;
        $this->codigo = 'P' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
