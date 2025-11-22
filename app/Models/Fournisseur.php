<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'email', 'telephone', 'adresse', 'type'];

    public function achats()
    {
        return $this->hasMany(Achat::class);
    }

    public function produits()
    {
        return $this->hasMany(Produit::class);
    }
}
