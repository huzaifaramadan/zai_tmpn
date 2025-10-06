<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/galery', function () {
    return view('galery');
});
Route::get('/eskul', function () {
    return view('eskul');
});
