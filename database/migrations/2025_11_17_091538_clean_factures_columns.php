<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('factures', function (Blueprint $table) {

            // ❌ Supprimer l’ancienne colonne montant (qui cause le conflit)
            if (Schema::hasColumn('factures', 'montant')) {
                $table->dropColumn('montant');
            }

            // ✔️ Garantir que montant_total existe
            if (!Schema::hasColumn('factures', 'montant_total')) {
                $table->decimal('montant_total', 10, 2)->after('date_facture');
            }

            // ✔️ Garantir client_id
            if (!Schema::hasColumn('factures', 'client_id')) {
                $table->unsignedBigInteger('client_id')->after('commande_id');
            }
        });
    }

    public function down()
    {
        Schema::table('factures', function (Blueprint $table) {
            if (!Schema::hasColumn('factures', 'montant')) {
                $table->decimal('montant', 10, 2)->nullable();
            }
        });
    }
};
