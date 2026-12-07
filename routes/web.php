<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('store.index');
})->name('store.index');