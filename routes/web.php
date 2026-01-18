<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\JuegoBingoController; 
use App\Http\Controllers\Admin\ClienteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// --- SECCIÓN ADMINISTRATIVA ---
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Rutas de Clientes (Resource simplifica todo)
    Route::resource('clientes', ClienteController::class);

    // GRUPO DE JUEGOS BINGO
    Route::prefix('juegos')->name('juegos.')->group(function () {
        
        // CRUD y Listados
        Route::get('/', [JuegoBingoController::class, 'index'])->name('index');
        Route::get('/create', [JuegoBingoController::class, 'create'])->name('create');
        Route::post('/store', [JuegoBingoController::class, 'store'])->name('store');

        // PANEL DE CONTROL (PLAY)
        Route::get('/play/{id}', [JuegoBingoController::class, 'play'])->name('play');
        Route::post('/extraer/{id}', [JuegoBingoController::class, 'extraerBolilla'])->name('extraer');
        Route::post('/reiniciar/{id}', [JuegoBingoController::class, 'reiniciar'])->name('reiniciar');
        Route::post('/finalizar/{id}', [JuegoBingoController::class, 'finalizar'])->name('finalizar');

        // RUTAS NUEVAS: MODO MAESTRO Y SELECCIÓN MANUAL
        // Estas coinciden con los fetch() de tu JavaScript
        Route::post('/toggle-manual/{id}', [JuegoBingoController::class, 'toggleSeleccionManual'])->name('toggle_manual');
        Route::post('/toggle-maestro/{id}', [JuegoBingoController::class, 'toggleModoMaestro'])->name('toggle_modo_maestro');

        // GANADORES
        Route::post('/{id}/asignar-ganador', [JuegoBingoController::class, 'asignarGanador'])->name('asignarGanador');

        // TRANSMISIÓN Y API DE DATOS
        Route::get('/{id}/transmision', [JuegoBingoController::class, 'transmision'])->name('transmision');
        Route::get('/{id}/data', [JuegoBingoController::class, 'get_data'])->name('get_data');
        // Dentro de tu grupo de rutas 'admin'
        Route::post('/clientes/asignar-ganador', [App\Http\Controllers\Admin\ClienteController::class, 'asignarGanadorManual'])
            ->name('admin.clientes.asignarGanadorManual');
   
    });


    
});