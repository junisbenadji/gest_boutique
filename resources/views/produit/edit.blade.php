<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="mb-0">Modifier le Produit : {{ $produit->designation }}</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="/produit/{{ $produit->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Référence du Produit</label>
                                <input type="text" name="reference" class="form-control" required value="{{ old('reference', $produit->reference) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Désignation (Nom)</label>
                                <input type="text" name="designation" class="form-control" required value="{{ old('designation', $produit->designation) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Prix Unitaire (FCFA)</label>
                                <input type="number" step="0.01" name="prix_unitaire" class="form-control" required value="{{ old('prix_unitaire', $produit->prix_unitaire) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Quantité en Stock</label>
                                <input type="number" name="quantite_stock" class="form-control" required value="{{ old('quantite_stock', $produit->quantite_stock) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $produit->description) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/produit" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-warning fw-bold text-dark">Enregistrer les modifications</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>