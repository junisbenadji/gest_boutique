<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    // Autorise l'écriture de ces colonnes dans la base de données
    protected $fillable = ['reference', 'designation', 'prix_unitaire', 'quantite_stock', 'description'];
}