<?php

use Illuminate\Support\Facades\Route;

Route::prefix('jemlalens')->group(function () {
    Route::get('', function () {
        return view('jemlalens::admin.index');
    })->name('admin.jemlalens.index');
});
