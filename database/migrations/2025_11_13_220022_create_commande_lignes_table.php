<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commande_lignes', function (Blueprint $table) {
            $table->id();

            // Lien vers la commande
            $table->foreignId('commande_id')->constrained()->onDelete('cascade');

            // Produit vendu
            $table->foreignId('produit_id')->constrained('produits')->onDelete('restrict');

            // Prix au moment de la vente
            $table->decimal('prix_vente', 10, 2);

            // Quantité vendue
            $table->integer('quantite');

            // Total = prix_vente * quantité
            $table->decimal('total', 10, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commande_lignes');
    }
};
