<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Passer une Commande</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h3 class="mb-0">Enregistrer une Nouvelle Vente</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="/commande" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Sélectionner le Client</label>
                                <select name="client_id" class="form-select" required>
                                    <option value="">-- Choisir un client --</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Date de la Commande</label>
                                <input type="date" name="date_commande" class="form-control" required value="{{ date('Y-m-d') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Sélectionner le Produit</label>
                                <select name="produit_id" class="form-select" required>
                                    <option value="">-- Choisir un article --</option>
                                    @foreach($produits as $produit)
                                        <option value="{{ $produit->id }}">{{ $produit->designation }} (Ref: {{ $produit->reference }}) - {{ number_format($produit->prix_unitaire, 0) }} FCFA [Stock: {{ $produit->quantite_stock }}]</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Quantité Commandée</label>
                                <input type="number" name="quantite" class="form-control" min="1" value="1" required>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/commande" class="btn btn-secondary">Retour</a>
                                <button type="submit" class="btn btn-danger fw-bold">Valider la Commande</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>