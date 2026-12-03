<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suivi_mensuels', function (Blueprint $table) {
            $table->id();

            $table->string('societe', 20);
            $table->string('type', 10);            // RACC | SAV | PRESTA
            $table->unsignedSmallInteger('annee');
            $table->unsignedTinyInteger('mois');   // 1..12

            // Saisie manuelle (MT Attachement et MT validé VF sont calculés, pas stockés)
            $table->decimal('montant_facture', 15, 2)->nullable();
            $table->decimal('delta_vf', 15, 2)->nullable();

            $table->string('etat', 30)->nullable();
            $table->string('cq', 20)->nullable();
            $table->string('pct_validation', 20)->nullable();
            $table->string('mt90_compta', 10)->nullable();        // OUI / NON
            $table->string('ref_facture_90', 100)->nullable();
            $table->string('mt_delta_facture', 10)->nullable();   // OUI / NON
            $table->string('ref_facture_delta', 100)->nullable();
            $table->string('numero_commande', 100)->nullable();

            $table->timestamps();

            $table->unique(['societe', 'type', 'annee', 'mois'], 'suivi_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suivi_mensuels');
    }
};