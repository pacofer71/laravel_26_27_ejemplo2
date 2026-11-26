<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('categorias', CategoriaController::class)->except('show');
Route::resource('posts', PostController::class);