<?php

use Illuminate\Support\Facades\Route;

Route::get('jemlalens', function () {
    return view('jemlalens::shop.index');
})->name('shop.jemlalens.index');
