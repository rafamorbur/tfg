<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reserva;
use Carbon\Carbon;

/**
 * Comando de Artisan para actualizar el estado de las reservas.
 * 
 * Busca las reservas que están 'confirmadas' pero cuya fecha de salida
 * ya ha pasado, y las actualiza al estado 'finalizada' automáticamente.
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class FinalizarReservas extends Command
{
    // El nombre con el que llamaremos al comando
    protected $signature = 'reservas:finalizar';
    protected $description = 'Cambia a finalizada el estado de las reservas confirmadas cuya fecha de salida ya ha pasado';

    /**
     * Ejecuta el proceso de finalización de reservas.
     * 
     * @return void
     */
    public function handle()
    {
        // Buscamos las reservas que estén confirmadas y su fecha de salida sea anterior a hoy
        $reservasVencidas = Reserva::where('estado', 'confirmada')
            ->where('fecha_salida', '<', Carbon::today())
            ->update(['estado' => 'finalizada']);

        // Mostramos un mensaje en la terminal
        $this->info("Se han finalizado {$reservasVencidas} reservas correctamente.");
    }
}