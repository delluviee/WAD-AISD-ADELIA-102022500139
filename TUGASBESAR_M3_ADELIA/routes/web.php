<?php

use App\Http\Controllers\ArtikelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('artikel.index');
});

Route::resource('artikel', ArtikelController::class);