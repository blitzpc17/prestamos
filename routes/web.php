<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CLIENTE (Público)
|--------------------------------------------------------------------------
*/
Route::prefix('/')
    ->name('client.')
    ->group(function () {

        // Home
        Route::view('/', 'client.home')->name('home');

        // Auth cliente (solo vistas)
        Route::view('/login', 'client.auth-login')->name('login');
        Route::view('/registro', 'client.auth-register')->name('register');

        // Solicitud / formulario KYC + préstamo (solo vista)
        Route::view('/solicitud', 'client.loan-apply')->name('loan.apply');

        // Opcionales (solo vistas placeholder si luego las creas)
        Route::view('/ayuda', 'client.help')->name('help'); // crea resources/views/client/help.blade.php si la usarás
        Route::view('/terminos', 'client.terms')->name('terms'); // crea vista
        Route::view('/privacidad', 'client.privacy')->name('privacy'); // crea vista
    });

/*
|--------------------------------------------------------------------------
| ADMIN (CMS)
|--------------------------------------------------------------------------
| Rutas separadas con prefijo /admin
| Por ahora son públicas (sin middleware), porque aún no metemos lógica.
*/
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Auth admin (solo vista)
        Route::view('/login', 'admin.auth-login')->name('login');

        // Dashboard
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

        // Clientes
        Route::view('/clientes', 'admin.clients')->name('clients.index');     // lista
        Route::view('/clientes/{id}', 'admin.client-show')->name('clients.show'); // detalle (UI)

        // Constructor de formularios
        Route::view('/formularios', 'admin.form-builder')->name('forms.builder');

        // Opcionales
        Route::view('/configuracion', 'admin.settings')->name('settings'); // crea vista si la usarás
    });

/*
|--------------------------------------------------------------------------
| (Opcional) Redirecciones rápidas
|--------------------------------------------------------------------------
*/
Route::redirect('/admin', '/admin/login');
