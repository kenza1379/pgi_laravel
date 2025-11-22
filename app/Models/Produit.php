<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'nom',
        'marque',
        'type',
        'couleur',
        'taille',
        'prix_achat',
        'prix_vente',
        // 'stock',  // 
        'description',
    ];

    // Relations futures (quand on fera les lignes d'achat / commande)
    public function lignesAchats()
    {
        return $this->hasMany(LigneAchat::class);
    }

    public function lignesCommandes()
    {
        return $this->hasMany(LigneCommande::class);
    }

    public function achatLignes()
    {
        return $this->hasMany(\App\Models\AchatLigne::class);
    }
}
