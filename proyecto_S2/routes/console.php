<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;


// Este archivo define comandos personalizados de consola para la aplicación Laravel.

// Comando 'inspire': muestra una cita inspiradora en la consola.
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
