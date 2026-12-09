<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


//Rutas Iniciales
Route::get('/', [MainController::class, 'index'])
    ->name('index');


//Rutas de Autenticación
Auth::routes([
    'register' => false,
    'reset' => false,
    'confirm' => false,
    'verify' => false,
]);


//Ruta Home
Route::get('/home', [HomeController::class, 'index'])
    ->name('home');


//Rutas de Administración
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');


    //Rutas de Autor
    Route::resource('autor', AutorController::class)
        ->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ]);


    //Rutas de Libro
    Route::resource('libro', LibroController::class)
        ->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ]);

});