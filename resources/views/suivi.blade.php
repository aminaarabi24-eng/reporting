<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi mensuel - Reporting / Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=JetBrains+Mono:wght@700;800&display=swap');

        :root {
            --bg: #eef2f9;
            --white: #ffffff;
            --ink-900: #09132b;
            --ink-700: #1e2f52;
            --ink-500: #475b82;
            --ink-400: #7587a8;
            --line: #dbe3f2;
            --line-strong: #c0cde6;
            --navy: #0a1f52;
            --blue: #1a47d6;
            --blue-50: #ebf2ff;
            --blue-100: #d6e4ff;
            --green: #047857;
            --green-soft: #e6f7f1;
            --amber: #b45309;
            --amber-soft: #fef6e6;
            --rose: #be123c;
            --slate-soft: #e9eff7;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', -apple-system, 'Segoe UI', sans-serif;
            font-weight: 800;
            -webkit-font-smoothing: antialiased;
        }

        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background:
                radial-gradient(1000px 550px at 5% -5%, rgba(26, 71, 214, 0.14), transparent 60%),
                radial-gradient(900px 550px at 98% 100%, rgba(13, 148, 136, 0.12), transparent 60%),
                linear-gradient(rgba(26, 71, 214, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(26, 71, 214, 0.04) 1px, transparent 1px);
            background-size: auto, auto, 44px 44px, 44px 44px;
        }

        .wrap {
            position: relative;
            z-index: 2;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 16px 95px;
        }

        /* En-tête */
        .head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin: 0 4px 20px;
        }

        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--blue-50);
            border: 1.5px solid var(--blue-100);
            color: var(--blue);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .head h1 {
            margin: 12px 0 4px;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--ink-900);
        }

        .head h1 span { color: var(--blue); }
        .head p { margin: 0; font-size: 13.5px; font-weight: 800; color: var(--ink-500); }

        /* Outils & Boutons de filtre */
        .tools { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }

        .seg {
            display: inline-flex;
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 13px;
            padding: 4px;
            gap: 3px;
            box-shadow: 0 6px 18px -10px rgba(10, 31, 82, 0.25);
        }

        .seg a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
            color: var(--ink-700);
            text-decoration: none;
            transition: 0.18s;
        }

        .seg a:hover { background: var(--blue-50); color: var(--blue); }

        .seg a.on {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: #fff;
            box-shadow: 0 6px 14px -6px rgba(26, 71, 214, 0.75);
        }

        .seg.b2b a.on {
            background: linear-gradient(135deg, #065f46, #0d9488);
            box-shadow: 0 6px 14px -6px rgba(13, 148, 136, 0.75);
        }

        .seg .sp { width: 1px; background: var(--line-strong); margin: 5px 4px; }

        select.yr {
            padding: 10px 34px 10px 14px;
            border-radius: 13px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            font: 800 13.5px 'Plus Jakarta Sans', sans-serif;
            color: var(--ink-900);
            cursor: pointer;
            box-shadow: 0 6px 18px -10px rgba(10, 31, 82, 0.25);
        }

        /* Cartes KPI */
        .kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }

        .kpi {
            position: relative;
            overflow: hidden;
            padding: 18px 20px;
            background: var(--white);
            border: 1.5px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 10px 26px -16px rgba(10, 31, 82, 0.25);
        }

        .kpi::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: var(--c, var(--blue));
        }

        .kpi small {
            display: block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--ink-500);
            margin-bottom: 8px;
        }

        .kpi b {
            display: block;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--ink-900);
            font-variant-numeric: tabular-nums;
        }

        .kpi i { font-style: normal; font-size: 13px; color: var(--ink-500); font-weight: 800; margin-left: 4px; }
        .kpi .sub { margin-top: 5px; font-size: 12px; font-weight: 800; color: var(--ink-500); }

        /* Alertes & Légende */
        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 14px;
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 800;
        }

        .alert.ok { background: var(--green-soft); border: 1.5px solid #6ee7b7; color: var(--green); }
        .alert.ko { background: #fff1f2; border: 1.5px solid #fda4af; color: var(--rose); }

        .legend {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            align-items: center;
            margin: 0 4px 12px;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--ink-700);
        }

        .legend span { display: inline-flex; align-items: center; gap: 7px; }
        .legend i { display: inline-block; width: 22px; height: 15px; border-radius: 5px; border: 1.5px solid var(--line-strong); }
        .legend .l-in { background: #fff; }
        .legend .l-auto { background: #e8eef7; }
        .legend .l-dirty { background: #fef6e6; border-color: #f59e0b; }

        /* Tableau */
        .card {
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 16px;
            box-shadow: 0 16px 40px -20px rgba(10, 31, 82, 0.3);
            overflow: hidden;
            max-height: none;
        }

        table, table.b2b {
            width: 100%;
            min-width: 0;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
        }

        /* EN-TÊTE DU TABLEAU EN EXTRA-GRAS */
        thead th, thead tr.g1 th, thead tr.g2 th {
            position: static;
            background: #f1f5fc;
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 11px !important;
            font-weight: 900 !important;
            text-shadow: 0 0 0.6px currentColor; /* Renforce l'épaisseur du trait */
            letter-spacing: 0.4px;
            text-transform: uppercase;
            text-align: left;
            padding: 10px 6px;
            white-space: normal;
            line-height: 1.25;
            vertical-align: bottom;
            border-bottom: 1.5px solid var(--line-strong);
        }

        thead tr.g1 th {
            height: auto;
            text-align: center;
            font-size: 11.5px !important;
            font-weight: 900 !important;
            letter-spacing: 1px;
            border-bottom: 1.5px solid var(--line);
        }

        .gA { background: #e3edff !important; color: var(--blue) !important; }
        .gB { background: #dcfce7 !important; color: var(--green) !important; }
        .gC { background: #fef3c7 !important; color: var(--amber) !important; }
        .gD { background: #e6ecf5 !important; color: var(--ink-900) !important; }
        .gE { background: #ede9fe !important; color: #5b21b6 !important; }
        .gsep { border-left: 1.5px solid var(--line-strong); }
        th.r, td.r { text-align: right; }

        td {
            padding: 5px 4px;
            border-bottom: 1px solid var(--line);
            font-size: 12.5px;
            font-weight: 800;
            white-space: nowrap;
            background: var(--white);
            color: var(--ink-900);
        }

        tbody tr:hover td { background: #f4f8ff; }
        tbody tr:focus-within td { background: #ebf3ff; }
        tbody tr:focus-within td.mois { box-shadow: inset 4px 0 0 var(--blue); }
        tr.qs td { border-top: 2px solid var(--line-strong); }

        td.mois {
            position: static;
            min-width: 0;
            display: table-cell;
            font-weight: 800;
            color: var(--ink-900);
            padding-left: 10px;
            font-size: 12.5px;
            border-right: 1.5px solid var(--line);
            overflow: hidden;
            text-overflow: ellipsis;
        }

        thead th.mois { padding-left: 10px; }
        tr.has td.mois { box-shadow: inset 4px 0 0 var(--blue); }

        td.mois .q {
            display: inline-block;
            margin-left: 6px;
            padding: 2px 6px;
            border-radius: 6px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.5px;
            background: rgba(10, 31, 82, 0.1);
            color: var(--ink-700);
        }

        tr.q-1 td.mois { background: #e8f0ff; }
        tr.q-2 td.mois { background: #e3f9ee; }
        tr.q-3 td.mois { background: #fef5e0; }
        tr.q-4 td.mois { background: #efeafd; }

        td.num { text-align: right; font-variant-numeric: tabular-nums; font-size: 12.5px; font-weight: 800; }
        td.att { color: var(--blue); font-weight: 800; }
        td.val, td.auto { background: #e9eff8 !important; color: var(--ink-900); font-weight: 800; }
        td.auto { text-align: center; }
        .dash { color: var(--ink-400); font-weight: 800; }

        /* Champs de saisie (Inputs & Selects) en gras */
        input.f, select.f {
            width: 100%;
            min-width: 0;
            height: 33px;
            padding: 0 7px;
            border-radius: 8px;
            border: 1.5px solid var(--line-strong);
            background: #fff;
            box-shadow: inset 0 1px 2px rgba(10, 31, 82, 0.06);
            font: 800 12.5px 'Plus Jakarta Sans', sans-serif;
            color: var(--ink-900);
            transition: 0.15s;
        }

        input.f.m { min-width: 0; padding: 0 7px; text-align: right; font-variant-numeric: tabular-nums; }
        input.f::placeholder { color: #9eb0cf; font-weight: 700; }
        input.f:hover, select.f:hover { border-color: #7da4eb; }
        input.f:focus, select.f:focus {
            outline: none;
            border-color: var(--blue);
            background: #fff;
            box-shadow: 0 0 0 3px var(--blue-100);
        }

        input.f.m.txt { text-align: left; background: #fffbe6; border-color: #facc15; }
        input.f.dirty, select.f.dirty { background: #fef6e6; border-color: #f59e0b; }

        input.f[readonly], select.f[disabled] {
            background: #f1f5fb;
            cursor: default;
            color: var(--ink-700);
            opacity: 1;
            -webkit-appearance: none;
            appearance: none;
        }

        input.f[readonly]:hover, select.f[disabled]:hover { border-color: var(--line-strong); }

        select.f { cursor: pointer; font-weight: 800; }
        select.f[data-v="En cours"] { color: var(--blue); background: var(--blue-50); border-color: #93c5fd; }
        select.f[data-v="Clos"] { color: var(--green); background: var(--green-soft); border-color: #6ee7b7; }
        select.f[data-v="En attente"] { color: var(--amber); background: var(--amber-soft); border-color: #fcd34d; }
        select.f[data-v="OUI"] { color: var(--green); background: var(--green-soft); border-color: #6ee7b7; }
        select.f[data-v="NON"] { color: var(--rose); background: #fff1f2; border-color: #fda4af; }
        select.f[data-v="ND"] { color: var(--ink-700); background: var(--slate-soft); }
        select.f[disabled] { text-align: left; }

        /* Badges état */
        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            width: 100%;
            padding: 4px 6px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            background: transparent;
            color: var(--ink-400);
        }
        .badge[data-v="Clos"] { color: var(--green); background: var(--green-soft); border: 1px solid #6ee7b7; }
        .badge[data-v="En cours"] { color: var(--blue); background: var(--blue-50); border: 1px solid #93c5fd; }

        /* Pied de tableau (Totaux) */
        tfoot td, tfoot td.mois {
            position: static;
            background: #e3ebf8;
            color: var(--ink-900);
            font-weight: 900;
            text-shadow: 0 0 0.4px currentColor;
            font-size: 13px;
            border-top: 2px solid var(--line-strong);
            border-bottom: 0;
            padding: 11px 6px;
        }

        /* Barre d'enregistrement flottante */
        .savebar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 40;
            display: flex;
            justify-content: center;
            pointer-events: none;
        }

        .savebar-in {
            pointer-events: auto;
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 0 0 16px;
            padding: 11px 14px 11px 22px;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            border: 1.5px solid var(--line-strong);
            border-radius: 16px;
            box-shadow: 0 20px 44px -14px rgba(10, 31, 82, 0.45);
        }

        .state { display: flex; align-items: center; gap: 9px; font-size: 13.5px; font-weight: 800; color: var(--ink-700); }
        .dot { width: 10px; height: 10px; border-radius: 50%; background: var(--green); }
        .savebar.changed .dot { background: #f59e0b; animation: pulse 1.2s infinite; }
        .savebar.changed .state { color: var(--amber); }

        @keyframes pulse { 50% { opacity: 0.35; } }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 11px;
            border: 0;
            cursor: pointer;
            color: #fff;
            font: 800 13.5px 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            box-shadow: 0 10px 20px -8px rgba(26, 71, 214, 0.75);
            transition: 0.2s;
        }

        .btn:hover { filter: brightness(1.08); transform: translateY(-1px); }
        .btn:disabled { opacity: 0.45; cursor: not-allowed; transform: none; filter: none; }

        .note { margin: 14px 4px 0; font-size: 12.5px; font-weight: 800; color: var(--ink-500); line-height: 1.6; }

        @media(max-width: 1500px) { td.mois .q { display: none; } }
        @media(max-width: 1000px) { .kpis { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width: 520px) { .kpis { grid-template-columns: 1fr; } .head h1 { font-size: 24px; } }
    </style>
</head>
<body>
@php
    // Les montants peuvent être un nombre OU du texte libre (ex. « TRAITEMENT KYN »).
    $clean = fn ($v) => str_replace([' ', "\xc2\xa0", "\xe2\x80\xaf", '€'], '', (string) $v);
    $isNum = fn ($v) => $v !== null && $v !== '' && is_numeric(str_replace(',', '.', $clean($v)));
    $toNum = fn ($v) => $isNum($v) ? (float) str_replace(',', '.', $clean($v)) : 0.0;
    $nf    = fn ($v) => ($v === null || $v === '') ? '—' : ($isNum($v) ? number_format($toNum($v), 2, ',', ' ') : (string) $v);
    $raw   = fn ($v) => ($v === null || $v === '') ? '' : ($isNum($v) ? number_format($toNum($v), 2, ',', ' ') : (string) $v);
    $u   = auth()->user();
    $okK = ($u->role ?? '') === 'admin' || ($u->can_kyntus ?? false);
    $okT = ($u->role ?? '') === 'admin' || ($u->can_tesseo ?? false);

    $moisNoms = [1=>'Janvier',2=>'Février',3=>'Mars',4=>'Avril',5=>'Mai',6=>'Juin',7=>'Juillet',8=>'Août',9=>'Septembre',10=>'Octobre',11=>'Novembre',12=>'Décembre'];
    $savedType = $saved->get($activeType);
    $stdTypes  = array_values(array_diff($types, $b2bTypes));

    $tot = ['att' => 0, 'mf' => 0, 'dv' => 0, 'lie' => 0, 'wsf' => 0];
    foreach ($moisNoms as $m => $nom) {
        $r = $savedType ? $savedType->get($m) : null;
        $tot['att'] += $toNum($r->mt_attachement ?? null);
        $tot['mf']  += $toNum($r->montant_facture ?? null);
        $tot['dv']  += $toNum($r->delta_vf ?? null);
        $tot['lie'] += $toNum($r->delta_lie ?? null);
        $tot['wsf'] += $toNum($r->delta_wsf ?? null);
    }
    $totVal = $isB2b ? ($tot['lie'] + $tot['wsf']) : ($tot['mf'] + $tot['dv']);
    $taux = $tot['att'] > 0 ? round($totVal / $tot['att'] * 100, 1) : null;
    $socLabel = $societe === 'tesseo' ? 'Tisseo' : 'Kyntus';
    $ro  = $canEdit ? '' : 'readonly';
    $dis = $canEdit ? '' : 'disabled';
@endphp

<div class="bg" aria-hidden="true"></div>

@include('partials.topbar', ['active' => 'suivi', 'tbMax' => 2200])

<div class="wrap">
    <div class="head">
        <div>
            <span class="kicker"><i class="fa-solid fa-table-list"></i> Suivi mensuel</span>
            <h1>{{ $socLabel }} <span>· {{ $activeType }}</span> · {{ $annee }}</h1>
            <p>Attachement, facturation et validation mois par mois.</p>
        </div>

        <div class="tools">
            <div class="seg">
                @if($okK)
                    <a class="{{ $societe === 'kyntus' ? 'on' : '' }}" href="{{ route('suivi.index', ['societe' => 'kyntus', 'annee' => $annee, 'type' => $activeType]) }}"><i class="fa-solid fa-building"></i> Kyntus</a>
                @endif
                @if($okT)
                    <a class="{{ $societe === 'tesseo' ? 'on' : '' }}" href="{{ route('suivi.index', ['societe' => 'tesseo', 'annee' => $annee, 'type' => $activeType]) }}"><i class="fa-solid fa-city"></i> Tisseo</a>
                @endif
            </div>

            <div class="seg">
                @foreach($stdTypes as $t)
                    <a class="{{ $activeType === $t ? 'on' : '' }}" href="{{ route('suivi.index', ['societe' => $societe, 'annee' => $annee, 'type' => $t]) }}">{{ $t }}</a>
                @endforeach
            </div>

            <div class="seg b2b">
                @foreach($b2bTypes as $t)
                    <a class="{{ $activeType === $t ? 'on' : '' }}" href="{{ route('suivi.index', ['societe' => $societe, 'annee' => $annee, 'type' => $t]) }}"><i class="fa-solid fa-briefcase"></i> {{ $t }}</a>
                @endforeach
            </div>

            <select class="yr" onchange="location.href=this.value">
                @foreach($years as $y)
                    <option value="{{ route('suivi.index', ['societe' => $societe, 'annee' => $y, 'type' => $activeType]) }}" {{ (int) $y === (int) $annee ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <section class="kpis">
        <div class="kpi" style="--c:#1a47d6">
            <small>MT Attachement</small>
            <b id="k-att">{{ number_format($tot['att'], 2, ',', ' ') }}<i>€</i></b>
            <div class="sub">Saisie manuelle</div>
        </div>
        @if($isB2b)
            <div class="kpi" style="--c:#0d9488">
                <small>DELTA LIE</small>
                <b id="k-lie">{{ number_format($tot['lie'], 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">Cumul {{ $annee }}</div>
            </div>
            <div class="kpi" style="--c:#b45309">
                <small>DELTA WSF</small>
                <b id="k-wsf">{{ number_format($tot['wsf'], 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">Cumul {{ $annee }}</div>
            </div>
        @else
            <div class="kpi" style="--c:#0d9488">
                <small>Montant facturé</small>
                <b id="k-mf">{{ number_format($tot['mf'], 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">Cumul {{ $annee }}</div>
            </div>
            <div class="kpi" style="--c:#b45309">
                <small>DELTA VF</small>
                <b id="k-dv">{{ number_format($tot['dv'], 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">Écart de validation</div>
            </div>
        @endif
        <div class="kpi" style="--c:#047857">
            <small>MT validé VF</small>
            <b id="k-val">{{ number_format($totVal, 2, ',', ' ') }}<i>€</i></b>
            <div class="sub" id="k-taux">{{ $taux !== null ? $taux . ' % de l\'attachement' : 'Pas d\'attachement' }}</div>
        </div>
    </section>

    @if(session('success'))
        <div class="alert ok"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert ko">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>@foreach($errors->all() as $e){{ $e }}<br>@endforeach</span>
        </div>
    @endif

    @if($canEdit)
        <div class="legend">
            <span><i class="l-in"></i> Case à remplir</span>
            <span><i class="l-auto"></i> Calcul automatique (ne pas remplir)</span>
            <span><i class="l-dirty"></i> Modifié, pas encore enregistré</span>
            <span><i class="fa-solid fa-keyboard"></i> Entrée = ligne suivante</span>
        </div>
    @endif

    <form method="POST" action="{{ $canEdit ? route('suivi.save') : '#' }}" autocomplete="off" id="suiviForm" data-b2b="{{ $isB2b ? 1 : 0 }}">
        @csrf
        <datalist id="dl-delta"><option value="OUI"><option value="NON"><option value="ND"><option value="EN ATTENTE"></datalist>
        <input type="hidden" name="societe" value="{{ $societe }}">
        <input type="hidden" name="type" value="{{ $activeType }}">
        <input type="hidden" name="annee" value="{{ $annee }}">

        <div class="card">
            <table class="{{ $isB2b ? 'b2b' : '' }}">
                @if($isB2b)
                <colgroup>
                    <col style="width:8%"><col style="width:8%"><col style="width:7.5%"><col style="width:8%"><col style="width:8%"><col style="width:8%"><col style="width:5.5%">
                    <col style="width:7.5%"><col style="width:8.5%"><col style="width:7.5%"><col style="width:8.5%"><col style="width:7.5%"><col style="width:7.5%">
                </colgroup>
                @else
                <colgroup>
                    <col style="width:8%"><col style="width:9%"><col style="width:9%"><col style="width:9%"><col style="width:9%"><col style="width:6%"><col style="width:5%">
                    <col style="width:6%"><col style="width:6%"><col style="width:9%"><col style="width:6%"><col style="width:9%"><col style="width:9%">
                </colgroup>
                @endif
                <thead>
                @if($isB2b)
                    <tr class="g1">
                        <th class="mois gD" rowspan="2" style="top:0;vertical-align:bottom">Mois</th>
                        <th class="gA gsep" colspan="5">Facturation</th>
                        <th class="gB gsep" colspan="1">Validation</th>
                        <th class="gE gsep" colspan="4">Delta facturé</th>
                        <th class="gD gsep" colspan="2">Commandes</th>
                    </tr>
                    <tr class="g2">
                        <th class="r gsep">MT Attachement</th>
                        <th class="r">Montant facturé</th>
                        <th class="r">DELTA LIE</th>
                        <th class="r">DELTA WSF</th>
                        <th class="r">MT validé VF</th>
                        <th class="gsep">État</th>
                        <th class="gsep">MT DELTA facturé LIE ?</th>
                        <th>Réf. facture DELTA LIE</th>
                        <th>MT DELTA facturé WSF ?</th>
                        <th>Réf. facture DELTA WSF</th>
                        <th class="gsep">N° commande LIE</th>
                        <th>N° commande WSF</th>
                    </tr>
                @else
                    <tr class="g1">
                        <th class="mois gD" rowspan="2" style="top:0;vertical-align:bottom">Mois</th>
                        <th class="gA gsep" colspan="4">Facturation</th>
                        <th class="gB gsep" colspan="3">Validation</th>
                        <th class="gC gsep" colspan="2">Facture 90 %</th>
                        <th class="gD gsep" colspan="3">Delta &amp; commande</th>
                    </tr>
                    <tr class="g2">
                        <th class="r gsep">MT Attachement</th>
                        <th class="r">Montant facturé</th>
                        <th class="r">DELTA VF</th>
                        <th class="r">MT validé VF</th>
                        <th class="gsep">État</th>
                        <th>CQ</th>
                        <th>% validation</th>
                        <th class="gsep">MT 90 % compta</th>
                        <th>Réf. facture 90 %</th>
                        <th class="gsep">MT delta facturé</th>
                        <th>Réf. facture delta</th>
                        <th>N° commande</th>
                    </tr>
                @endif
                </thead>

                <tbody>
                @foreach($moisNoms as $m => $nom)
                    @php
                        $r   = $savedType ? $savedType->get($m) : null;
                        $a   = $r->mt_attachement ?? null;
                        $mf  = $r->montant_facture ?? null;
                        $dv  = $r->delta_vf ?? null;
                        $lie = $r->delta_lie ?? null;
                        $wsf = $r->delta_wsf ?? null;
                        if ($isB2b) {
                            $mv = ($isNum($lie) || $isNum($wsf)) ? round($toNum($lie) + $toNum($wsf), 2) : null;
                            $etatAuto = ($lie !== null && $wsf !== null) ? 'Clos' : (($lie !== null || $wsf !== null) ? 'En cours' : '');
                        } else {
                            $mv = ($isNum($mf) || $isNum($dv)) ? round($toNum($mf) + $toNum($dv), 2) : null;
                            $etatAuto = ($mf !== null && $dv !== null) ? 'Clos' : ($mf !== null ? 'En cours' : '');
                        }
                        $m90 = old("rows.$m.mt90_compta", $r->mt90_compta ?? '');
                        $mdl = old("rows.$m.mt_delta_facture", $r->mt_delta_facture ?? '');
                        $mdw = old("rows.$m.mt_delta_wsf_facture", $r->mt_delta_wsf_facture ?? '');
                    @endphp

                    <tr class="q-{{ (int) ceil($m / 3) }} {{ $m > 1 && $m % 3 === 1 ? 'qs' : '' }} {{ $a !== null ? 'has' : '' }}" data-row="{{ $m }}">
                        <td class="mois">{{ $nom }} <span class="q">T{{ (int) ceil($m / 3) }}</span></td>

                        <td class="gsep">
                            <input class="f m js-att" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][mt_attachement]" value="{{ old("rows.$m.mt_attachement", $raw($a)) }}" {{ $ro }}>
                        </td>
                        <td>
                            <input class="f m js-mf" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][montant_facture]" value="{{ old("rows.$m.montant_facture", $raw($mf)) }}" {{ $ro }}>
                        </td>

                        @if($isB2b)
                            <td><input class="f m js-lie" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][delta_lie]" value="{{ old("rows.$m.delta_lie", $raw($lie)) }}" {{ $ro }}></td>
                            <td><input class="f m js-wsf" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][delta_wsf]" value="{{ old("rows.$m.delta_wsf", $raw($wsf)) }}" {{ $ro }}></td>
                            <td class="num val js-val">{!! $mv !== null ? $nf($mv) : '<span class="dash">—</span>' !!}</td>
                            <td class="gsep auto"><span class="badge etat-auto" data-v="{{ $etatAuto }}">{{ $etatAuto !== '' ? $etatAuto : '—' }}</span></td>

                            <td class="gsep"><input class="f" list="dl-delta" type="text" maxlength="50" placeholder="OUI / NON…" name="rows[{{ $m }}][mt_delta_facture]" value="{{ old("rows.$m.mt_delta_facture", $r->mt_delta_facture ?? '') }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][ref_facture_delta]" value="{{ old("rows.$m.ref_facture_delta", $r->ref_facture_delta ?? '') }}" {{ $ro }}></td>
                            <td><input class="f" list="dl-delta" type="text" maxlength="50" placeholder="OUI / NON…" name="rows[{{ $m }}][mt_delta_wsf_facture]" value="{{ old("rows.$m.mt_delta_wsf_facture", $r->mt_delta_wsf_facture ?? '') }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][ref_facture_delta_wsf]" value="{{ old("rows.$m.ref_facture_delta_wsf", $r->ref_facture_delta_wsf ?? '') }}" {{ $ro }}></td>

                            <td class="gsep"><input class="f" type="text" name="rows[{{ $m }}][numero_commande]" value="{{ old("rows.$m.numero_commande", $r->numero_commande ?? '') }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][numero_commande_wsf]" value="{{ old("rows.$m.numero_commande_wsf", $r->numero_commande_wsf ?? '') }}" {{ $ro }}></td>
                        @else
                            <td><input class="f m js-dv" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][delta_vf]" value="{{ old("rows.$m.delta_vf", $raw($dv)) }}" {{ $ro }}></td>
                            <td class="num val js-val">{!! $mv !== null ? $nf($mv) : '<span class="dash">—</span>' !!}</td>
                            <td class="gsep auto"><span class="badge etat-auto" data-v="{{ $etatAuto }}">{{ $etatAuto !== '' ? $etatAuto : '—' }}</span></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][cq]" value="{{ old("rows.$m.cq", $r->cq ?? '') }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][pct_validation]" value="{{ old("rows.$m.pct_validation", $r->pct_validation ?? '') }}" {{ $ro }}></td>
                            <td class="gsep">
                                <select class="f" name="rows[{{ $m }}][mt90_compta]" data-v="{{ $m90 }}" {{ $dis }}>
                                    <option value=""></option>
                                    @foreach($ouinon as $o)<option value="{{ $o }}" {{ $m90 === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
                                </select>
                            </td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][ref_facture_90]" value="{{ old("rows.$m.ref_facture_90", $r->ref_facture_90 ?? '') }}" {{ $ro }}></td>
                            <td class="gsep">
                                <select class="f" name="rows[{{ $m }}][mt_delta_facture]" data-v="{{ $mdl }}" {{ $dis }}>
                                    <option value=""></option>
                                    @foreach($ouinon as $o)<option value="{{ $o }}" {{ $mdl === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
                                </select>
                            </td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][ref_facture_delta]" value="{{ old("rows.$m.ref_facture_delta", $r->ref_facture_delta ?? '') }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][numero_commande]" value="{{ old("rows.$m.numero_commande", $r->numero_commande ?? '') }}" {{ $ro }}></td>
                        @endif
                    </tr>
                @endforeach
                </tbody>

                <tfoot>
                <tr>
                    <td class="mois">Total {{ $annee }}</td>
                    <td class="num gsep" id="t-att">{{ number_format($tot['att'], 2, ',', ' ') }}</td>
                    <td class="num" id="t-mf">{{ number_format($tot['mf'], 2, ',', ' ') }}</td>
                    @if($isB2b)
                        <td class="num" id="t-lie">{{ number_format($tot['lie'], 2, ',', ' ') }}</td>
                        <td class="num" id="t-wsf">{{ number_format($tot['wsf'], 2, ',', ' ') }}</td>
                        <td class="num" id="t-val">{{ number_format($totVal, 2, ',', ' ') }}</td>
                        <td colspan="7"></td>
                    @else
                        <td class="num" id="t-dv">{{ number_format($tot['dv'], 2, ',', ' ') }}</td>
                        <td class="num" id="t-val">{{ number_format($totVal, 2, ',', ' ') }}</td>
                        <td colspan="8"></td>
                    @endif
                </tr>
                </tfoot>
            </table>
        </div>

        @if(!$canEdit)
            <p class="note"><i class="fa-solid fa-lock"></i> Lecture seule : seul l'administrateur peut modifier le suivi.</p>
        @endif

        <p class="note">
            « MT Attachement » est saisi manuellement pour chaque mois.
            @if($isB2b) MT validé VF = DELTA LIE + DELTA WSF. @else MT validé VF = Montant facturé + DELTA VF. @endif
            Exemple de montant : 3272156,63 (les espaces sont acceptés). Vous pouvez aussi écrire du texte dans ces cases (ex. TRAITEMENT KYN).
        </p>

        @if($canEdit)
            <div class="savebar" id="savebar">
                <div class="savebar-in">
                    <span class="state"><span class="dot"></span><span id="stateTxt">Aucune modification</span></span>
                    <button type="submit" class="btn" id="btnSave" disabled>
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer {{ $activeType }} {{ $annee }}
                    </button>
                </div>
            </div>
        @endif
    </form>
</div>

<script>
(function () {
    var form = document.getElementById('suiviForm');
    var B2B = form && form.dataset.b2b === '1';

    var fmt = function (n) {
        return n.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).replace(/[\u202f\u00a0]/g, ' ');
    };
    var clean = function (s) { return String(s || '').replace(/[\s\u00a0\u202f€]/g, '').replace(',', '.'); };
    var isNum = function (s) { return /^-?\d+(\.\d+)?$/.test(clean(s)); };
    var num = function (s) { return isNum(s) ? parseFloat(clean(s)) : 0; };
    var markTxt = function (i) { i.classList.toggle('txt', i.value.trim() !== '' && !isNum(i.value)); };
    var has = function (i) { return i && i.value.trim() !== ''; };
    var set = function (id, v, suf) { var e = document.getElementById(id); if (e) e.innerHTML = fmt(v) + (suf || ''); };

    function recalc() {
        var sa = 0, sm = 0, sd = 0, sl = 0, sw = 0;

        document.querySelectorAll('tbody tr[data-row]').forEach(function (tr) {
            var iAtt = tr.querySelector('.js-att'), iMf = tr.querySelector('.js-mf');
            var iDv = tr.querySelector('.js-dv'), iLie = tr.querySelector('.js-lie'), iWsf = tr.querySelector('.js-wsf');
            var cell = tr.querySelector('.js-val'), badge = tr.querySelector('.etat-auto');
            var etat = '', val = null;

            if (B2B) {
                if (isNum(iLie.value) || isNum(iWsf.value)) { val = num(iLie.value) + num(iWsf.value); }
                etat = has(iLie) && has(iWsf) ? 'Clos' : ((has(iLie) || has(iWsf)) ? 'En cours' : '');
                sl += num(iLie.value); sw += num(iWsf.value);
            } else {
                if (isNum(iMf.value) || isNum(iDv.value)) { val = num(iMf.value) + num(iDv.value); }
                etat = has(iMf) && has(iDv) ? 'Clos' : (has(iMf) ? 'En cours' : '');
                sd += num(iDv.value);
            }

            cell.innerHTML = val === null ? '<span class="dash">—</span>' : fmt(val);
            if (badge) { badge.dataset.v = etat; badge.textContent = etat || '—'; }
            sa += num(iAtt.value); sm += num(iMf.value);
        });

        var sv = B2B ? sl + sw : sm + sd;
        set('t-att', sa); set('t-mf', sm); set('t-dv', sd); set('t-lie', sl); set('t-wsf', sw); set('t-val', sv);
        set('k-att', sa, '<i>€</i>'); set('k-mf', sm, '<i>€</i>'); set('k-dv', sd, '<i>€</i>');
        set('k-lie', sl, '<i>€</i>'); set('k-wsf', sw, '<i>€</i>'); set('k-val', sv, '<i>€</i>');

        var t = document.getElementById('k-taux');
        if (t) t.textContent = sa > 0 ? (Math.round(sv / sa * 1000) / 10) + " % de l'attachement" : "Pas d'attachement";
    }

    var bar = document.getElementById('savebar'), btn = document.getElementById('btnSave'), txt = document.getElementById('stateTxt');
    function markChanged(el) {
        el.classList.add('dirty');
        if (bar && btn && txt) { bar.classList.add('changed'); btn.disabled = false; txt.textContent = 'Modifications non enregistrées'; }
    }

    document.querySelectorAll('input.f.m').forEach(function (i) {
        markTxt(i);
        i.addEventListener('focus', function () { if (isNum(i.value)) i.value = i.value.replace(/[\s\u00a0\u202f]/g, ''); });
        i.addEventListener('blur', function () { if (isNum(i.value)) i.value = fmt(num(i.value)); markTxt(i); recalc(); });
    });

    document.querySelectorAll('input.f:not([readonly]), select.f:not([disabled])').forEach(function (el) {
        el.addEventListener('input', function () { markChanged(el); if (el.classList.contains('m')) recalc(); });
        el.addEventListener('change', function () { if (el.tagName === 'SELECT') el.dataset.v = el.value; markChanged(el); });
    });

    if (form) {
        form.addEventListener('submit', function () {
            if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enregistrement...'; }
        });
    }
    window.addEventListener('beforeunload', function (e) {
        if (bar && bar.classList.contains('changed') && !(btn && btn.disabled && btn.textContent.indexOf('Enregistrement') > -1)) {
            e.preventDefault(); e.returnValue = '';
        }
    });

    // Entrée : descend à la même colonne, ligne suivante (comme Excel)
    document.querySelectorAll('tbody input.f').forEach(function (el) {
        el.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter') return;
            e.preventDefault();
            var td = el.closest('td'), tr = td.parentElement, idx = Array.prototype.indexOf.call(tr.children, td);
            var next = tr.nextElementSibling;
            var target = next && next.children[idx] && next.children[idx].querySelector('input.f:not([readonly])');
            if (target) { target.focus(); target.select(); }
        });
    });

    recalc();
})();
</script>
</body>
</html>