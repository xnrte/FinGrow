<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/lessons/{lesson:slug}', [PageController::class, 'lesson'])->name('lesson');
Route::post('/contact', [PageController::class, 'contact'])->middleware('throttle:5,1')->name('contact');
