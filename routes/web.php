<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

// Racine vers la boutique
Route::get('/', [ShopController::class, 'index'])->name('home');

// Boutique Client
Route::prefix('boutique')->name('boutique.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('/catalogue', [ShopController::class, 'catalogue'])->name('catalogue');
    Route::get('/article/{article}', [ShopController::class, 'show'])->name('article');
    Route::post('/commander', [ShopController::class, 'commander'])
        ->middleware('throttle:10,1')
        ->name('commander');
    Route::get('/confirmation/{commande}', [ShopController::class, 'confirmation'])->name('confirmation');
});

// Alias de compatibilité 'shop.*'
Route::as('shop.')->group(function () {
    Route::get('/shop', [ShopController::class, 'index'])->name('index');
    Route::get('/shop/catalogue', [ShopController::class, 'catalogue'])->name('catalogue');
    Route::get('/shop/article/{article}', [ShopController::class, 'show'])->name('article');
    Route::post('/shop/commander', [ShopController::class, 'commander'])
        ->middleware('throttle:10,1')
        ->name('commander');
    Route::get('/shop/confirmation/{commande}', [ShopController::class, 'confirmation'])->name('confirmation');
});

// Alias global 'login' : redirige les non-connectés vers la page admin
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');

Route::prefix('admin')->name('admin.')->group(function () {

    // Pages publiques
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AdminAuthController::class, 'showRegister'])->name('register');

    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::post('/register', [AdminAuthController::class, 'register'])
        ->middleware('throttle:3,1')
        ->name('register.submit');

    // Espace d'administration protégé
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // Articles / Habits
        Route::get('/articles', [AdminController::class, 'articles'])->name('articles.index');
        Route::post('/articles', [AdminController::class, 'storeArticle'])->name('articles.store');
        Route::put('/articles/{article}', [AdminController::class, 'updateArticle'])->name('articles.update');
        Route::delete('/articles/{article}', [AdminController::class, 'deleteArticle'])->name('articles.destroy');

        // Commandes
        Route::get('/commandes', [AdminController::class, 'commandes'])->name('commandes.index');
        Route::patch('/commandes/{commande}/statut', [AdminController::class, 'updateCommandeStatut'])->name('commandes.statut');
        Route::delete('/commandes/{commande}', [AdminController::class, 'deleteCommande'])->name('commandes.destroy');

        // Clients
        Route::get('/clients', [AdminController::class, 'clients'])->name('clients.index');
    });
});