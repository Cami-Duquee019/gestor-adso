<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AprendizController;
use App\Http\Controllers\ProfileController;
use App\Models\Aprendiz;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/aprendices');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::controller(AprendizController::class)->prefix('aprendices')->name('aprendices.')->group(function () {
        Route::get('/', 'index')->middleware('can:viewAny,'.Aprendiz::class)->name('index');
        Route::get('/create', 'create')->middleware('can:create,'.Aprendiz::class)->name('create');
        Route::post('/', 'store')->middleware('can:create,'.Aprendiz::class)->name('store');
        Route::get('/{aprendiz}/edit', 'edit')->middleware('can:update,aprendiz')->name('edit');
        Route::put('/{aprendiz}', 'update')->middleware('can:update,aprendiz')->name('update');
        Route::delete('/{aprendiz}', 'destroy')->middleware('can:delete,aprendiz')->name('destroy');
    });

    Route::prefix('admin')->name('admin.')->middleware('can:manage-users')->group(function () {
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});

require __DIR__.'/auth.php';