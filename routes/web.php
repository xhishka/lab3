<?php

use App\Http\Controllers\TurtleController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/turtles');

// Дополнительные маршруты: корзина и восстановление (Soft Deletes)
Route::get('turtles-trash', [TurtleController::class, 'trashed'])->name('turtles.trashed');
Route::patch('turtles/{id}/restore', [TurtleController::class, 'restore'])->name('turtles.restore');

// index, create, store, show, edit, update, destroy
Route::resource('turtles', TurtleController::class);
