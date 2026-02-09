<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/reviews', function () {
    return Inertia::render('Reviews');
})->middleware(['auth'])->name('reviews');

Route::get('/platforms', function () {
    return Inertia::render('Platforms');
})->middleware(['auth'])->name('platforms');


require __DIR__.'/auth.php';
