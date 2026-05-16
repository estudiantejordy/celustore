<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CelularController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Rutas para Celulares
Route::get('/celulares', [CelularController::class, 'index'])->name('celulares.index');

Route::get('/instalar-base-de-datos-zuvix', function() {
    try {
        // Ejecuta las migraciones y mete los seeders directo en Hostinger
        \Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
        return "¡Base de datos instalada y celulares cargados con éxito en ZUVIX!";
    } catch (\Exception $e) {
        return "Error al instalar: " . $e->getMessage();
    }
});