
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion | Gestion Exports</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --navy: #07152f;
            --navy-light: #102a56;
            --blue: #2563eb;
            --blue-light: #60a5fa;
            --cyan: #06b6d4;
            --ink: #172554;
            --muted: #74829b;
            --line: #e4eaf3;
            --bg: #f3f6fc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            overflow-x: hidden;
        }

        /* BACKGROUND */

        .background {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(circle at 10% 15%, rgba(96,165,250,.18), transparent 30%),
                radial-gradient(circle at 90% 85%, rgba(6,182,212,.13), transparent 30%),
                linear-gradient(135deg, #f7f9fe, #eaf1fc);
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
            opacity: .5;
        }

        .circle.one {
            width: 380px;
            height: 380px;
            background: rgba(37,99,235,.08);
            top: -150px;
            right: -80px;
        }

        .circle.two {
            width: 300px;
            height: 300px;
            background: rgba(6,182,212,.08);
            bottom: -120px;
            left: -70px;
        }

        /* LOGIN CONTAINER */

        .login-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 75px rgba(15, 35, 75, .13);
            border: 1px solid rgba(255,255,255,.8);
        }

        /* LEFT SIDE */

        .brand-panel {
            position: relative;
            padding: 55px 48px;
            background:
                radial-gradient(circle at 85% 10%, rgba(96,165,250,.24), transparent 35%),
                linear-gradient(145deg, #07152f 0%, #102b59 55%, #16458c 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 50%;
            right: -140px;
            bottom: -100px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -90px;
            bottom: -55px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 2;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .logo-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            font-size: 23px;
            color: white;
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            box-shadow: 0 9px 25px rgba(0,0,0,.2);
        }

        .logo-name {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 19px;
            letter-spacing: -.5px;
        }

        .logo-subtitle {
            color: #a9c5ee;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .welcome-content {
            margin-top: 65px;
        }

        .welcome-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            background: rgba(255,255,255,.09);
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 30px;
            color: #bfdbfe;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .welcome-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 35px;
            line-height: 1.3;
            margin: 27px 0 16px;
            letter-spacing: -1.2px;
        }

        .welcome-title span {
            color: #60a5fa;
        }

        .welcome-description {
            color: #b5c8e5;
            font-size: 13px;
            line-height: 1.9;
            max-width: 350px;
        }

        .feature-list {
            margin-top: 35px;
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e0edff;
            font-size: 12px;
            font-weight: 600;
        }

        .feature-icon {
            width: 31px;
            height: 31px;
            border-radius: 9px;
            background: rgba(96,165,250,.15);
            color: #7dd3fc;
            display: grid;
            place-items: center;
            font-size: 12px;
        }

        .brand-footer {
            color: #91add4;
            font-size: 10px;
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 22px;
        }

        /* RIGHT SIDE */

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px 55px;
        }

        .form-heading {
            margin-bottom: 32px;
        }

        .form-heading h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -.8px;
            margin-bottom: 9px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .form-label {
            color: #263958;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #8da0bd;
            font-size: 14px;
            z-index: 2;
        }

        .form-control {
            height: 51px;
            border: 1px solid var(--line);
            border-radius: 11px;
            background: #f9fbfe;
            padding: 10px 43px;
            font-size: 12px;
            color: var(--ink);
            box-shadow: none;
            transition: .25s;
        }

        .form-control:focus {
            background: white;
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(37,99,235,.09);
        }

        .form-control::placeholder {
            color: #a4afc0;
            font-size: 11px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #8292aa;
            cursor: pointer;
            z-index: 3;
        }

        .password-toggle:hover {
            color: var(--blue);
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 17px 0 25px;
        }

        .remember-label {
            color: #64748b;
            font-size: 11px;
            cursor: pointer;
        }

        .form-check-input {
            border-color: #cbd5e1;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--blue);
            border-color: var(--blue);
        }

        .btn-login {
            height: 51px;
            width: 100%;
            border: none;
            border-radius: 11px;
            background: linear-gradient(110deg, #1746b4, #2563eb);
            color: white;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .4px;
            box-shadow: 0 9px 20px rgba(37,99,235,.22);
            transition: .25s;
        }

        .btn-login:hover {
            color: white;
            background: linear-gradient(110deg, #102b59, #1d4ed8);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(37,99,235,.3);
        }

        .security-note {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            margin-top: 25px;
            color: #91a0b5;
            font-size: 10px;
        }

        .security-note i {
            color: #10b981;
        }

        .login-footer {
            text-align: center;
            color: #a0acc0;
            font-size: 10px;
            margin-top: 50px;
        }

        .alert-danger {
            border: 1px solid #fecaca;
            background: #fff1f2;
            color: #be123c;
            border-radius: 10px;
            font-size: 11px;
            padding: 12px 14px;
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {
            .login-wrapper {
                max-width: 530px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                display: none;
            }

            .form-panel {
                padding: 50px 35px;
            }
        }

        @media(max-width: 480px) {
            body {
                padding: 14px;
            }

            .login-wrapper {
                border-radius: 20px;
            }

            .form-panel {
                padding: 40px 23px;
            }

            .form-heading h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="background">
    <div class="circle one"></div>
    <div class="circle two"></div>
</div>

<div class="login-wrapper">

    <!-- LEFT BRAND PANEL -->

    <section class="brand-panel">

        <div class="brand-content">

            <div class="logo">
                <div class="logo-icon">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>

                <div>
                    <div class="logo-name">Gestion Exports</div>
                    <div class="logo-subtitle">Business Management</div>
                </div>
            </div>

            <div class="welcome-content">

                <div class="welcome-tag">
                    <i class="fa-solid fa-circle-check"></i>
                    ESPACE PROFESSIONNEL
                </div>

                <h2 class="welcome-title">
                    Gérez vos exports
                    <span>en toute simplicité.</span>
                </h2>

                <p class="welcome-description">
                    Une plateforme centralisée pour consulter,
                    suivre et gérer les exports RACC, SAV et PRESTA
                    des sociétés Kyntus et Tesseo.
                </p>

                <div class="feature-list">

                    <div class="feature">
                        <span class="feature-icon">
                            <i class="fa-solid fa-chart-line"></i>
                        </span>
                        Suivi des résultats et statistiques
                    </div>

                    <div class="feature">
                        <span class="feature-icon">
                            <i class="fa-solid fa-building"></i>
                        </span>
                        Gestion Kyntus et Tesseo
                    </div>

                    <div class="feature">
                        <span class="feature-icon">
                            <i class="fa-solid fa-box-archive"></i>
                        </span>
                        Historique et archives sécurisés
                    </div>

                </div>

            </div>
        </div>

        <div class="brand-footer">
            © {{ date('Y') }} Gestion Exports · Tous droits réservés.
        </div>

    </section>

    <!-- RIGHT LOGIN PANEL -->

    <section class="form-panel">

        <div class="form-heading">
            <h1>Bienvenue !</h1>
            <p>Connectez-vous à votre espace de travail.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('status'))
            <div class="alert alert-success mb-4">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <!-- EMAIL -->

            <div class="mb-4">
                <label for="email" class="form-label">
                    ADRESSE EMAIL
                </label>

                <div class="input-wrapper">
                    <i class="input-icon fa-regular fa-envelope"></i>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="exemple@entreprise.com"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>
            </div>

            <!-- PASSWORD -->

            <div class="mb-2">
                <label for="password" class="form-label">
                    MOT DE PASSE
                </label>

                <div class="input-wrapper">
                    <i class="input-icon fa-solid fa-lock"></i>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Entrez votre mot de passe"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                        aria-label="Afficher le mot de passe"
                    >
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- REMEMBER -->

            <div class="remember-row">
                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        value="1"
                        id="remember"
                    >

                    <label class="form-check-label remember-label" for="remember">
                        Se souvenir de moi
                    </label>
                </div>
            </div>

            <!-- SUBMIT -->

            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket me-2"></i>
                SE CONNECTER
            </button>

        </form>

        <div class="security-note">
            <i class="fa-solid fa-shield-halved"></i>
            Connexion sécurisée · Accès réservé aux utilisateurs autorisés
        </div>

        <div class="login-footer">
            Gestion Exports · RACC / SAV / PRESTA
        </div>

    </section>

</div>

<script>
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');

    toggleButton.addEventListener('click', function () {

        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.innerHTML = isPassword
            ? '<i class="fa-regular fa-eye-slash"></i>'
            : '<i class="fa-regular fa-eye"></i>';

        this.setAttribute(
            'aria-label',
            isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
        );
    });
</script>

</body>
</html>
