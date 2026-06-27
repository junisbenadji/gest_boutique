<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture FAC-{{ str_pad($commande->id, 4, '0', STR_PAD_LEFT) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Styles spécifiques pour l'impression */
        @media print {
            .no-print {
                display: none !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            body {
                background-color: #fff !important;
            }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        
        <!-- Boutons de navigation cachés lors de l'impression -->
        <div class="d-flex justify-content-between mb-4 no-print">
            <a href="/commande" class="btn btn-secondary">← Retour à l'historique</a>
            <button onclick="window.print();" class="btn btn-success fw-bold">🖨️ Imprimer la Facture</button>
        </div>

        <div class="card shadow p-4 bg-white">
            <!-- En-tête de la facture -->
            <div class="row mb-4">
                <div class="col-6">
                    <h2 class="text-danger fw-bold">BOUTIQUE M. ALI</h2>
                    <p class="text-muted mb-0">Vente de marchandises générales</p>
                    <p class="text-muted">N'Djamena, Tchad</p>
                </div>
                <div class="col-6 text-end">
                    <h3 class="fw-bold text-uppercase">Facture</h3>
                    <h5 class="text-secondary">N° FAC-{{ str_pad($commande->id, 4, '0', STR_PAD_LEFT) }}</h5>
                    <p class="mb-0"><strong>Date :</strong> {{ date('d/m/Y', strtotime($commande->date_commande)) }}</p>
                </div>
            </div>

            <hr>

            <!-- Informations du Client -->
            <div class="row my-4">
                <div class="col-6">
                    <p class="mb-1 text-muted text-uppercase fw-bold" style="font-size: 0.8rem;">Facturé à :</p>
                    <h5><strong>{{ $commande->client->nom }} {{ $commande->client->prenom }}</strong></h5>
                    <p class="mb-0">📞 Téléphone : {{ $commande->client->telephone }}</p>
                    <p class="mb-0">📍 Ville : {{ $commande->client->ville ?? 'Non spécifiée' }}</p>
                </div>
            </div>

            <!-- Tableau des Articles Commandés -->
            <table class="table table-bordered align-middle my-4">
                <thead class="table-dark">
                    <tr>
                        <th>Référence</th>
                        <th>Désignation de l'article</th>
                        <th class="text-center">Prix Unitaire</th>
                        <th class="text-center">Quantité</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commande->lignes as $ligne)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $ligne->produit->reference }}</span></td>
                            <td>{{ $ligne->produit->designation }}</td>
                            <td class="text-center">{{ number_format($ligne->prix_unitaire, 2) }} FCFA</td>
                            <td class="text-center">{{ $ligne->quantite }}</td>
                            <td class="text-end fw-bold">{{ number_format($ligne->prix_unitaire * $ligne->quantite, 2) }} FCFA</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Montant Total Écrit en Gros -->
            <div class="row justify-content-end mt-4">
                <div class="col-md-5">
                    <div class="p-3 bg-light border rounded text-end">
                        <h5 class="mb-1 text-secondary">NET À PAYER :</h5>
                        <h3 class="text-success fw-bold mb-0">{{ number_format($commande->montant_total, 2) }} FCFA</h3>
                    </div>
                </div>
            </div>

            <!-- Pied de page de la facture -->
            <div class="text-center mt-5 pt-4 border-top text-muted" style="font-size: 0.9rem;">
                <p>Merci pour votre confiance et à bientôt chez la Boutique M. Ali !</p>
            </div>
        </div>

    </div>
</body>
</html>