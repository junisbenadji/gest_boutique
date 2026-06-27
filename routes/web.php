<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController; // Importation du contrôleur Produit
use App\Http\Controllers\CommandeController;
// Page d'accueil (redirection vers les clients par défaut)
Route::get('/', function () {
    return redirect('/client');
});

// ==========================================
//    ROUTES COMPLÈTES POUR LES CLIENTS
// ==========================================
Route::get('/client', [ClientController::class, 'index']);
Route::get('/client/create', [ClientController::class, 'create']);
Route::post('/client', [ClientController::class, 'store']);
Route::get('/client/{id}/edit', [ClientController::class, 'edit']);
Route::put('/client/{id}', [ClientController::class, 'update']);
Route::delete('/client/{id}', [ClientController::class, 'destroy']);

// ==========================================
//    ROUTES COMPLÈTES POUR LES PRODUITS (CRUD)
// ==========================================

// 1. URL pour Afficher la liste des produits
Route::get('/produit', [ProduitController::class, 'index']);

// 2. URL pour Afficher le formulaire d'ajout d'un produit
Route::get('/produit/create', [ProduitController::class, 'create']);

// 3. URL pour Enregistrer le produit (Action du formulaire d'ajout)
Route::post('/produit', [ProduitController::class, 'store']);

// 4. URL pour Afficher le formulaire de modification d'un produit
Route::get('/produit/{id}/edit', [ProduitController::class, 'edit']);

// 5. URL pour Enregistrer les modifications d'un produit (Action du formulaire d'édition)
Route::put('/produit/{id}', [ProduitController::class, 'update']);

// 6. URL pour Supprimer un produit
Route::delete('/produit/{id}', [ProduitController::class, 'destroy']);

// Routes pour les Commandes
Route::get('/commande', [CommandeController::class, 'index']);
Route::get('/commande/create', [CommandeController::class, 'create']);
Route::post('/commande', [CommandeController::class, 'store']);
Route::get('/commande/{id}', [CommandeController::class, 'show']); // Voir/Imprimer la facture