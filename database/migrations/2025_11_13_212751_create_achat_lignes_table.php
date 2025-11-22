<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achat_lignes', function (Blueprint $table) {
            $table->id();

            // Achat
            $table->foreignId('achat_id')->constrained()->onDelete('cascade');

            // Produit acheté
            $table->foreignId('produit_id')->constrained('produits')->onDelete('restrict');

            // Prix d'achat unitaire
            $table->decimal('prix_achat', 10, 2);

            // Quantité achetée
            $table->integer('quantite');

            // Total (prix_achat * quantite)
            $table->decimal('total', 10, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achat_lignes');
    }
};
