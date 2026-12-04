<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suivi_mensuels', function (Blueprint $table) {
            if (!Schema::hasColumn('suivi_mensuels', 'delta_lie')) {
                $table->decimal('delta_lie', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('suivi_mensuels', 'delta_wsf')) {
                $table->decimal('delta_wsf', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('suivi_mensuels', 'mt_delta_wsf_facture')) {
                $table->string('mt_delta_wsf_facture', 20)->nullable();
            }
            if (!Schema::hasColumn('suivi_mensuels', 'ref_facture_delta_wsf')) {
                $table->string('ref_facture_delta_wsf', 100)->nullable();
            }
            if (!Schema::hasColumn('suivi_mensuels', 'numero_commande_wsf')) {
                $table->string('numero_commande_wsf', 100)->nullable();
            }
        });

        // La colonne "type" doit accepter « B2B SAV » et « B2B RACC »
        try {
            Schema::table('suivi_mensuels', function (Blueprint $table) {
                $table->string('type', 30)->change();
            });
        } catch (\Throwable $e) {
            // déjà un string assez long : rien à faire
        }
    }

    public function down(): void
    {
        Schema::table('suivi_mensuels', function (Blueprint $table) {
            foreach (['delta_lie', 'delta_wsf', 'mt_delta_wsf_facture', 'ref_facture_delta_wsf', 'numero_commande_wsf'] as $c) {
                if (Schema::hasColumn('suivi_mensuels', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};