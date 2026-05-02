<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Notes API (Actividad 14)
|--------------------------------------------------------------------------
|
| Universidad Tecmilenio - Diseño de Aplicaciones Web - Topic 14.
| Estas rutas se cargan con el middleware "api" y el prefijo "/api".
|
*/

// ----- Autenticación (Laravel Passport) -----
Route::group(['prefix' => 'auth'], function () {

    // Públicas
    Route::post('login',  'AuthController@login');
    Route::post('signup', 'AuthController@signUp');

    // Protegidas: requieren Bearer token válido
    Route::group(['middleware' => 'auth:api'], function () {
        Route::get('logout', 'AuthController@logout');
        Route::get('user',   'AuthController@user');
    });
});

// ----- Recurso Notes (CRUD público) -----
// Las notas pueden ser editadas por cualquier usuario,
// conforme al enunciado de la actividad.
Route::apiResource('notes', 'NoteController');
