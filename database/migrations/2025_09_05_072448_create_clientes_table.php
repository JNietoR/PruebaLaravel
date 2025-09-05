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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('dni', 20)->unique();
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('telefono')->nullable();
            $table->string('correo')->nullable();
            $table->unsignedBigInteger('provincia_id')->nullable();
            $table->timestamps();

            // Relación con provincias
            $table->foreign('provincia_id')
                ->references('id')
                ->on('provincias')
                ->onDelete('set null'); // si se borra provincia, cliente queda sin provincia, asi no se elminina el cliente
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
