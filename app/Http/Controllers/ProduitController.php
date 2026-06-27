<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    // 1. Afficher la liste des produits
    public function index()
    {
        $produits = Produit::all();
        return view('produit.index', compact('produits'));
    }

    // 2. Afficher le formulaire d'ajout
    public function create()
    {
        return view('produit.create');
    }

    // 3. Enregistrer un nouveau produit
    public function store(Request $request)
    {
        $request->validate([
            'reference' => 'required|string|unique:produits,reference|max:255',
            'designation' => 'required|string|max:255',
            'prix_unitaire' => 'required|numeric|min:0',
            'quantite_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Produit::create($request->all());

        return redirect('/produit')->with('success', 'Produit créé avec succès !');
    }

    // 4. Afficher le formulaire de modification
    public function edit($id)
    {
        $produit = Produit::findOrFail($id);
        return view('produit.edit', compact('produit'));
    }

    // 5. Enregistrer les modifications du produit
    public function update(Request $request, $id)
    {
        $produit = Produit::findOrFail($id);

        $request->validate([
            'reference' => 'required|string|max:255|unique:produits,reference,' . $id,
            'designation' => 'required|string|max:255',
            'prix_unitaire' => 'required|numeric|min:0',
            'quantite_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $produit->update($request->all());

        return redirect('/produit')->with('success', 'Produit mis à jour avec succès !');
    }

    // 6. Supprimer un produit
    public function destroy($id)
    {
        $produit = Produit::findOrFail($id);
        $produit->delete();

        return redirect('/produit')->with('success', 'Produit supprimé avec succès !');
    }
}