<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des Commandes</title>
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
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Historique des Ventes & Commandes</h2>
                <div>
                    <a href="/client" class="btn btn-outline-light me-2">Clients</a>
                    <a href="/produit" class="btn btn-outline-light me-2">Produits</a>
                    <a href="/commande/create" class="btn btn-light fw-bold text-danger">+ Nouvelle Commande</a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Numéro de Facture</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Montant Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($commandes as $commande)
                            <tr>
                                <td><strong>FAC-{{ str_pad($commande->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                                <td>{{ date('d/m/Y', strtotime($commande->date_commande)) }}</td>
                                <td>{{ $commande->client->nom }} {{ $commande->client->prenom }}</td>
                                <td class="text-end fw-bold text-success">{{ number_format($commande->montant_total, 2) }} FCFA</td>
                                <td>
                                    <a href="/commande/{{ $commande->id }}" class="btn btn-sm btn-primary">Voir / Imprimer la Facture</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Aucune commande passée pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>