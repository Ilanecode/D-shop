<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $table = 'commandes';

    protected $fillable = [
        'reference', 'client_id', 'montant_total', 'mode_paiement', 'statut'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function lignes()
    {
        return $this->hasMany(LigneCommande::class, 'commande_id');
    }
}
