<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Gestion des utilisateurs - Administration</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
:root{
 --bg-base:#eef4ff;--bg-top:#f6f9ff;--white:#fff;--navy-950:#050b1c;--navy-900:#0a1430;
 --blue-700:#133c94;--blue-600:#1d4ed8;--blue-500:#2563eb;--blue-400:#60a5fa;
 --blue-100:#dbeafe;--blue-50:#eff6ff;--ink-900:#0b1c3f;--ink-700:#33486e;--ink-500:#64789c;
 --line:rgba(29,78,216,.13);--line-strong:rgba(29,78,216,.25);--green:#059669;--red:#e11d48;
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;min-height:100vh;background:linear-gradient(180deg,var(--bg-top),var(--bg-base) 58%,#e6f0ff);color:var(--ink-900);font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased}
body::before{content:"";position:fixed;inset:0;pointer-events:none;z-index:0;background-image:linear-gradient(rgba(37,99,235,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(37,99,235,.045) 1px,transparent 1px);background-size:56px 56px;mask-image:radial-gradient(circle at 50% 35%,#000 30%,transparent 85%)}
.container{position:relative;z-index:1;max-width:1400px!important;padding:34px 24px 60px!important}
.header-card{position:relative;display:flex;align-items:center;gap:18px;padding:25px 28px;margin:0 0 22px;background:rgba(255,255,255,.92);border:1px solid var(--line);border-radius:20px;box-shadow:0 14px 36px rgba(11,42,111,.08);overflow:hidden}
.header-card::before{content:"";position:absolute;left:0;top:0;bottom:0;width:5px;background:linear-gradient(180deg,#1d4ed8,#60a5fa)}
.header-icon{width:56px;height:56px;flex:0 0 56px;display:grid;place-items:center;border-radius:16px;background:linear-gradient(135deg,#12368a,#3b82f6);color:#fff;font-size:23px;box-shadow:0 9px 22px rgba(37,99,235,.25)}
.header-title{margin:0 0 5px;color:var(--ink-900);font-size:25px;font-weight:900;letter-spacing:-.5px}
.header-subtitle{margin:0;color:var(--ink-500);font-size:13px;line-height:1.6}
.header-actions{margin-left:auto;display:flex;align-items:center;gap:10px;flex-shrink:0}
.btn-home{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 16px;border:0;border-radius:10px;background:linear-gradient(135deg,#12368a,#1d4ed8 65%,#3b82f6);color:#fff;text-decoration:none;font-size:12px;font-weight:800;white-space:nowrap;box-shadow:0 7px 16px rgba(29,78,216,.20);transition:.22s}
.btn-home:hover{color:#fff;transform:translateY(-2px);box-shadow:0 11px 22px rgba(29,78,216,.28)}
@media(max-width:600px){.header-card{flex-wrap:wrap}.header-actions{width:100%;margin-left:64px}.btn-home{width:100%}}
.form-card,.table-container{background:rgba(255,255,255,.94);border:1px solid var(--line);border-radius:20px;box-shadow:0 14px 36px rgba(11,42,111,.075);overflow:hidden}
.form-card{padding:25px;margin-bottom:24px}
.form-card label{display:flex;align-items:center;gap:7px;margin-bottom:8px;color:var(--ink-700);font-size:12px;font-weight:800}
.form-card label i{color:var(--blue-600)}
.form-card .form-control,.form-card .form-select{min-height:42px;padding:9px 13px;border:1px solid #dce6f6;border-radius:10px;background:#f8fbff;color:var(--ink-900);font-size:13px;box-shadow:none}
.form-card .form-control:focus,.form-card .form-select:focus{border-color:var(--blue-500);background:#fff;box-shadow:0 0 0 4px rgba(37,99,235,.10)}
.btn-generate{position:absolute;right:4px;top:4px;bottom:4px;padding:0 12px;border:0;border-radius:7px;background:#dbeafe;color:#1d4ed8;font-size:11px;font-weight:800;transition:.2s}
.btn-generate:hover{background:#bfdbfe}
.btn-create{width:100%;height:43px;display:flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:10px;background:linear-gradient(135deg,#12368a,#1d4ed8 65%,#3b82f6);color:#fff;font-size:13px;font-weight:800;box-shadow:0 8px 18px rgba(29,78,216,.22);transition:.22s}
.btn-create:hover{transform:translateY(-2px);box-shadow:0 12px 24px rgba(29,78,216,.3);color:#fff}
.access-checkboxes{height:42px;display:flex;align-items:center;gap:18px;padding:8px 13px;border:1px solid #dce6f6;border-radius:10px;background:#f8fbff}
.access-checkboxes label{display:flex;align-items:center;gap:7px;margin:0;color:var(--ink-700);font-size:12px;font-weight:700;cursor:pointer}
.access-checkboxes input,.dark-access input{width:15px;height:15px;accent-color:var(--blue-600);cursor:pointer}
.table-container{color:var(--ink-900)}
.table-header{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;padding:18px 22px;border-bottom:1px solid var(--line);background:linear-gradient(180deg,#fff,#f8fbff)}
.table-title{display:flex;align-items:center;gap:10px;margin:0;color:var(--ink-900);font-size:15px;font-weight:900;letter-spacing:.35px}
.table-title-icon{width:34px;height:34px;display:grid;place-items:center;border-radius:10px;background:linear-gradient(135deg,#12368a,#3b82f6);color:#fff;box-shadow:0 5px 13px rgba(29,78,216,.2)}
.table-header>.d-flex{align-items:center;gap:10px!important;flex-wrap:wrap}
.search-box{position:relative;width:240px}
.search-box i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#8aa0c2;font-size:13px}
.search-box input{width:100%;height:36px;padding:7px 12px 7px 35px;border:1px solid #dce6f6;border-radius:9px;background:#fff;color:var(--ink-900);font-size:12px;outline:none}
.search-box input:focus{border-color:var(--blue-500);box-shadow:0 0 0 3px rgba(37,99,235,.09)}
.search-box input::placeholder{color:#9aabc5}
.count-badge{display:inline-flex;align-items:center;gap:7px;padding:8px 12px;border:1px solid var(--line);border-radius:9px;background:#eff6ff;color:var(--blue-700);font-size:10px;font-weight:900;white-space:nowrap}
.count-badge .dot{width:7px;height:7px;border-radius:50%;background:#10b981;box-shadow:0 0 0 4px rgba(16,185,129,.1)}
.table-responsive{width:100%}
.table-dark-custom{width:100%;margin:0;border-collapse:separate;border-spacing:0;color:var(--ink-900);background:#fff}
.table-dark-custom th{padding:15px 16px;border-bottom:1px solid #e4ecf8;background:#f4f8ff;color:#64789c;text-align:center;font-size:10px;font-weight:900;letter-spacing:.75px;text-transform:uppercase;white-space:nowrap}
.table-dark-custom th:first-child{text-align:left;padding-left:22px}
.table-dark-custom td{padding:15px 16px;border-bottom:1px solid #edf2fa;vertical-align:middle;text-align:center;font-size:12px;background:#fff}
.table-dark-custom td:first-child{padding-left:22px}
.table-dark-custom tbody tr:last-child td{border-bottom:0}
.table-dark-custom tbody tr:hover td{background:#f8fbff}
.user-pill{display:inline-flex;align-items:center;gap:8px;padding:7px 11px;border:1px solid #dbeafe;border-radius:999px;background:#eff6ff;color:#17439b;font-size:11px;font-weight:800}
.user-pill i{color:#3b82f6}
.text-you{display:inline-flex;margin-left:6px;padding:4px 7px;border-radius:999px;background:#ecfdf5;color:#047857;font-size:9px;font-weight:900}
.badge-role,.badge-status{display:inline-flex;align-items:center;justify-content:center;padding:6px 11px;border-radius:999px;font-size:9px;font-weight:900;letter-spacing:.55px;border:1px solid transparent}
.role-admin{background:#fff7e6;color:#b77906;border-color:#fde2a7}
.role-user{background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe}
.status-active{background:#ecfdf5;color:#047857;border-color:#a7f3d0}
.status-inactive{background:#fff1f2;color:#be123c;border-color:#fecdd3}
.dark-access{display:flex;justify-content:center;gap:6px;margin-top:6px;flex-wrap:wrap}
.dark-access label{display:flex;align-items:center;gap:5px;margin:0;padding:5px 8px;border:1px solid #dbeafe;border-radius:7px;background:#f8fbff;color:#486184;font-size:10px;font-weight:700;cursor:pointer;transition:.2s}
.dark-access label:hover{border-color:#93c5fd;background:#eff6ff}
.dark-access input{width:13px;height:13px;margin:0}
.action-select{display:inline-block;width:100%;max-width:132px;padding:6px 9px;border:1px solid #dce6f6;border-radius:8px;background:#f8fbff;color:var(--ink-700);font-size:11px;font-weight:700}
.btn-action-icon{width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #dbe5f3;border-radius:8px;background:#fff;color:#53709a;transition:.2s;flex-shrink:0}
.btn-action-icon:hover{border-color:#93c5fd;background:#eff6ff;color:#1d4ed8}
.btn-deactivate{padding:7px 10px;border:1px solid #fecaca;border-radius:8px;background:#fff5f5;color:#be123c;font-size:10px;font-weight:800;white-space:nowrap;transition:.2s}
.btn-deactivate:hover{background:#e11d48;border-color:#e11d48;color:#fff}
.pwd-input-group{display:flex;align-items:center;gap:5px}
.pwd-input-group input{width:145px;min-width:0;padding:7px 9px;border:1px solid #dce6f6;border-radius:8px;background:#f8fbff;color:var(--ink-900);font-size:10px;outline:none}
.pwd-input-group input:focus{border-color:var(--blue-500);background:#fff}
.text-muted{color:var(--ink-500)!important}
.alert{border-radius:12px!important;font-size:13px}
.table-container>.p-3{border-color:var(--line)!important;background:#fbfdff}
.pagination{justify-content:center;gap:4px;margin:0}
.pagination .page-link{border:1px solid #dce6f6;border-radius:8px!important;color:var(--blue-700);font-size:12px}
.pagination .active>.page-link{border-color:var(--blue-600);background:var(--blue-600);color:#fff}
@media(max-width:900px){.container{padding:22px 14px 40px!important}.table-header{align-items:flex-start}.table-header>.d-flex{width:100%}.search-box{flex:1;width:auto}.pwd-input-group input{width:115px}}
@media(max-width:600px){.header-card{padding:19px;align-items:flex-start}.header-icon{width:46px;height:46px;flex-basis:46px;font-size:19px}.header-title{font-size:21px}.form-card{padding:17px}.table-header{padding:15px}.table-header>.d-flex{align-items:stretch}.count-badge{justify-content:center}.table-dark-custom{min-width:850px}.access-checkboxes{height:auto;min-height:42px;flex-wrap:wrap}.btn-deactivate{padding:6px 8px}}
</style>

</head>

<body>



<div class="container" style="max-width: 1400px; padding-bottom: 50px;">



    <!-- En-tête Administration -->

    <div class="header-card">

        <div class="header-icon">

            <i class="fa-solid fa-user-shield"></i>

        </div>

        <div>

            <h1 class="header-title">Administration</h1>

            <p class="header-subtitle">Créez les profils des utilisateurs, attribuez les accès (Kyntus/Tesseo) et gérez leurs statuts.</p>

        </div>

        <div class="header-actions">
            <a href="{{ route('dashboard') }}" class="btn-home">
                <i class="fa-solid fa-house"></i>
                Retour à l'accueil
            </a>
        </div>

    </div>



    <!-- Messages -->

    @if(session('success'))

        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius:12px;">

            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius:12px;">

            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ $errors->first() }}

        </div>

    @endif



    <!-- Formulaire de création -->

    <div class="form-card">

        <form method="POST" action="{{ route('admin.users.store') }}">

            @csrf

            <div class="row g-3 align-items-end">

                <div class="col-md-3">

                    <label><i class="fa-solid fa-user"></i> Nom d'utilisateur</label>

                    <input class="form-control" name="name" value="{{ old('name') }}" placeholder="ex. mohamed.a" required>

                </div>



                <div class="col-md-3">

                    <label><i class="fa-solid fa-key"></i> Mot de passe</label>

                    <div class="position-relative">

                        <input class="form-control" type="text" name="password" id="new_password" minlength="8" placeholder="8 caractères minimum" required style="padding-right: 90px;">

                        <button type="button" class="btn-generate" onclick="generatePassword()">Générer</button>

                    </div>

                </div>



                <div class="col-md-2">

                    <label><i class="fa-solid fa-user-tag"></i> Rôle</label>

                    <select class="form-select" name="role" id="new-role">

                        <option value="viewer">Utilisateur</option>

                        <option value="admin">Admin</option>

                    </select>

                </div>



                <div class="col-md-4">

                    <label><i class="fa-solid fa-building"></i> Accès Entreprises</label>

                    <div class="access-checkboxes" id="new-permissions">

                        <label><input type="checkbox" name="can_kyntus" value="1"> Kyntus</label>

                        <label><input type="checkbox" name="can_tesseo" value="1"> Tesseo</label>

                    </div>

                    <span class="text-muted mt-1 d-none" id="admin-note" style="font-size:11px;">Les admins ont tous les accès par défaut.</span>

                </div>



                <!-- Champs cachés pour la confirmation -->

                <input type="hidden" name="password_confirmation" id="pwd_confirm">



                <div class="col-12 mt-4">

                    <button type="submit" class="btn-create">

                        <i class="fa-solid fa-user-plus"></i> Créer le profil

                    </button>

                </div>

            </div>

            <div class="mt-3 text-muted" style="font-size: 12.5px;">

                <i class="fa-solid fa-circle-info text-primary me-1"></i> Notez le mot de passe avant de créer le profil : il est enregistré chiffré et ne pourra plus être affiché.

            </div>

        </form>

    </div>



    <!-- Tableau des utilisateurs -->

    <div class="table-container">

        <div class="table-header">

            <h2 class="table-title">

                <div class="table-title-icon"><i class="fa-solid fa-users"></i></div>

                UTILISATEURS

            </h2>

            <div class="d-flex gap-3">

                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="text" id="searchInput" placeholder="Rechercher...">

                </div>

                <div class="count-badge">

                    <div class="dot"></div> {{ $users->total() }} COMPTE(S)

                </div>

            </div>

        </div>



        <div class="table-responsive">

            <table class="table-dark-custom" id="usersTable">

                <thead>

                    <tr>

                        <th>UTILISATEUR</th>

                        <th>RÔLE</th>

                        <th>STATUT</th>

                        <th>DERNIÈRE CONNEXION</th>

                        <th>ACTIONS</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($users as $user)

                    <tr>

                        <!-- Utilisateur -->

                        <td style="text-align: left;">

                            <span class="user-pill">

                                <i class="fa-solid fa-user"></i> {{ $user->name }}

                            </span>

                            @if($user->id === auth()->id())

                                <span class="text-you">Vous</span>

                            @endif

                        </td>



                        <!-- Rôle (avec accès Kyntus/Tesseo intégrés) -->

                        <td>

                            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="m-0 d-flex flex-column align-items-center">

                                @csrf @method('PUT')

                                <input type="hidden" name="name" value="{{ $user->name }}">

                                <input type="hidden" name="email" value="{{ $user->email ?? $user->name.'@local' }}">



                                @php

                                    $roleClass = $user->role === 'admin' ? 'role-admin' : 'role-user';

                                    $roleLabel = $user->role === 'admin' ? 'ADMIN' : 'UTILISATEUR';

                                @endphp



                                <span class="badge-role {{ $roleClass }} mb-1">{{ $roleLabel }}</span>



                                @if($user->id !== auth()->id())

                                    <select class="action-select mb-2" name="role" onchange="this.form.submit()">

                                        <option value="viewer" @selected($user->role === 'viewer')>Utilisateur</option>

                                        <option value="admin" @selected($user->role === 'admin')>Admin</option>

                                    </select>



                                    <div class="dark-access">

                                        <label><input type="checkbox" name="can_kyntus" value="1" @checked($user->can_kyntus) onchange="this.form.submit()"> Kyntus</label>

                                        <label><input type="checkbox" name="can_tesseo" value="1" @checked($user->can_tesseo) onchange="this.form.submit()"> Tesseo</label>

                                    </div>

                                @else

                                    <div class="dark-access">

                                        <label style="opacity:0.6; cursor:not-allowed;"><input type="checkbox" checked disabled> Kyntus</label>

                                        <label style="opacity:0.6; cursor:not-allowed;"><input type="checkbox" checked disabled> Tesseo</label>

                                    </div>

                                @endif

                            </form>

                        </td>



                        <!-- Statut -->

                        <td>

                            <span class="badge-status {{ $user->is_active ? 'status-active' : 'status-inactive' }}">

                                {{ $user->is_active ? 'ACTIF' : 'INACTIF' }}

                            </span>

                        </td>



                        <!-- Dernière connexion -->

                        <td style="font-size: 12px;">

                            {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->format('d/m/Y H:i') : 'Jamais' }}

                            <div class="text-muted mt-1" style="font-size: 10px;">

                                Créé le {{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') : '—' }}

                            </div>

                        </td>



                        <!-- Actions (Comme sur la photo) -->

                        <td>

                            <div class="d-flex justify-content-center align-items-center gap-2">

                                @if($user->id !== auth()->id())

                                    <!-- Désactiver -->

                                    <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="m-0">

                                        @csrf @method('PATCH')

                                        <button type="submit" class="btn-deactivate">

                                            {{ $user->is_active ? 'Désactiver' : 'Activer' }}

                                        </button>

                                    </form>



                                    <!-- Reset Password -->

                                    <form method="POST" action="{{ route('admin.users.password', $user) }}" class="m-0 pwd-input-group">

                                        @csrf @method('PATCH')

                                        <input type="text" name="password" placeholder="Nouveau mot de passe" minlength="8" required>

                                        <input type="hidden" name="password_confirmation" class="pwd-confirm-hidden">

                                        <button type="submit" class="btn-action-icon" title="Réinitialiser le mot de passe">

                                            <i class="fa-solid fa-key" style="font-size: 11px;"></i>

                                        </button>

                                    </form>



                                    <!-- Supprimer (visuel) -->

                                    <button type="button" class="btn-action-icon" style="border-color: rgba(239,68,68,0.5); color: #ef4444;" title="Supprimer">

                                        <i class="fa-solid fa-trash-can" style="font-size: 11px;"></i>

                                    </button>

                                @else

                                    <span class="text-muted" style="font-size: 11px;">Aucune action</span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center py-5 text-muted">

                            <i class="fa-solid fa-users-slash fs-3 mb-2 d-block"></i>

                            Aucun utilisateur.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>



        <!-- Pagination -->

        <div class="p-3 border-top" style="border-color: var(--table-border) !important;">

            {{ $users->links() }}

        </div>

    </div>



</div>



<script>

    // Gestion de l'affichage Admin

    const roleSelect = document.getElementById('new-role');

    const permsDiv = document.getElementById('new-permissions');

    const adminNote = document.getElementById('admin-note');



    function updatePermissions() {

        const isAdmin = roleSelect.value === 'admin';

        permsDiv.style.display = isAdmin ? 'none' : 'flex';

        adminNote.classList.toggle('d-none', !isAdmin);

        adminNote.classList.toggle('d-block', isAdmin);

    }



    if(roleSelect) {

        roleSelect.addEventListener('change', updatePermissions);

        updatePermissions();

    }



    // Génération de mot de passe

    function generatePassword() {

        const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";

        let password = "";

        for (let i = 0; i < 10; i++) {

            password += chars.charAt(Math.floor(Math.random() * chars.length));

        }

        document.getElementById('new_password').value = password;

        document.getElementById('pwd_confirm').value = password;

    }



    // Synchronisation auto du mot de passe

    document.getElementById('new_password').addEventListener('input', function(e) {

        document.getElementById('pwd_confirm').value = e.target.value;

    });



    // Synchronisation pour les resets dans le tableau

    document.querySelectorAll('.pwd-input-group input[name="password"]').forEach(input => {

        input.addEventListener('input', function(e) {

            const confirmInput = e.target.nextElementSibling;

            if(confirmInput && confirmInput.classList.contains('pwd-confirm-hidden')) {

                confirmInput.value = e.target.value;

            }

        });

    });



    // Recherche

    document.getElementById('searchInput').addEventListener('keyup', function() {

        const value = this.value.toLowerCase();

        const rows = document.querySelectorAll('#usersTable tbody tr');

        rows.forEach(row => {

            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';

        });

    });

</script>

</body>

</html>