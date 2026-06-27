<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Boutique - Produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Barre de Navigation Globale -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger" href="/commande">🏪 BOUTIQUE M. ALI</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link px-3 fw-bold" href="/client">👥 Gestion Clients</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 fw-bold" href="/produit">📦 Gestion Produits</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 fw-bold text-white bg-danger rounded" href="/commande">🧾 Ventes & Commandes</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Gestion des Produits (M. Ali)</h2>
                <div>
                    <a href="/client" class="btn btn-outline-light me-2">Espace Clients</a>
                    <a href="/produit/create" class="btn btn-warning fw-bold text-dark">+ Ajouter un Produit</a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th>Prix Unitaire</th>
                            <th>Quantité en Stock</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produits as $produit)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $produit->reference }}</span></td>
                                <td>{{ $produit->designation }}</td>
                                <td>{{ number_format($produit->prix_unitaire, 2) }} FCFA</td>
                                <td>{{ $produit->quantite_stock }}</td>
                                <td>{{ $produit->description ?? 'Aucune' }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="/produit/{{ $produit->id }}/edit" class="btn btn-sm btn-warning">Modifier</a>
                                        
                                        <form action="/produit/{{ $produit->id }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce produit ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Aucun produit en stock actuellement.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>