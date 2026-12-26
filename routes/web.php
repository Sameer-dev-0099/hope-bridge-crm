<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PipelineBoardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('contacts', ContactController::class);
    Route::post('contacts/{contact}/notes', [NoteController::class, 'store'])
        ->name('contacts.notes.store');

    Route::get('/board', [PipelineBoardController::class, 'index'])->name('board.index');
    Route::patch('/contacts/{contact}/move', [PipelineBoardController::class, 'move'])->name('contacts.move');

    Route::post('contacts/{contact}/tasks', [TaskController::class, 'store'])
        ->name('contacts.tasks.store');
    Route::patch('tasks/{task}', [TaskController::class, 'update'])
        ->name('tasks.update');
    Route::delete('tasks/{task}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';