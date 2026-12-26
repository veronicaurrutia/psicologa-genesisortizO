<?php

use App\Http\Controllers\ClicController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');
Route::view('/privacidad', 'privacidad')->name('privacidad');
Route::post('/mensajes', [MensajeController::class, 'store'])->middleware('throttle:mensajes')->name('mensajes');
Route::post('/clic', [ClicController::class, 'store'])->middleware('throttle:60,1')->name('clic');

Route::prefix('panel')->middleware('cache.headers:no_store,private')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::view('/entrar', 'panel.entrar')->name('login');
        Route::post('/entrar', [SesionController::class, 'store'])->middleware('throttle:entrar');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', [PanelController::class, 'index'])->name('panel');
        Route::get('/correos', [PanelController::class, 'correos'])->name('panel.correos');
        Route::post('/correos/{correo}/reintentar', [PanelController::class, 'reintentar'])->name('panel.reintentar');
        Route::get('/mensajes/{mensaje}', [PanelController::class, 'show'])->name('panel.mensaje');
        Route::patch('/mensajes/{mensaje}', [PanelController::class, 'update']);
        Route::delete('/mensajes/{mensaje}', [PanelController::class, 'destroy']);
        Route::post('/mensajes/{mensaje}/responder', [PanelController::class, 'responder'])->name('panel.responder');
        Route::post('/salir', [SesionController::class, 'destroy'])->name('salir');
    });
});
