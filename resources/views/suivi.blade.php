<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi mensuel - Reporting / Dashboard</title>
    <style>
        :root{
            --bg:#f3f6fc;--white:#fff;--ink-900:#0b1c3f;--ink-700:#33486e;--ink-500:#64789c;--ink-400:#8a9bb8;
            --line:#e3eaf6;--line-strong:#cfdaee;--navy:#0f2a66;--blue:#1d4ed8;--blue-50:#eff5ff;--blue-100:#dbe8ff;
            --green:#059669;--green-soft:#ecfdf5;--amber:#b45309;--amber-soft:#fffbeb;--rose:#e11d48;--slate-soft:#f1f5f9;
        }
        *{box-sizing:border-box}
        html,body{margin:0;min-height:100vh;background:var(--bg);color:var(--ink-900);font-family:'Inter',-apple-system,'Segoe UI',sans-serif;-webkit-font-smoothing:antialiased}
        .bg{position:fixed;inset:0;z-index:0;pointer-events:none;
            background:radial-gradient(900px 500px at 8% -5%,rgba(59,130,246,.14),transparent 60%),
                       radial-gradient(800px 500px at 100% 100%,rgba(20,184,166,.10),transparent 60%),
                       linear-gradient(rgba(29,78,216,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(29,78,216,.04) 1px,transparent 1px);
            background-size:auto,auto,48px 48px,48px 48px}
        .wrap{position:relative;z-index:2;max-width:1500px;margin:0 auto;padding:0 24px 90px}
        .head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:0 4px 18px}
        .kicker{display:inline-flex;align-items:center;gap:8px;padding:5px 12px;border-radius:999px;background:var(--blue-50);border:1px solid var(--blue-100);color:var(--blue);font-family:'JetBrains Mono',monospace;font-size:10px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase}
        .head h1{margin:12px 0 4px;font-family:'Manrope',sans-serif;font-size:30px;font-weight:800;letter-spacing:-.7px}
        .head h1 span{color:var(--blue)}
        .head p{margin:0;font-size:13px;color:var(--ink-500)}
        .tools{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
        .seg{display:inline-flex;background:var(--white);border:1px solid var(--line);border-radius:12px;padding:3px;gap:2px;box-shadow:0 6px 16px -12px rgba(15,42,102,.3)}
        .seg a{display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:700;color:var(--ink-700);text-decoration:none;transition:.18s}
        .seg a:hover{background:var(--blue-50);color:var(--blue)}
        .seg a.on{background:linear-gradient(135deg,var(--navy),var(--blue));color:#fff;box-shadow:0 8px 16px -8px rgba(29,78,216,.7)}
        select.yr{padding:10px 34px 10px 14px;border-radius:12px;border:1px solid var(--line);background:var(--white);font:700 13px 'Inter',sans-serif;color:var(--ink-700);cursor:pointer;box-shadow:0 6px 16px -12px rgba(15,42,102,.3)}
        .kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
        .kpi{position:relative;overflow:hidden;padding:16px 18px;background:var(--white);border:1px solid var(--line);border-radius:16px;box-shadow:0 10px 26px -18px rgba(15,42,102,.25)}
        .kpi::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:var(--c,var(--blue))}
        .kpi small{display:block;font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:1.2px;text-transform:uppercase;color:var(--ink-400);margin-bottom:8px}
        .kpi b{display:block;font-family:'Manrope',sans-serif;font-size:22px;font-weight:800;letter-spacing:-.4px;font-variant-numeric:tabular-nums}
        .kpi i{font-style:normal;font-size:12px;color:var(--ink-500);font-weight:600;margin-left:3px}
        .kpi .sub{margin-top:4px;font-size:11.5px;color:var(--ink-500)}
        .alert{display:flex;align-items:center;gap:10px;margin:0 0 14px;padding:12px 16px;border-radius:12px;font-size:13px;font-weight:600}
        .alert.ok{background:var(--green-soft);border:1px solid #a7f3d0;color:var(--green)}
        .alert.ko{background:#fff1f2;border:1px solid #fecdd3;color:#be123c}
        .card{background:var(--white);border:1px solid var(--line);border-radius:18px;box-shadow:0 14px 36px -20px rgba(15,42,102,.28);overflow:auto;max-height:calc(100vh - 140px)}
        table{width:100%;border-collapse:separate;border-spacing:0;min-width:1380px}
        thead th{position:sticky;z-index:3;background:#f7f9fd;color:var(--ink-500);font-size:10.5px;font-weight:700;letter-spacing:.9px;text-transform:uppercase;text-align:left;padding:10px 8px;white-space:nowrap;border-bottom:1px solid var(--line-strong)}
        thead tr.g1 th{top:0;height:34px;text-align:center;font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:1.4px;color:var(--ink-700);border-bottom:1px solid var(--line)}
        thead tr.g2 th{top:34px}
        .gA{background:#eef4ff!important;color:var(--blue)!important}
        .gB{background:#ecfdf5!important;color:var(--green)!important}
        .gC{background:#fffbeb!important;color:var(--amber)!important}
        .gD{background:#f1f5f9!important}
        .gsep{border-left:1px solid var(--line-strong)}
        th.r,td.r{text-align:right}
        td{padding:5px 6px;border-bottom:1px solid var(--line);font-size:13px;white-space:nowrap;background:var(--white)}
        tbody tr:hover td{background:#f9fbff}
        td.mois{position:sticky;left:0;z-index:2;min-width:118px;font-weight:700;color:var(--ink-700);padding-left:16px;border-right:1px solid var(--line)}
        thead th.mois{left:0;z-index:5;padding-left:16px}
        tr.has td.mois{box-shadow:inset 4px 0 0 var(--blue)}
        td.num{text-align:right;font-variant-numeric:tabular-nums}
        td.att{color:var(--blue);font-weight:700}
        td.val{font-weight:800;color:var(--ink-900);background:#fafcff}
        .dash{color:var(--ink-400);font-weight:500}
        input.f,select.f{width:100%;min-width:90px;height:34px;padding:0 9px;border-radius:8px;border:1px solid transparent;background:transparent;font:500 13px 'Inter',sans-serif;color:var(--ink-900);transition:.15s}
        input.f.m{min-width:126px;text-align:right;font-variant-numeric:tabular-nums}
        input.f:hover,select.f:hover{border-color:var(--line-strong);background:#fff}
        input.f:focus,select.f:focus{outline:none;border-color:var(--blue);background:#fff;box-shadow:0 0 0 3px var(--blue-100)}
        input.f.dirty,select.f.dirty{background:#fffbeb;border-color:#fde68a}
        input.f[readonly],select.f[disabled]{cursor:default;color:var(--ink-700);opacity:1;-webkit-appearance:none;appearance:none}
        input.f[readonly]:hover,select.f[disabled]:hover{border-color:transparent;background:transparent}
        select.f{cursor:pointer;font-weight:700}
        select.f[data-v="En cours"]{color:var(--blue);background:var(--blue-50)}
        select.f[data-v="Clos"]{color:var(--green);background:var(--green-soft)}
        select.f[data-v="En attente"]{color:var(--amber);background:var(--amber-soft)}
        select.f[data-v="OUI"]{color:var(--green);background:var(--green-soft)}
        select.f[data-v="NON"]{color:#be123c;background:#fff1f2}
        select.f[disabled]{-webkit-appearance:none;appearance:none;text-align:left}
        tfoot td{position:sticky;bottom:0;z-index:2;background:#f0f4fb;font-weight:800;border-top:2px solid var(--line-strong);border-bottom:0;padding:12px 8px}
        tfoot td.mois{z-index:4;background:#f0f4fb}
        .savebar{position:fixed;left:0;right:0;bottom:0;z-index:40;display:flex;justify-content:center;pointer-events:none}
        .savebar-in{pointer-events:auto;display:flex;align-items:center;gap:16px;margin:0 0 16px;padding:10px 12px 10px 20px;background:rgba(255,255,255,.96);backdrop-filter:blur(12px);border:1px solid var(--line-strong);border-radius:16px;box-shadow:0 20px 44px -16px rgba(15,42,102,.4)}
        .state{display:flex;align-items:center;gap:9px;font-size:13px;font-weight:600;color:var(--ink-500)}
        .dot{width:9px;height:9px;border-radius:50%;background:var(--green)}
        .savebar.changed .dot{background:#f59e0b;animation:pulse 1.2s infinite}
        .savebar.changed .state{color:var(--amber)}
        @keyframes pulse{50%{opacity:.35}}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border-radius:11px;border:0;cursor:pointer;color:#fff;font:700 13.5px 'Inter',sans-serif;background:linear-gradient(135deg,var(--navy),var(--blue));box-shadow:0 10px 20px -10px rgba(29,78,216,.7);transition:.2s}
        .btn:hover{filter:brightness(1.1);transform:translateY(-1px)}
        .btn:disabled{opacity:.45;cursor:not-allowed;transform:none;filter:none}
        .note{margin:14px 4px 0;font-size:12px;color:var(--ink-500);line-height:1.6}
        @media(max-width:1000px){.kpis{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:520px){.kpis{grid-template-columns:1fr}.head h1{font-size:24px}}
    </style>
</head>
<body>
@php
    $nf = fn ($v) => ($v === null || $v === '') ? '—' : number_format((float) $v, 2, ',', ' ');
    $raw = fn ($v) => ($v === null || $v === '') ? '' : number_format((float) $v, 2, ',', ' ');
    $u = auth()->user();

    $okK = ($u->role ?? '') === 'admin' || ($u->can_kyntus ?? false);
    $okT = ($u->role ?? '') === 'admin' || ($u->can_tesseo ?? false);

    $moisNoms = [
        1=>'Janvier',2=>'Février',3=>'Mars',4=>'Avril',
        5=>'Mai',6=>'Juin',7=>'Juillet',8=>'Août',
        9=>'Septembre',10=>'Octobre',11=>'Novembre',12=>'Décembre'
    ];

    $savedType = $saved->get($activeType);

    $tot = ['att' => 0, 'mf' => 0, 'dv' => 0];

    foreach ($moisNoms as $m => $nom) {
        $r = $savedType ? $savedType->get($m) : null;
        $tot['att'] += (float) ($r->mt_attachement ?? 0);
        $tot['mf'] += (float) ($r->montant_facture ?? 0);
        $tot['dv'] += (float) ($r->delta_vf ?? 0);
    }

    $totVal = $tot['mf'] + $tot['dv'];
    $taux = $tot['att'] > 0 ? round($totVal / $tot['att'] * 100, 1) : null;
@endphp

<div class="bg" aria-hidden="true"></div>

@include('partials.topbar', ['active' => 'suivi', 'tbMax' => 1500])

<div class="wrap">
    <div class="head">
        <div>
            <span class="kicker"><i class="fa-solid fa-table-list"></i> Suivi mensuel</span>
            <h1>{{ ucfirst($societe) }} <span>· {{ $activeType }}</span> · {{ $annee }}</h1>
            <p>Attachement, facturation et validation mois par mois.</p>
        </div>

        <div class="tools">
            <div class="seg">
                @if($okK)
                    <a class="{{ $societe === 'kyntus' ? 'on' : '' }}" href="{{ route('suivi.index', ['societe' => 'kyntus', 'annee' => $annee, 'type' => $activeType]) }}"><i class="fa-solid fa-building"></i> Kyntus</a>
                @endif
                @if($okT)
                    <a class="{{ $societe === 'tesseo' ? 'on' : '' }}" href="{{ route('suivi.index', ['societe' => 'tesseo', 'annee' => $annee, 'type' => $activeType]) }}"><i class="fa-solid fa-city"></i> Tesseo</a>
                @endif
            </div>

            <div class="seg">
                @foreach($types as $t)
                    <a class="{{ $activeType === $t ? 'on' : '' }}" href="{{ route('suivi.index', ['societe' => $societe, 'annee' => $annee, 'type' => $t]) }}">{{ $t }}</a>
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
        <div class="kpi" style="--c:#1d4ed8">
            <small>MT Attachement</small>
            <b id="k-att">{{ number_format($tot['att'], 2, ',', ' ') }}<i>€</i></b>
            <div class="sub">Saisie manuelle</div>
        </div>
        <div class="kpi" style="--c:#0f766e">
            <small>Montant facturé</small>
            <b id="k-mf">{{ number_format($tot['mf'], 2, ',', ' ') }}<i>€</i></b>
            <div class="sub">Cumul {{ $annee }}</div>
        </div>
        <div class="kpi" style="--c:#b45309">
            <small>DELTA VF</small>
            <b id="k-dv">{{ number_format($tot['dv'], 2, ',', ' ') }}<i>€</i></b>
            <div class="sub">Écart de validation</div>
        </div>
        <div class="kpi" style="--c:#059669">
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
            <span>
                @foreach($errors->all() as $e)
                    {{ $e }}<br>
                @endforeach
            </span>
        </div>
    @endif

    <form method="POST" action="{{ $canEdit ? route('suivi.save') : '#' }}" autocomplete="off" id="suiviForm">
        @csrf
        <input type="hidden" name="societe" value="{{ $societe }}">
        <input type="hidden" name="type" value="{{ $activeType }}">
        <input type="hidden" name="annee" value="{{ $annee }}">

        <div class="card">
            <table>
                <thead>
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
                </thead>

                <tbody>
                    @foreach($moisNoms as $m => $nom)
                        @php
                            $r = $savedType ? $savedType->get($m) : null;
                            $a = $r->mt_attachement ?? null;
                            $mf = old("rows.$m.montant_facture", $r->montant_facture ?? null);
                            $dv = old("rows.$m.delta_vf", $r->delta_vf ?? null);
                            $hasMf = $mf !== null && trim((string) $mf) !== '';
                            $hasDv = $dv !== null && trim((string) $dv) !== '';
                            $mv = ($hasMf || $hasDv)
                                ? round((float) $mf + (float) $dv, 2)
                                : null;
                            $etatAuto = $hasMf && $hasDv ? 'Clos' : ($hasMf ? 'En cours' : '');

                            $ro = $canEdit ? '' : 'readonly';
                            $dis = $canEdit ? '' : 'disabled';

                            $m90 = old("rows.$m.mt90_compta", $r->mt90_compta ?? '');
                            $mdl = old("rows.$m.mt_delta_facture", $r->mt_delta_facture ?? '');
                        @endphp

                        <tr class="{{ $a !== null ? 'has' : '' }}" data-row="{{ $m }}">
                            <td class="mois">{{ $nom }}</td>

                            <td class="gsep">
                                <input
                                    class="f m js-att"
                                    type="text"
                                    inputmode="decimal"
                                    name="rows[{{ $m }}][mt_attachement]"
                                    value="{{ old("rows.$m.mt_attachement", $raw($a)) }}"
                                    {{ $ro }}
                                >
                            </td>

                            <td>
                                <input class="f m js-m" type="text" inputmode="decimal"
                                    name="rows[{{ $m }}][montant_facture]"
                                    value="{{ old("rows.$m.montant_facture", $raw($mf)) }}" {{ $ro }}>
                            </td>

                            <td>
                                <input class="f m js-m" type="text" inputmode="decimal"
                                    name="rows[{{ $m }}][delta_vf]"
                                    value="{{ old("rows.$m.delta_vf", $raw($dv)) }}" {{ $ro }}>
                            </td>

                            <td class="num val js-val">
                                {!! $mv !== null ? $nf($mv) : '<span class="dash">—</span>' !!}
                            </td>

                            <td class="gsep">
                                <span class="etat-auto" aria-live="polite">{{ $etatAuto }}</span>
                            </td>

                            <td>
                                <input class="f" type="text" name="rows[{{ $m }}][cq]"
                                    value="{{ old("rows.$m.cq", $r->cq ?? '') }}" {{ $ro }}>
                            </td>

                            <td>
                                <input class="f" type="text" name="rows[{{ $m }}][pct_validation]"
                                    value="{{ old("rows.$m.pct_validation", $r->pct_validation ?? '') }}" {{ $ro }}>
                            </td>

                            <td class="gsep">
                                <select class="f" name="rows[{{ $m }}][mt90_compta]" data-v="{{ $m90 }}" {{ $dis }}>
                                    <option value=""></option>
                                    @foreach($ouinon as $o)
                                        <option value="{{ $o }}" {{ $m90 === $o ? 'selected' : '' }}>{{ $o }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <td>
                                <input class="f" type="text" name="rows[{{ $m }}][ref_facture_90]"
                                    value="{{ old("rows.$m.ref_facture_90", $r->ref_facture_90 ?? '') }}" {{ $ro }}>
                            </td>

                            <td class="gsep">
                                <select class="f" name="rows[{{ $m }}][mt_delta_facture]" data-v="{{ $mdl }}" {{ $dis }}>
                                    <option value=""></option>
                                    @foreach($ouinon as $o)
                                        <option value="{{ $o }}" {{ $mdl === $o ? 'selected' : '' }}>{{ $o }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <td>
                                <input class="f" type="text" name="rows[{{ $m }}][ref_facture_delta]"
                                    value="{{ old("rows.$m.ref_facture_delta", $r->ref_facture_delta ?? '') }}" {{ $ro }}>
                            </td>

                            <td>
                                <input class="f" type="text" name="rows[{{ $m }}][numero_commande]"
                                    value="{{ old("rows.$m.numero_commande", $r->numero_commande ?? '') }}" {{ $ro }}>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <td class="mois">Total {{ $annee }}</td>
                        <td class="num gsep" id="t-att">{{ number_format($tot['att'], 2, ',', ' ') }}</td>
                        <td class="num" id="t-mf">{{ number_format($tot['mf'], 2, ',', ' ') }}</td>
                        <td class="num" id="t-dv">{{ number_format($tot['dv'], 2, ',', ' ') }}</td>
                        <td class="num" id="t-val">{{ number_format($totVal, 2, ',', ' ') }}</td>
                        <td colspan="8"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if(!$canEdit)
            <p class="note"><i class="fa-solid fa-lock"></i> Lecture seule : seul l'administrateur peut modifier le suivi.</p>
        @endif

        <p class="note">
            « MT Attachement » est saisi manuellement pour chaque mois et enregistré dans la base de données.
            Exemple : 3272156,63 (les espaces sont acceptés).
        </p>

        @if($canEdit)
            <div class="savebar" id="savebar">
                <div class="savebar-in">
                    <span class="state">
                        <span class="dot"></span>
                        <span id="stateTxt">Aucune modification</span>
                    </span>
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
    var fmt = function (n) {
        return n.toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).replace(/ | /g, ' ');
    };

    var num = function (s) {
        s = String(s || '').replace(/[\s  €]/g, '').replace(',', '.');
        var n = parseFloat(s);
        return isNaN(n) ? 0 : n;
    };

    function recalc() {
        var sa = 0, sm = 0, sd = 0;

        document.querySelectorAll('tbody tr[data-row]').forEach(function (tr) {
            var ins = tr.querySelectorAll('input.js-m');
            var attInput = tr.querySelector('input.js-att');

            var att = attInput ? num(attInput.value) : 0;
            var mf = num(ins[0].value);
            var dv = num(ins[1].value);
            var hasMf = ins[0].value.trim() !== '';
            var hasDv = ins[1].value.trim() !== '';
            var etatCell = tr.querySelector('.etat-auto');

            if (etatCell) {
                etatCell.textContent = hasMf && hasDv ? 'Clos' : (hasMf ? 'En cours' : '');
            }

            var cell = tr.querySelector('.js-val');

            if (ins[0].value.trim() === '' && ins[1].value.trim() === '') {
                cell.innerHTML = '<span class="dash">—</span>';
            } else {
                cell.textContent = fmt(mf + dv);
            }

            sa += att;
            sm += mf;
            sd += dv;
        });

        var sv = sm + sd;

        var set = function (id, value, suffix) {
            var element = document.getElementById(id);
            if (element) element.innerHTML = fmt(value) + (suffix || '');
        };

        set('t-att', sa);
        set('t-mf', sm);
        set('t-dv', sd);
        set('t-val', sv);

        set('k-att', sa, '<i>€</i>');
        set('k-mf', sm, '<i>€</i>');
        set('k-dv', sd, '<i>€</i>');
        set('k-val', sv, '<i>€</i>');

        var taux = document.getElementById('k-taux');
        if (taux) {
            taux.textContent = sa > 0
                ? (Math.round(sv / sa * 1000) / 10) + " % de l'attachement"
                : "Pas d'attachement";
        }
    }

    var bar = document.getElementById('savebar');
    var btn = document.getElementById('btnSave');
    var txt = document.getElementById('stateTxt');

    function markChanged(element) {
        element.classList.add('dirty');

        if (bar && btn && txt) {
            bar.classList.add('changed');
            btn.disabled = false;
            txt.textContent = 'Modifications non enregistrées';
        }
    }

    document.querySelectorAll('input.f.m').forEach(function (input) {
        input.addEventListener('focus', function () {
            input.value = input.value.replace(/\s/g, '');
        });

        input.addEventListener('blur', function () {
            if (input.value.trim() !== '') {
                input.value = fmt(num(input.value));
            }
            recalc();
        });
    });

    document.querySelectorAll('input.f:not([readonly]), select.f:not([disabled])').forEach(function (element) {
        element.addEventListener('input', function () {
            markChanged(element);

            if (element.classList.contains('js-m') || element.classList.contains('js-att')) {
                recalc();
            }
        });

        element.addEventListener('change', function () {
            if (element.tagName === 'SELECT') {
                element.dataset.v = element.value;
            }
            markChanged(element);
        });
    });

    var form = document.getElementById('suiviForm');

    if (form) {
        form.addEventListener('submit', function () {
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enregistrement...';
            }
        });
    }

    window.addEventListener('beforeunload', function (event) {
        if (bar && bar.classList.contains('changed') &&
            !(btn && btn.disabled && btn.textContent.indexOf('Enregistrement') > -1)) {
            event.preventDefault();
            event.returnValue = '';
        }
    });

    recalc();
})();
</script>
</body>
</html>
