<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provincia extends Model
{
    //recuerdo que aqui vosotros guardabais la tabla en una variable antes de usarla
    protected $table = 'provincias';
    protected $fillable = ['nombre'];

      /**
     * Relación con Clientes
     */
        public function clientes()
    {
        return $this->hasMany(Cliente::class);
    }

}
