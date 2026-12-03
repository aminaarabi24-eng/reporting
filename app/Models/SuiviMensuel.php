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
    ];

    protected $casts = [
        'mt_attachement'  => 'float',
        'montant_facture' => 'float',
        'delta_vf'        => 'float',
    ];

    /**
     * MT validé VF = Montant facturé + DELTA VF
     */
    public function getMtValideAttribute(): float
    {
        return round(
            (float) $this->montant_facture +
            (float) $this->delta_vf,
            2
        );
    }
}
