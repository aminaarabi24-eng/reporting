<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Les montants du suivi acceptent aussi du texte (ex. « TRAITEMENT KYN »). */
    private array $columns = ['mt_attachement', 'montant_facture', 'delta_vf', 'delta_lie', 'delta_wsf'];

    public function up(): void
    {
        foreach ($this->columns as $column) {
            if (!Schema::hasColumn('suivi_mensuels', $column)) {
                continue;
            }

            Schema::table('suivi_mensuels', function (Blueprint $table) use ($column) {
                $table->string($column, 100)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // pas de retour en arrière (le texte ne peut pas redevenir un nombre)
    }
};