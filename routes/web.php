<?php

use App\Http\Controllers\EnvioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// ============================================================
// INICIO
// ============================================================

Route::get('/', function () {
    return view('navegacion.index');
})->name('home');


// ============================================================
// NOSOTROS
// ============================================================

Route::get('/nosotros', function () {
    return view('navegacion.nosotros');
})->name('nosotros');


// ============================================================
// SERVICIOS
// ============================================================

Route::get('/servicios', function () {
    return view('navegacion.servicios');
})->name('servicios');


// ============================================================
// METODOLOGÍA
// ============================================================

Route::get('/metodologia', function () {
    return view('navegacion.metodologia');
})->name('metodologia');


// ============================================================
// DIFERENCIA
// ============================================================

Route::get('/diferencia', function () {
    return view('navegacion.diferencia');
})->name('diferencia');


// ============================================================
// CONTACTO - MOSTRAR VISTA
// ============================================================

Route::get('/contacto', function () {
    return view('navegacion.contacto');
})->name('contacto');


// ============================================================
// CONTACTO - PROCESAR FORMULARIO
// ============================================================

Route::post('/contacto', [EnvioController::class, 'store'])
    ->name('contact');


// ============================================================
// Servicio diferentes - MOSTRAR VISTA
// ============================================================

Route::get('/serviciodi', function () {
    return view('navegacion.serviciosdi');
})->name('serviciodi');


// ============================================================
// Chatbot
// ============================================================

Route::post('/chatbot', [ChatbotController::class, 'chat'])
    ->name('chatbot.chat');