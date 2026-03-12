<?php

use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});
Route::view('/login','login');
Route::view('/dashboard','dashboard');
