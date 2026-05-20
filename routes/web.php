<?php

use App\Http\Controllers\KuisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('kuis', KuisController::class)
    ->parameters(['kuis' => 'kuis']);