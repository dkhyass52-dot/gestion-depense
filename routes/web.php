<?php

use App\Http\Controllers\DepenseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DepenseController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/depenses', [DepenseController::class, 'index'])
        ->name('depenses.index');

    Route::get('/depenses/create', [DepenseController::class, 'create'])
        ->name('depenses.create');

    Route::post('/depenses', [DepenseController::class, 'store'])
        ->name('depenses.store');

    Route::get('/depenses/{depense}/edit', [DepenseController::class, 'edit'])
        ->name('depenses.edit');

    Route::put('/depenses/{depense}', [DepenseController::class, 'update'])
        ->name('depenses.update');

    Route::delete('/depenses/{depense}', [DepenseController::class, 'destroy'])
        ->name('depenses.destroy');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';