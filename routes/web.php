<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
Route::get('/', function () {
    return view('welcome');
    });
    Route::get('/welcome-page', [WelcomeController::class, 'index']);
    Route::get('/tasks', function () {
    $tasks = \App\Models\Task::all();
    return view('tasks', compact('tasks'));
});