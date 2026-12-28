<?php

use App\Http\Controllers\Api\UtdPageController;
use Illuminate\Support\Facades\Route;

// Dipakai AI App Go untuk membaca halaman katalog UTD.
Route::get('/utd/read', [UtdPageController::class, 'read'])->middleware('throttle:60,1');
