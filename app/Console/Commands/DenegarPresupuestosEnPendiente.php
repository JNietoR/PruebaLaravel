<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Presupuesto;
use Illuminate\Support\Facades\Mail;

class DenegarPresupuestosEnPendiente extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'presupuestos:denegar-en-pendiente';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Marcar como Denegado los presupuestos pendientes con fecha pasada y notificar al cliente';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Obtener presupuestos pendientes cuya fecha ya pasó
        $presupuestos = Presupuesto::where('estado', 'Pendiente')
            ->where('fecha', '<', now())
            ->with('cliente')
            ->get();

        foreach ($presupuestos as $presupuesto) {
            // Cambiar estado a Denegado
            $presupuesto->estado = 'Denegado';
            $presupuesto->save();

            // Enviar correo al cliente si tiene email
            if ($presupuesto->cliente && $presupuesto->cliente->correo) {
                Mail::raw(
                    "Hola {$presupuesto->cliente->nombre}, su presupuesto {$presupuesto->codigo} ha sido denegado.",
                    function ($message) use ($presupuesto) {
                        $message->to($presupuesto->cliente->correo)
                                ->subject("Presupuesto {$presupuesto->codigo} denegado");
                    }
                );
            }

            $this->info("Presupuesto {$presupuesto->codigo} denegado y notificado al cliente.");
        }

        $this->info('Proceso finalizado.');
    }
}
