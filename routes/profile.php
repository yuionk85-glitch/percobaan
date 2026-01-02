<?php
// File: routes/profile.php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Route yang dicari oleh navigation bar (profile.edit)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    
    // Route untuk update profile dan hapus akun
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});