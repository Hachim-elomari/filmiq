<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\AdminController;

Route::get('/', fn() => view('index'))->name('home');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');


Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/films/{id}', [FilmController::class, 'show'])->name('films.show');


Route::post('/films/{id}/avis', [FilmController::class, 'addAvis'])
    ->middleware('auth')
    ->name('films.avis.store');

Route::post('/avis/{id}/update', [FilmController::class, 'updateAvis'])
    ->middleware('auth')
    ->name('films.avis.update');

Route::post('/avis/{id}/delete', [FilmController::class, 'deleteAvis'])
    ->middleware('auth')
    ->name('films.avis.delete');


Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // Gestion des utilisateurs
        Route::post('/users/{id}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggleStatus');
        Route::post('/users/{id}/toggle-role', [AdminController::class, 'toggleUserRole'])->name('users.toggleRole');
        Route::post('/users/{id}/delete', [AdminController::class, 'deleteUser'])->name('users.delete');

        // Gestion des avis
        Route::post('/avis/{id}/delete', [AdminController::class, 'deleteAvis'])->name('avis.delete');
    });

Route::middleware('auth')->group(function () {
    Route::get('/mon-compte', [AuthController::class, 'showProfile'])->name('profile.show');
    Route::post('/mon-compte', [AuthController::class, 'updateProfile'])->name('profile.update');
});

