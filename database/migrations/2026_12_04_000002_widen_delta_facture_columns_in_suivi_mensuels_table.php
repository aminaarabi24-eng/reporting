<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // "MT DELTA facturé LIE / WSF" deviennent du texte libre (OUI, NON ou autre)
        Schema::table('suivi_mensuels', function (Blueprint $table) {
            $table->string('mt_delta_facture', 100)->nullable()->change();
            $table->string('mt_delta_wsf_facture', 100)->nullable()->change();
        });
    }

    public function down(): void
    {
        // pas de retour en arrière nécessaire
    }
};