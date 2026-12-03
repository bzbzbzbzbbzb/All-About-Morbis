<?php

use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('queues.index')
        : redirect()->route('login');         
})->name('home');

Route::get('/display', [QueueController::class, 'display'])->name('display');
Route::get('/api/status', [QueueController::class, 'status'])->name('api.status');

Route::get('/admin/login', [QueueController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [QueueController::class, 'login'])->name('login.post');
Route::post('/admin/logout', [QueueController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/queues', [QueueController::class, 'index'])->name('queues.index');
    Route::post('/queues', [QueueController::class, 'store'])->name('queues.store');
    Route::post('/queues/next', [QueueController::class, 'next'])->name('queues.next');
    Route::post('/queues/prev', [QueueController::class, 'prev'])->name('queues.prev');
    Route::post('/queues/reset', [QueueController::class, 'reset'])->name('queues.reset');
});