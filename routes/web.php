<?php

use App\Http\Controllers\MarketTickController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');