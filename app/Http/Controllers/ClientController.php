<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    // 1. Afficher la liste des clients
    public function index()
    {
        $clients = Client::all();
        return view('client.index', compact('clients'));
    }

    // 2. Afficher le formulaire d'ajout
    public function create()
    {
        return view('client.create');
    }

    // 3. Enregistrer un nouveau client
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
        ]);

        Client::create($request->all());

        return redirect('/client')->with('success', 'Client créé avec succès !');
    }

    // 4. Afficher le formulaire de modification
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('client.edit', compact('client'));
    }

    // 5. Enregistrer les modifications
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $id,
        ]);

        $client->update($request->all());

        return redirect('/client')->with('success', 'Client mis à jour avec succès !');
    }

    // 6. Supprimer un client
    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return redirect('/client')->with('success', 'Client supprimé avec succès !');
    }
}