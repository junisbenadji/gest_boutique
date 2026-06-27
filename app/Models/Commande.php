<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = ['client_id', 'date_commande', 'montant_total'];

    // Une commande appartient à un seul client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Une commande possède plusieurs lignes de commande
    public function lignes()
    {
        return $this->hasMany(LigneCommande::class);
    }
}