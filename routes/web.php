<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InviteController;
use Illuminate\Support\Facades\Route;
use App\Constants\CommonConstants;

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('main');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:' . CommonConstants::ROLE_SUPER_ADMIN.','.CommonConstants::ROLE_ADMIN])->group(function () {
    Route::get('/invite', [InviteController::class, 'get'])->name('invite');
    Route::post('/invite', [InviteController::class, 'invite'])->name('invite.post');
});

require __DIR__.'/auth.php';
