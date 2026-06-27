<?php

namespace App\Models; // <- IMPORTANT : Il doit y avoir uniquement App\Models (sans "\Client")

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    // Autorise Laravel à remplir ces colonnes lors de la soumission du formulaire
    protected $fillable = ['nom', 'prenom', 'telephone', 'adresse', 'email'];
}