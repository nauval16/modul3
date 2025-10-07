<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\TamuController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/form', [DataController::class, 'form']);
Route::post('/proses', [DataController::class, 'proses']);

Route::get('/dataTamu', [TamuController::class, 'dataTamu']);
Route::get('/tambahTamu', [TamuController::class, 'tambahTamu']);
Route::post('/prosesTambah', [TamuController::class, 'prosesTambah']);