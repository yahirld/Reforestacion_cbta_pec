<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

Route::get('/conocer', function () {
    return view('conocer');
})->name('conocer');