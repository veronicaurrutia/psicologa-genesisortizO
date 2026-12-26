<?php

use App\Http\Controllers\ClaveController;
use App\Http\Controllers\ClicController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\AuthenticateSession;

Route::view('/', 'inicio')->name('inicio');
Route::post('/mensajes', [MensajeController::class, 'store'])->middleware('throttle:mensajes')->name('mensajes');
Route::post('/clic', [ClicController::class, 'store'])->middleware('throttle:60,1')->name('clic');

Route::prefix('panel')->middleware('cache.headers:no_store,private')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::view('/entrar', 'panel.entrar')->name('login');
        Route::post('/entrar', [SesionController::class, 'store'])->middleware('throttle:entrar');
    });

    // Sanctum reconoce la sesión del panel. AuthenticateSession la cierra en los otros equipos si cambia la clave.
    Route::middleware(['auth:sanctum', AuthenticateSession::class])->group(function () {
        Route::get('/', [PanelController::class, 'index'])->name('panel');
        Route::post('/salir', [SesionController::class, 'destroy'])->name('salir');
        Route::view('/clave', 'panel.clave')->name('panel.clave');
        Route::put('/clave', [ClaveController::class, 'update'])->middleware('throttle:6,1');

        Route::middleware('can:ver-mensajes')->group(function () {
            Route::get('/correos', [PanelController::class, 'correos'])->name('panel.correos');
            Route::post('/correos/{correo}/reintentar', [PanelController::class, 'reintentar'])->name('panel.reintentar');
            Route::get('/mensajes/{mensaje}', [PanelController::class, 'show'])->name('panel.mensaje');
            Route::patch('/mensajes/{mensaje}', [PanelController::class, 'update']);
            Route::delete('/mensajes/{mensaje}', [PanelController::class, 'destroy']);
            Route::post('/mensajes/{mensaje}/responder', [PanelController::class, 'responder'])->name('panel.responder');
        });

        Route::middleware('can:gestionar-usuarios')->group(function () {
            Route::get('/usuarios', [UsuarioController::class, 'index'])->name('panel.usuarios');
            Route::post('/usuarios', [UsuarioController::class, 'store']);
            Route::get('/usuarios/{usuario}', [UsuarioController::class, 'edit'])->name('panel.usuario');
            Route::patch('/usuarios/{usuario}', [UsuarioController::class, 'update']);
            Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy']);
        });
    });
});
