<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('tickets', \App\Http\Controllers\TicketController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::post('tickets/{ticket}/comments', [\App\Http\Controllers\CommentController::class, 'store'])
        ->name('tickets.comments.store');

    Route::patch('tickets/{ticket}', [\App\Http\Controllers\TicketManagementController::class, 'update'])
        ->name('tickets.manage');
});

require __DIR__.'/auth.php';
