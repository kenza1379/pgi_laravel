<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MouvementStock extends Model
{
    use HasFactory;

    protected $fillable = ['produit_id', 'type_mouvement', 'quantite', 'description', 'date_mouvement'];

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
