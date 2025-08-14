<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', fn () => view('contact'));
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
