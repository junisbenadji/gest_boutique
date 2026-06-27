<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="mb-0">Ajouter un Nouveau Produit</h3>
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

                        <form action="/produit" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Référence du Produit</label>
                                <input type="text" name="reference" class="form-control" placeholder="Ex: REF-100" required value="{{ old('reference') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Désignation (Nom)</label>
                                <input type="text" name="designation" class="form-control" required value="{{ old('designation') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Prix Unitaire (FCFA)</label>
                                <input type="number" step="0.01" name="prix_unitaire" class="form-control" required value="{{ old('prix_unitaire') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Quantité Initiale en Stock</label>
                                <input type="number" name="quantite_stock" class="form-control" required value="{{ old('quantite_stock') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/produit" class="btn btn-secondary">Retour</a>
                                <button type="submit" class="btn btn-warning fw-bold">Enregistrer le Produit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>