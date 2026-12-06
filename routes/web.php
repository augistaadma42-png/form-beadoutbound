<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hit-form', [FormController::class, 'index'])
    ->name('hit-form');

Route::post('/hit-form', [FormController::class, 'store'])
    ->name('hit-form.store');