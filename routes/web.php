<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/welcome-page', [WelcomeController::class, 'index']);

Route::get('/tasks', [TaskController::class, 'index']);