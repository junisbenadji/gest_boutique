# 🏪 Application de Gestion de Boutique - M. Ali

Bienvenue dans l'application **Ges_Boutique**, un système de gestion commerciale et de facturation sur mesure développé avec le framework PHP **Laravel 12** et **Bootstrap 5**. 

Ce projet a été conçu pour automatiser l'activité de la boutique de Monsieur Ali : de l'enregistrement de ses clients à la gestion de ses stocks, jusqu'à la passation de commandes et la génération de factures imprimables (ou exportables en PDF).

---

## 📌 Fonctionnalités Principales (Du Début à la Fin)

L'application est structurée autour de 3 grands modules interconnectés :

### 1. 👥 Gestion des Clients (CRUD Complet)
* **Affichage :** Liste complète de tous les clients enregistrés.
* **Ajout :** Formulaire de saisie (Nom, Prénom, Téléphone, Adresse, Email unique).
* **Modification :** Possibilité de mettre à jour les coordonnées d'un client à tout moment.
* **Suppression :** Retrait sécurisé d'un client de la base de données avec boîte de dialogue de confirmation.

### 2. 📦 Gestion des Produits & Stocks (CRUD Complet)
* **Affichage :** Liste des articles avec leur référence unique, désignation, prix unitaire (FCFA) et quantité disponible en stock.
* **Ajout :** Enregistrement d'un nouvel article avec contrôle automatique d'unicité de la référence.
* **Modification & Suppression :** Ajustement des prix, des désignations ou retrait d'articles.

### 3. 🧾 Ventes, Commandes & Facturation (Le Cœur du Système)
* **Prise de commande intuitive :** Un formulaire permet de sélectionner un client (via une liste déroulante) et un produit disponible.
* **Calcul Automatique :** Le système multiplie automatiquement le prix unitaire du produit par la quantité saisie pour générer le montant global.
* **Gestion Intelligente des Stocks :** 
  * L'application bloque la vente si la quantité demandée est supérieure au stock disponible.
  * Lors de la validation, le stock du produit est **automatiquement décrémenté** en base de données.
* **Facture Imprimable Professionnelle :** Génération d'un reçu épuré avec un bouton d'impression qui formate la page (via `@media print`) pour une sortie papier propre ou une sauvegarde en **Format PDF**.

---

## 🛠️ Architecture Technique

* **Framework :** Laravel 12.62.0
* **Langage :** PHP 8.2.12
* **Base de données :** MySQL (via WampServer / XAMPP)
* **Design :** Bootstrap 5 (intégré via CDN pour une interface moderne et responsive)

---

## 🚀 Guide d'Installation et Configuration

Pour faire tourner cette application sur votre machine locale (Windows avec Git Bash), suivez ces étapes :

### 1. Cloner ou ouvrir le projet
Positionnez votre terminal dans le dossier du projet :
```bash
cd C:\Users\Administrateur\ges_boutique