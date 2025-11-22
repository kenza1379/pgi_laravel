<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('factures', function (Blueprint $table) {

            // Ajouter client_id si manque
            if (!Schema::hasColumn('factures', 'client_id')) {
                $table->unsignedBigInteger('client_id')->after('commande_id');
            }

            // Ajouter montant_total si manque
            if (!Schema::hasColumn('factures', 'montant_total')) {
                $table->decimal('montant_total', 10, 2)->after('date_facture');
            }
        });
    }

    public function down()
    {
        Schema::table('factures', function (Blueprint $table) {
            if (Schema::hasColumn('factures', 'client_id')) {
                $table->dropColumn('client_id');
            }
            if (Schema::hasColumn('factures', 'montant_total')) {
                $table->dropColumn('montant_total');
            }
        });
    }
};
