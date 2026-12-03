<?php
use App\Http\Controllers\Auth\{AuthenticatedSessionController,RegisteredUserController};
use Illuminate\Support\Facades\Route;
Route::middleware('guest')->group(function () {
 Route::get('/login',[AuthenticatedSessionController::class,'create'])->name('login');
 Route::post('/login',[AuthenticatedSessionController::class,'store'])->middleware('throttle:30,1')->name('login.store');
 Route::get('/register',[RegisteredUserController::class,'create'])->name('register');
 Route::post('/register',[RegisteredUserController::class,'store'])->middleware('throttle:5,1')->name('register.store');
});
Route::post('/logout',[AuthenticatedSessionController::class,'destroy'])->middleware('auth')->name('logout');
