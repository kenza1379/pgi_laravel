<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'date_commande', 'montant_total', 'statut'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'commande_produit')
                    ->withPivot('quantite', 'prix')
                    ->withTimestamps();
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }

    public function lignes()
    {
        return $this->hasMany(\App\Models\CommandeLigne::class);
    }


}
