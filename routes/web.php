<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Blank Page Route
Route::get('/blank-page', function () {
    return view('blank');
})->name('blank.page');

// Dashboard Route
Route::get('/dashboard', function () {
    return view('blank');
})->name('dashboard');
