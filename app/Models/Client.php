<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';

    protected $fillable = ['nom_complet', 'whatsapp', 'commune_quartier'];

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'client_id');
    }
}
