<?php

use Illuminate\Support\Facades\Route;

// Ruta de Inicio ( / )
Route::get('/', function () {
    return view('home');
})->name('home');

// Ruta de Colecciones ( /colecciones )
Route::get('/colecciones', function () {
    return view('colecciones');
})->name('colecciones');

// Ruta de Visitar ( /visitar )
Route::get('/visitar', function () {
    return view('visitar');
})->name('visitar');