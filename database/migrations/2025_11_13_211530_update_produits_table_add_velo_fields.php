<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {

            // Ajout de référence (obligatoire pour la suite du PGI)
            if (!Schema::hasColumn('produits', 'reference')) {
                $table->string('reference')->unique()->after('id');
            }

            // Ajout de marque
            if (!Schema::hasColumn('produits', 'marque')) {
                $table->string('marque')->nullable()->after('nom');
            }

            // Ajout de couleur
            if (!Schema::hasColumn('produits', 'couleur')) {
                $table->string('couleur')->nullable()->after('type');
            }

            // Ajout de taille cadre
            if (!Schema::hasColumn('produits', 'taille')) {
                $table->string('taille')->nullable()->after('couleur');
            }

            // Prix d'achat
            if (!Schema::hasColumn('produits', 'prix_achat')) {
                $table->decimal('prix_achat', 10, 2)->nullable()->after('prix');
            }

            // Prix de vente (remplace ton ancien prix)
            if (Schema::hasColumn('produits', 'prix')) {
                $table->renameColumn('prix', 'prix_vente');
            }

            // Stock (renomme ton ancienne colonne)
            if (Schema::hasColumn('produits', 'quantite_stock')) {
                $table->renameColumn('quantite_stock', 'stock');
            }

            // Description
            if (!Schema::hasColumn('produits', 'description')) {
                $table->text('description')->nullable()->after('stock');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {

            if (Schema::hasColumn('produits', 'reference')) {
                $table->dropColumn('reference');
            }
            if (Schema::hasColumn('produits', 'marque')) {
                $table->dropColumn('marque');
            }
            if (Schema::hasColumn('produits', 'couleur')) {
                $table->dropColumn('couleur');
            }
            if (Schema::hasColumn('produits', 'taille')) {
                $table->dropColumn('taille');
            }
            if (Schema::hasColumn('produits', 'prix_achat')) {
                $table->dropColumn('prix_achat');
            }
            if (Schema::hasColumn('produits', 'description')) {
                $table->dropColumn('description');
            }

            // On renomme dans l'autre sens
            if (Schema::hasColumn('produits', 'prix_vente')) {
                $table->renameColumn('prix_vente', 'prix');
            }
            if (Schema::hasColumn('produits', 'stock')) {
                $table->renameColumn('stock', 'quantite_stock');
            }
        });
    }
};
