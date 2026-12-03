<?php

namespace App\Http\Controllers;

use App\Models\SuiviMensuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuiviController extends Controller
{
    private const TYPES = ['RACC', 'SAV', 'PRESTA'];
    private const SOCIETES = ['kyntus', 'tesseo'];
    private const ETATS = ['En cours', 'Clos', 'En attente'];
    private const OUINON = ['OUI', 'NON'];

    private function requireUser(): void
    {
        $u = auth()->user();

        abort_unless(
            $u && $u->is_active && in_array($u->role, ['admin', 'user'], true),
            403,
            'Accès non autorisé.'
        );
    }

    private function requireAdmin(): void
    {
        $u = auth()->user();

        abort_unless(
            $u && $u->is_active && $u->role === 'admin',
            403,
            'Action réservée à l’administrateur.'
        );
    }

    private function checkSociete(string $societe): string
    {
        $societe = strtolower(trim($societe));

        abort_unless(
            in_array($societe, self::SOCIETES, true),
            404,
            'Société invalide.'
        );

        $u = auth()->user();

        if ($u && $u->role !== 'admin') {
            $ok = $societe === 'kyntus'
                ? (bool) $u->can_kyntus
                : (bool) $u->can_tesseo;

            abort_unless($ok, 403, 'Vous n’avez pas accès à cette société.');
        }

        return $societe;
    }

    /** Afficher le suivi mensuel. MT ATTACHEMENT provient uniquement de la saisie manuelle. */
    public function index(Request $request)
    {
        $this->requireUser();
        $u = auth()->user();

        if ($u->role === 'admin' || $u->can_kyntus) {
            $default = 'kyntus';
        } elseif ($u->can_tesseo) {
            $default = 'tesseo';
        } else {
            abort(403, 'Aucune société ne vous est attribuée.');
        }

        $societe = $this->checkSociete((string) $request->query('societe', $default));

        // Les années disponibles viennent uniquement des données du suivi sauvegardées.
        $savedYears = SuiviMensuel::where('societe', $societe)
            ->distinct()
            ->pluck('annee')
            ->map(fn ($year) => (int) $year)
            ->all();

        $years = array_values(array_unique(array_merge($savedYears, [(int) date('Y')])));
        rsort($years);

        $annee = (int) $request->query('annee', date('Y'));
        if (!in_array($annee, $years, true)) {
            $annee = (int) date('Y');
        }

        $type = strtoupper((string) $request->query('type', 'RACC'));
        if (!in_array($type, self::TYPES, true)) {
            $type = 'RACC';
        }

        $saved = SuiviMensuel::where('societe', $societe)
            ->where('annee', $annee)
            ->get()
            ->groupBy('type')
            ->map(fn ($group) => $group->keyBy('mois'));

        return view('suivi', [
            'societe'    => $societe,
            'annee'      => $annee,
            'years'      => $years,
            'types'      => self::TYPES,
            'activeType' => $type,
            'saved'      => $saved,
            'etats'      => self::ETATS,
            'ouinon'     => self::OUINON,
            'canEdit'    => $u->role === 'admin',
        ]);
    }

    /** Enregistrer les données saisies dans le suivi mensuel. */
    public function save(Request $request)
    {
        $this->requireAdmin();

        $clean = static function ($value) {
            return str_replace(
                [' ', "\xc2\xa0", "\xe2\x80\xaf", '€'],
                '',
                (string) $value
            );
        };

        $rows = (array) $request->input('rows', []);
        foreach ($rows as $month => $row) {
            foreach (['mt_attachement', 'montant_facture', 'delta_vf'] as $field) {
                $rows[$month][$field] = $clean($row[$field] ?? '');
            }
        }
        $request->merge(['rows' => $rows]);

        $request->validate([
            'societe' => ['required', 'in:kyntus,tesseo'],
            'type' => ['required', 'in:RACC,SAV,PRESTA'],
            'annee' => ['required', 'integer', 'between:2000,2100'],
            'rows' => ['required', 'array'],
            'rows.*.mt_attachement' => ['nullable', 'regex:/^-?\d{1,13}([.,]\d{1,2})?$/'],
            'rows.*.montant_facture' => ['nullable', 'regex:/^-?\d{1,13}([.,]\d{1,2})?$/'],
            'rows.*.delta_vf' => ['nullable', 'regex:/^-?\d{1,13}([.,]\d{1,2})?$/'],
            'rows.*.cq' => ['nullable', 'string', 'max:20'],
            'rows.*.pct_validation' => ['nullable', 'string', 'max:20'],
            'rows.*.mt90_compta' => ['nullable', 'in:' . implode(',', self::OUINON)],
            'rows.*.ref_facture_90' => ['nullable', 'string', 'max:100'],
            'rows.*.mt_delta_facture' => ['nullable', 'in:' . implode(',', self::OUINON)],
            'rows.*.ref_facture_delta' => ['nullable', 'string', 'max:100'],
            'rows.*.numero_commande' => ['nullable', 'string', 'max:100'],
        ], [
            'rows.*.mt_attachement.regex' => 'MT ATTACHEMENT invalide. Exemple : 3559778,73.',
            'rows.*.montant_facture.regex' => 'Montant facturé invalide.',
            'rows.*.delta_vf.regex' => 'DELTA VF invalide.',
        ]);

        $societe = $this->checkSociete((string) $request->input('societe'));
        $type = (string) $request->input('type');
        $annee = (int) $request->input('annee');

        $num = static function ($value) {
            if ($value === null || $value === '') {
                return null;
            }
            return (float) str_replace(',', '.', (string) $value);
        };

        $txt = static function ($value) {
            if ($value === null || trim((string) $value) === '') {
                return null;
            }
            return trim((string) $value);
        };

        DB::transaction(function () use ($rows, $societe, $type, $annee, $num, $txt) {
            for ($month = 1; $month <= 12; $month++) {
                $row = $rows[$month] ?? [];

                $montantFacture = $num($row['montant_facture'] ?? null);
                $deltaVf = $num($row['delta_vf'] ?? null);

                // État automatique : les deux montants = Clos ; montant facturé seul = En cours.
                $etat = $montantFacture !== null && $deltaVf !== null
                    ? 'Clos'
                    : ($montantFacture !== null ? 'En cours' : null);

                $data = [
                    // MT ATTACHEMENT saisi manuellement, sans lecture des exports.
                    'mt_attachement' => $num($row['mt_attachement'] ?? null),
                    'montant_facture' => $montantFacture,
                    'delta_vf' => $deltaVf,
                    'etat' => $etat,
                    'cq' => $txt($row['cq'] ?? null),
                    'pct_validation' => $txt($row['pct_validation'] ?? null),
                    'mt90_compta' => $txt($row['mt90_compta'] ?? null),
                    'ref_facture_90' => $txt($row['ref_facture_90'] ?? null),
                    'mt_delta_facture' => $txt($row['mt_delta_facture'] ?? null),
                    'ref_facture_delta' => $txt($row['ref_facture_delta'] ?? null),
                    'numero_commande' => $txt($row['numero_commande'] ?? null),
                ];

                $key = [
                    'societe' => $societe,
                    'type' => $type,
                    'annee' => $annee,
                    'mois' => $month,
                ];

                if (count(array_filter($data, fn ($value) => $value !== null)) === 0) {
                    SuiviMensuel::where($key)->delete();
                    continue;
                }

                SuiviMensuel::updateOrCreate($key, $data);
            }
        });

        return redirect()
            ->route('suivi.index', [
                'societe' => $societe,
                'annee' => $annee,
                'type' => $type,
            ])
            ->with('success', "Suivi {$type} {$annee} enregistré avec succès.");
    }
}
