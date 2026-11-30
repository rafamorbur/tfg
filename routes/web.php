<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrincipalController;
use App\Http\Controllers\Cliente\ClienteController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\EmbarcacionController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ContactoController;
use Illuminate\Support\Facades\Route;

/*
|-------------------------------------
| Rutas públicas
|------------------------------------
*/

// Ruta principal para cuando se entre en la URL raiz
Route::get('/', [PrincipalController::class, 'index'])->name('principal');

// Rutas para las páginas legales
Route::get('/aviso-legal', [LegalController::class, 'aviso'])->name('legal.aviso');
Route::get('/politica-privacidad', [LegalController::class, 'privacidad'])->name('legal.privacidad');
Route::get('/politica-cookies', [LegalController::class, 'cookies'])->name('legal.cookies');
Route::get('/terminos-y-condiciones', [LegalController::class, 'terminos'])->name('legal.terminos');
Route::get('/politica-reembolsos', [LegalController::class, 'reembolsos'])->name('legal.reembolsos');

// Rutas para el formulario de contacto
Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto.index');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');

/*
|---------------------------------------------------------
| API interna para el mapa (peticiones AJAX)
|----------------------------------------------------------
*/

//Cuando el usuario haga click en un pin del mapa js hará una petición fetch a Laravel.
//Los datos de la petición irá en la url sustituyendo codigo por el CP de cada municipio
//Ruta de la api para el tiempo
Route::get('/api/tiempo/{codigo}', [PrincipalController::class, 'obtenerTiempoApi'])->name('api.tiempo');

// Ruta de la api para obtener los detalles de un muelle y sus amarres en formato JSON
Route::get('/api/muelle/{id}', [PrincipalController::class, 'obtenerDetallesMuelle'])->name('api.muelle.detalles');

// Ruta de la api para filtrar amarres según dimensiones y fechas
Route::get('/api/filtrar-amarres', [PrincipalController::class, 'filtrarAmarres'])->name('api.filtrar-amarres');

/*
|--------------------------------------------------------------------------
| Rutas de autenticación (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Rutas protegidas para clientes autenticados (Rol 1)
|--------------------------------------------------------------------------
*/

// Rutas protegidas agrupadas solo para usuarios logueados
Route::middleware('auth')->group(function () {

    // Rutas de perfil de Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ruta del panel de cliente
    Route::get('/mi-panel', [ClienteController::class, 'index'])->name('cliente.dashboard');

    // Rutas para reservar (solo usuarios logueados)
    Route::get('/reservar/{id_amarre}', [ReservaController::class, 'create'])->name('reserva.create');
    Route::post('/reservar', [ReservaController::class, 'store'])->name('reserva.store');

    //ruta para cancelar una reserva
    Route::patch('/mi-panel/reserva/{id}/cancelar', [ReservaController::class, 'cancelarReserva'])->name('cliente.reserva.cancelar');

    //Rutas para las embarcaciones
    //ruta para dar de alta una nueva embarcación
    Route::post('/mi-panel/embarcaciones', [EmbarcacionController::class, 'store'])->name('cliente.barcos.store');

    //ruta para editar una embarcación existente
    Route::put('/mi-panel/embarcaciones/{id}', [EmbarcacionController::class, 'update'])->name('cliente.barcos.update');

    //ruta para eliminar una embarcación existente
    Route::delete('/mi-panel/embarcaciones/{id}', [EmbarcacionController::class, 'destroy'])->name('cliente.barcos.destroy');

    //ruta para actualizar los datos personales del usuario
    Route::put('/mi-panel/datos', [ClienteController::class, 'updateDatos'])->name('cliente.datos.update');

    //ruta para modificar reserva por parte del usuario
    Route::patch('/mi-panel/reserva/{id}/editar', [ReservaController::class, 'actualizarReservaCliente'])->name('cliente.reserva.editar');

    /*
    |----------------------------------------------------------------------
    | Rutas protegidas para el Backoffice (Solo Admin y Empleados)
    |----------------------------------------------------------------------
    */

    // RUTAS PROTEGIDAS PARA EL BACKOFFICE (Solo Admin y Empleados)
    Route::middleware('verificar.rol:2,3')->group(function () {

        // ruta principal del backoffice (Carga la vista unificada SPA)
        Route::get('/backoffice', [AdminController::class, 'index'])->name('admin.backoffice');

        // Rutas de gestión para el Backoffice (Aceptar / Denegar reservas)
        Route::patch('/backoffice/reserva/{id}/aceptar', [AdminController::class, 'aceptarReserva'])->name('admin.reserva.aceptar');
        Route::patch('/backoffice/reserva/{id}/denegar', [AdminController::class, 'denegarReserva'])->name('admin.reserva.denegar');

        // Ruta para actualizar el estado de un amarre (desde el panel del Backoffice)
        Route::patch('/backoffice/amarres/{id}', [AdminController::class, 'actualizarEstadoAmarre'])->name('admin.amarres.update');

        // Ruta para el informe de reservas e ingresos (Admin y Empleados)
        Route::get('/backoffice/informes', [AdminController::class, 'informes'])->name('admin.informes')    ;

        // Ruta para que Admin/Personal pueda modificar manualmente una reserva y sus tarifas
        Route::patch('/backoffice/reserva/{id}/modificar', [AdminController::class, 'modificarReserva'])->name('admin.reserva.modificar');

        /*
        |------------------------------------------------------------------
        | SUBGRUPO EXCLUSIVO PARA ADMINISTRADORES (Rol 3)
        |------------------------------------------------------------------
        */

            Route::middleware('verificar.rol:3')->group(function () {
            
            // Rutas para la gestión completa de amarres
            Route::post('/backoffice/amarres', [AdminController::class, 'storeAmarre'])->name('admin.amarres.store');
            Route::put('/backoffice/amarres/{id}', [AdminController::class, 'modificarAmarre'])->name('admin.amarres.modificar');
            Route::delete('/backoffice/amarres/{id}', [AdminController::class, 'eliminarAmarre'])->name('admin.amarres.destroy');
            
            // Rutas para la administración de usuarios (cambio de rol y estado)
            Route::patch('/backoffice/usuarios/{id}/rol', [AdminController::class, 'actualizarRol'])->name('admin.usuarios.rol');
            Route::patch('/backoffice/usuarios/{id}/estado', [AdminController::class, 'cambiarEstadoUsuario'])->name('admin.usuarios.estado');

            
        });
    });
});