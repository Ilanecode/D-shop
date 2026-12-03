<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';

    protected $fillable = [
        'nom', 'categorie', 'prix', 'tailles', 'stock', 'photo', 'description', 'meilleure_vente'
    ];

    protected $casts = [
        'tailles' => 'array',
        'meilleure_vente' => 'boolean',
    ];
}