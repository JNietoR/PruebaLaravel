<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('presupuestos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique(); 
            $table->date('fecha');
            $table->string('titulo');
            $table->enum('estado', ['Pendiente', 'Aceptado', 'Denegado']);
            $table->decimal('total', 10, 2)->nullable();
            $table->unsignedBigInteger('cliente_id')->nullable();
            $table->timestamps();

            // Relación con clientes
            $table->foreign('cliente_id')
                  ->references('id')
                  ->on('clientes')
                  ->onDelete('set null'); // si se borra cliente, presupuesto queda sin cliente
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presupuestos');
    }
};
