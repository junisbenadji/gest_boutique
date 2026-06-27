<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{
    protected $fillable = ['commande_id', 'produit_id', 'quantite', 'prix_unitaire'];

    // Une ligne appartient à une commande
    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    // Une ligne est liée à un produit
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}