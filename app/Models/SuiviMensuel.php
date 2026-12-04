<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuiviMensuel extends Model
{
    protected $table = 'suivi_mensuels';

    protected $fillable = [
        'societe',
        'type',
        'annee',
        'mois',

        'mt_attachement',
        'montant_facture',
        'delta_vf',

        'etat',
        'cq',
        'pct_validation',

        'mt90_compta',
        'ref_facture_90',

        'mt_delta_facture',
        'ref_facture_delta',

        'numero_commande',

        // B2B SAV / B2B RACC
        'delta_lie',
        'delta_wsf',
        'mt_delta_wsf_facture',
        'ref_facture_delta_wsf',
        'numero_commande_wsf',
    ];

    /**
     * MT validé VF = Montant facturé + DELTA VF
     */
    public function getMtValideAttribute(): float
    {
        $n = static fn ($v) => is_numeric($v) ? (float) $v : 0.0;

        return round($n($this->montant_facture) + $n($this->delta_vf), 2);
    }
}