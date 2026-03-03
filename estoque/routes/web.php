<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController; // <-- 1. VERIFICA SE IMPORTOU O ProductController

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // A tua alteração para ir para o registo (ou login, como preferires)
    return redirect()->route('register'); 
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grupo de rotas protegidas por autenticação
Route::middleware('auth')->group(function () {
    // Rotas de Perfil (já existiam)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // <-- 2. VERIFICA SE ADICIONOU ESTA LINHA:
    // Esta é a linha que cria as rotas 'products.index', 'products.create', etc.
    Route::resource('products', ProductController::class);
});

// Ficheiro de rotas de autenticação (login, registo, etc.)
require __DIR__.'/auth.php';