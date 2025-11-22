<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();         // Référence interne / SKU
            $table->string('nom');                         // Nom commercial
            $table->string('marque')->nullable();          // Marque du vélo
            $table->string('type')->nullable();            // VTT, Route, Ville, etc.
            $table->string('couleur')->nullable();
            $table->string('taille')->nullable();          // Taille cadre (S, M, L, 54, 56…)
            $table->decimal('prix_achat', 10, 2)->nullable(); // Prix fournisseur
            $table->decimal('prix_vente', 10, 2);          // Prix client
            $table->integer('stock')->default(0);          // Stock actuel
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
