<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{
    protected $table = 'ligne_commandes';

    protected $fillable = [
        'commande_id', 'article_id', 'taille', 'quantite', 'prix_unitaire'
    ];

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
