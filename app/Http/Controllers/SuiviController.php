<?php

namespace App\Http\Controllers;

use App\Models\SuiviMensuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SuiviController extends Controller
{
    private const TYPES = ['RACC', 'SAV', 'PRESTA', 'B2B SAV', 'B2B RACC'];
    private const B2B_TYPES = ['B2B SAV', 'B2B RACC'];
    private const SOCIETES = ['kyntus', 'tesseo'];
    private const ETATS = ['En cours', 'Clos', 'En attente'];
    private const OUINON = ['OUI', 'NON'];
    private const OUINONND = ['OUI', 'NON', 'ND'];

    /** Types disponibles par société : Tisseo n'a pas de B2B SAV. */
    private function typesFor(string $societe): array
    {
        return $societe === 'tesseo'
            ? array_values(array_diff(self::TYPES, ['B2B SAV']))
            : self::TYPES;
    }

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
        $this->requireAdmin();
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

        $types = $this->typesFor($societe);
        $type = strtoupper((string) $request->query('type', 'RACC'));
        if (!in_array($type, $types, true)) {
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
            'types'      => $types,
            'b2bTypes'   => array_values(array_intersect(self::B2B_TYPES, $types)),
            'isB2b'      => in_array($type, self::B2B_TYPES, true),
            'activeType' => $type,
            'saved'      => $saved,
            'etats'      => self::ETATS,
            'ouinon'     => self::OUINON,
            'ouinonnd'   => self::OUINONND,
            'canEdit'    => $u->role === 'admin',
        ]);
    }

    /** Enregistrer les données saisies dans le suivi mensuel. */
    public function save(Request $request)
    {
        $this->requireAdmin();

        $rows = (array) $request->input('rows', []);

        $request->validate([
            'societe' => ['required', 'in:kyntus,tesseo'],
            'type' => ['required', Rule::in(self::TYPES)],
            'annee' => ['required', 'integer', 'between:2000,2100'],
            'rows' => ['required', 'array'],
            'rows.*.mt_attachement' => ['nullable', 'string', 'max:100'],
            'rows.*.montant_facture' => ['nullable', 'string', 'max:100'],
            'rows.*.delta_vf' => ['nullable', 'string', 'max:100'],
            'rows.*.delta_lie' => ['nullable', 'string', 'max:100'],
            'rows.*.delta_wsf' => ['nullable', 'string', 'max:100'],
            'rows.*.cq' => ['nullable', 'string', 'max:20'],
            'rows.*.pct_validation' => ['nullable', 'string', 'max:20'],
            'rows.*.mt90_compta' => ['nullable', Rule::in(self::OUINONND)],
            'rows.*.ref_facture_90' => ['nullable', 'string', 'max:100'],
            'rows.*.mt_delta_facture' => ['nullable', 'string', 'max:50'],
            'rows.*.mt_delta_wsf_facture' => ['nullable', 'string', 'max:50'],
            'rows.*.ref_facture_delta_wsf' => ['nullable', 'string', 'max:100'],
            'rows.*.numero_commande_wsf' => ['nullable', 'string', 'max:100'],
            'rows.*.ref_facture_delta' => ['nullable', 'string', 'max:100'],
            'rows.*.numero_commande' => ['nullable', 'string', 'max:100'],
        ]);

        $societe = $this->checkSociete((string) $request->input('societe'));
        $type = (string) $request->input('type');
        abort_unless(in_array($type, $this->typesFor($societe), true), 422, 'Type non disponible pour cette société.');
        $annee = (int) $request->input('annee');

        // Montants : nombre OU texte libre (ex. « TRAITEMENT KYN »).
        // Un nombre est enregistré en format standard (3272156.63), un texte tel quel.
        $num = static function ($value) {
            if ($value === null) {
                return null;
            }
            $text = trim((string) $value);
            if ($text === '') {
                return null;
            }
            $compact = str_replace([' ', "\xc2\xa0", "\xe2\x80\xaf", '€'], '', $text);
            $compact = str_replace(',', '.', $compact);
            if (preg_match('/^-?\d{1,13}(\.\d{1,2})?$/', $compact)) {
                return $compact;
            }
            return $text;
        };

        $txt = static function ($value) {
            if ($value === null || trim((string) $value) === '') {
                return null;
            }
            return trim((string) $value);
        };

        $isB2b = in_array($type, self::B2B_TYPES, true);

        DB::transaction(function () use ($rows, $societe, $type, $annee, $num, $txt, $isB2b) {
            for ($month = 1; $month <= 12; $month++) {
                $row = $rows[$month] ?? [];

                $montantFacture = $num($row['montant_facture'] ?? null);
                $deltaVf = $num($row['delta_vf'] ?? null);
                $deltaLie = $num($row['delta_lie'] ?? null);
                $deltaWsf = $num($row['delta_wsf'] ?? null);

                if ($isB2b) {
                    // B2B : DELTA LIE + DELTA WSF = Clos ; un seul = En cours.
                    $etat = $deltaLie !== null && $deltaWsf !== null
                        ? 'Clos'
                        : (($deltaLie !== null || $deltaWsf !== null) ? 'En cours' : null);
                } else {
                    // État automatique : les deux montants = Clos ; montant facturé seul = En cours.
                    $etat = $montantFacture !== null && $deltaVf !== null
                        ? 'Clos'
                        : ($montantFacture !== null ? 'En cours' : null);
                }

                $data = [
                    // MT ATTACHEMENT saisi manuellement, sans lecture des exports.
                    'mt_attachement' => $num($row['mt_attachement'] ?? null),
                    'montant_facture' => $montantFacture,
                    'delta_vf' => $deltaVf,
                    'delta_lie' => $deltaLie,
                    'delta_wsf' => $deltaWsf,
                    'etat' => $etat,
                    'cq' => $txt($row['cq'] ?? null),
                    'pct_validation' => $txt($row['pct_validation'] ?? null),
                    'mt90_compta' => $txt($row['mt90_compta'] ?? null),
                    'ref_facture_90' => $txt($row['ref_facture_90'] ?? null),
                    'mt_delta_facture' => $txt($row['mt_delta_facture'] ?? null),
                    'ref_facture_delta' => $txt($row['ref_facture_delta'] ?? null),
                    'numero_commande' => $txt($row['numero_commande'] ?? null),
                    'mt_delta_wsf_facture' => $txt($row['mt_delta_wsf_facture'] ?? null),
                    'ref_facture_delta_wsf' => $txt($row['ref_facture_delta_wsf'] ?? null),
                    'numero_commande_wsf' => $txt($row['numero_commande_wsf'] ?? null),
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