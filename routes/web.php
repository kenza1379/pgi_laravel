<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\AchatController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\DashboardController;


// Page d’accueil → redirection login/register
Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';

// Dashboard (UN SEUL)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


// Toutes les routes protégées
Route::middleware(['auth'])->group(function () {

    Route::resource('clients', ClientController::class);
    Route::resource('produits', ProduitController::class);
    Route::resource('factures', FactureController::class);
    Route::resource('fournisseurs', FournisseurController::class);
    Route::resource('employes', EmployeController::class);
    Route::resource('achats', AchatController::class);
    Route::resource('commandes', CommandeController::class);

    // Validation achats / commandes
    Route::get('/achats/{achat}/valider', [AchatController::class, 'valider'])
        ->name('achats.valider');

    Route::get('/commandes/{commande}/valider', [CommandeController::class, 'valider'])
        ->name('commandes.valider');

    // PDF
    Route::get('/factures/{facture}/download', [FactureController::class, 'download'])
        ->name('factures.download');
});
