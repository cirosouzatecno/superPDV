<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Inertia::render('Dashboard');
});

Route::get('/pos', function () {
    return Inertia::render('Pos/Sale');
});

Route::get('/login', function () {
    return Inertia::render('Login');
});
