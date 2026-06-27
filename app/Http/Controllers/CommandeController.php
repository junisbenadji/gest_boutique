<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Client;
use App\Models\Produit;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    // 1. Liste de toutes les commandes (Historique des ventes)
    public function index()
    {
        $commandes = Commande::with('client')->orderBy('created_at', 'desc')->get();
        return view('commande.index', compact('commandes'));
    }

    // 2. Afficher le formulaire de prise de commande
    public function create()
    {
        $clients = Client::all();
        $produits = Produit::where('quantite_stock', '>', 0)->get(); // On ne prend que les produits en stock
        return view('commande.create', compact('clients', 'produits'));
    }

    // 3. Enregistrer la commande
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_commande' => 'required|date',
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
        ]);

        $produit = Produit::findOrFail($request->produit_id);

        // Vérification si le stock est suffisant
        if ($produit->quantite_stock < $request->quantite) {
            return back()->withErrors(['quantite' => 'Le stock est insuffisant pour ce produit (Disponible: ' . $produit->quantite_stock . ')'])->withInput();
        }

        // Calcul du montant total de cette ligne
        $montant = $produit->prix_unitaire * $request->quantite;

        // Création de la commande principale
        $commande = Commande::create([
            'client_id' => $request->client_id,
            'date_commande' => $request->date_commande,
            'montant_total' => $montant
        ]);

        // Création de la ligne de commande
        LigneCommande::create([
            'commande_id' => $commande->id,
            'produit_id' => $produit->id,
            'quantite' => $request->quantite,
            'prix_unitaire' => $produit->prix_unitaire
        ]);

        // Mise à jour (décrémentation) du stock du produit vendu
        $produit->quantite_stock -= $request->quantite;
        $produit->save();

        return redirect('/commande')->with('success', 'Commande enregistrée avec succès et stock mis à jour !');
    }

    // 4. Afficher les détails d'une commande (Facture)
   // 4. Afficher les détails d'une commande (Facture imprimable)
   public function show($id)
   {
       // Correction ici : lignes.produit au lieu de lignes.produ
       $commande = Commande::with(['client', 'lignes.produit'])->findOrFail($id);
       return view('commande.show', compact('commande'));
   }
}