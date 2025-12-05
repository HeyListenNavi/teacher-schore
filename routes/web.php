<?php

use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use Illuminate\Support\Facades\Route;

// --- 0. Rutas de Autenticación ---
Route::middleware('guest')->group(function () {
    // Registro
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    
    // Login
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Logout (Solo accesible si está autenticado)
Route::post('/logout', [LogoutController::class, 'store'])->middleware('auth')->name('logout');


// --- 1. Home / Búsqueda ---
// ... (Tus rutas de búsqueda y profesores permanecen iguales)
Route::get('/', function () {
    return view('welcome'); 
})->name('home');

// --- 2. Resultados de la Búsqueda ---
Route::get('/professors/search', [ProfessorController::class, 'index'])->name('professors.index');

// --- 3. Perfil del Profesor ---
Route::get('/professor/{professor}', [ProfessorController::class, 'show'])->name('professors.show');

// --- 4. Enviar Review (Protegida) ---
Route::post('/professor/{professor}/review', [ProfessorController::class, 'storeReview'])
    ->middleware('auth')
    ->name('professors.review.store');