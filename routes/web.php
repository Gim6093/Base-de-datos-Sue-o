<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/saludo', function () {
    return 'Hello World';
});
Route::get('/despedida', function () {
    return 'Good bay';
});
Route::get('/bienvenidos', function () {
    return view('bienvenidos');
});