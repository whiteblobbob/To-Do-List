<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    $user = Auth::user();
    $tasks = $user->list;
    
    return view('index', ['tasks' => $tasks]);
})->middleware('auth');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::prefix('/task')->group(function () {
    Route::post('/create', [TaskController::class, 'create']);
    Route::post('/delete', [TaskController::class, 'delete']);
})->middleware('auth');