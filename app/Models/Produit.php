<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'prix',
        'stock',
    ];

    public function commandes()
    {
        return $this->belongsToMany(Commande::class, 'details_commandes')
                    ->withPivot(['quantite', 'prix_unitaire'])
                    ->withTimestamps();
    }
}
