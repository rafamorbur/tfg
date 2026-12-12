<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Programamos la copia de seguridad de la base de datos todos los días a las 3AM
Schedule::command('bd:copia-seguridad')->dailyAt('03:00');

// Ejecuta la finalización de reservas todos los días a las 00:01
Schedule::command('reservas:finalizar')->dailyAt('00:01');