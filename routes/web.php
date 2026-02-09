<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller1;

Route::get('/', function () {
    return view('welcome');
});

// Route to Controller1@index which returns the 'belajarcontrollers' view
Route::get('/belajarcontrollers', [Controller1::class, 'index'])->name('belajarcontrollers.index');
// Resource routes for Controller1 (index, create, store, show, edit, update, destroy)
Route::resource('controller1', Controller1::class);
