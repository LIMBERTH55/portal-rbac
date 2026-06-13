<?php

use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\NotaController;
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
    Route::resource('notas', NotaController::class);

    Route::get('/admin/usuarios', [UserRoleController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/usuarios/{user}/roles', [UserRoleController::class, 'update'])->name('admin.users.roles.update');
});

require __DIR__.'/auth.php';
