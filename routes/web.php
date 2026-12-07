<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\CategoryController;

Route::redirect('/', '/notes');

Route::resource('notes', NoteController::class);
Route::resource('categories', CategoryController::class);