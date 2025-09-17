<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\PortfolioController;



Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [HomeController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    //All About Route
    Route::get('/about', [AboutController::class, 'create'])->name('about');
    Route::post('/about', [AboutController::class, 'store'])->name('about.store');
    Route::get('/about/{about}', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('/about/{about}/update', [AboutController::class, 'update'])->name('about.update');
    Route::delete('/about/{about}/delete', [AboutController::class, 'destroy'])->name('about.destroy');

    //Portfolio Route
    Route::get('/portfolio', [PortfolioController::class, 'create'])->name('portfolio');
    Route::post('/portfolio', [PortfolioController::class, 'store'])->name('portfolio.store');
    Route::get('/portfolio/{portfolio}/edit', [PortfolioController::class, 'edit'])->name('portfolio.edit');
    Route::put('/portfolio/{portfolio}/update', [PortfolioController::class, 'update'])->name('portfolio.update');
    Route::delete('/portfolio/{portfolio}/delete', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');

    //Contract Route
    Route::get('/message', [ContractController::class, 'index'])->name('message');
    Route::delete('/message/{contract}/delete', [ContractController::class, 'destroy'])->name('message.destroy');

    //User Route
    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::delete('/user/{user}/delete', [UserController::class, 'destroy'])->name('user.destroy');
});
require __DIR__.'/auth.php';

//Contract Route
Route::post('/contract', [ContractController::class, 'store'])->middleware('throttle:5,1')->name('contract.store');
