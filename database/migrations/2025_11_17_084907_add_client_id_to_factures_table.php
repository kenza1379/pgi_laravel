<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->unsignedBigInteger('client_id')->after('commande_id');
        });
    }
    
    public function down()
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->dropColumn('client_id');
        });
    }
    
};
