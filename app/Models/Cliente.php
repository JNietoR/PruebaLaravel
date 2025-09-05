<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $fillable = [
        'dni',
        'nombre',
        'apellidos',
        'telefono',
        'correo',
        'provincia_id'
    ];


    /**
     * Relación con Provincia
     */
    public function provincia()
    {
        return $this->belongsTo(Provincia::class);
    }

    /**
     * Relación con Presupuestos
     */
    public function presupuestos()
    {
        return $this->hasMany(Presupuesto::class);
    }
}
