<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/introduccion', function () {
    return view('introduccion');
})->name('introduccion');

Route::get('/beneficios', function () {
    return view('beneficios');
})->name('beneficios');

Route::get('/especies', function () {
    return view('especies');
})->name('especies');

Route::get('/plantar', function () {
    return view('plantar');
})->name('plantar');


Route::get('/acerca-de', function () {
    return view('acerca_de');
})->name('acerca');