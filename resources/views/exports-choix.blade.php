<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Choix de la société - {{ config('app.name') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@700;800;900&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-body: #f4f7fb;
            --card-bg: #ffffff;
            --card-bg-hover: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-subtle: #e2e8f0;
            
            --v-c1: #6d28d9;
            --v-c2: #8b5cf6;
            --v-border: rgba(139, 92, 246, 0.2);
            --v-glow: rgba(139, 92, 246, 0.15);
            
            --e-c1: #047857;
            --e-c2: #10b981;
            --e-border: rgba(16, 185, 129, 0.2);
            --e-glow: rgba(16, 185, 129, 0.15);
        }

        html, body {
            min-height: 100vh;
            margin: 0;
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            position: relative;
        }

        .mission-bg {
            position: fixed;
            inset: 0;
            z-index: -2;
            overflow: hidden;
            pointer-events: none;
            background: radial-gradient(circle at 50% 20%, #ffffff 0%, #f4f7fb 85%);
        }

        .mission-grid {
            position: absolute;
            inset: -44px;
            background-image: 
                linear-gradient(rgba(139, 92, 246, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(16, 185, 129, 0.06) 1px, transparent 1px);
            background-size: 44px 44px;
            animation: gridDrift 14s linear infinite;
        }

        @keyframes gridDrift {
            0% { transform: translate(0, 0); }
            100% { transform: translate(44px, 44px); }
        }

        .nebula-violet {
            position: absolute;
            width: 700px;
            height: 700px;
            top: -10%;
            left: -10%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.12) 0%, transparent 70%);
            filter: blur(80px);
        }

        .nebula-emerald {
            position: absolute;
            width: 700px;
            height: 700px;
            bottom: -10%;
            right: -10%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
            filter: blur(80px);
        }

        #motion-canvas {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            z-index: -1;
            pointer-events: none;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 32px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-subtle);
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: 0.5px;
            color: #0f172a;
        }

        .brand-sub {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #64748b;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .nav-pills-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 999px;
            background: #ffffff;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.25s ease;
            text-decoration: none;
            border: 1px solid var(--border-subtle);
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        .btn-pill-status {
            color: #059669;
            background: #ecfdf5;
            border-color: #a7f3d0;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11.5px;
            cursor: default;
        }

        .dot-live {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 10px #10b981;
            animation: pulseLive 2s infinite;
        }

        @keyframes pulseLive {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }

        .btn-pill-admin {
            color: #7c3aed;
            border-color: #ddd6fe;
            background: #f5f3ff;
        }
        .btn-pill-admin:hover {
            background: #ede9fe;
            color: #6d28d9;
            border-color: #c4b5fd;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.15);
        }

        .btn-pill-logout {
            color: #ef4444;
            border-color: #fecaca;
            background: #fef2f2;
        }
        .btn-pill-logout:hover {
            background: #fee2e2;
            color: #dc2626;
            border-color: #fca5a5;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15);
        }

        .main-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 80px 24px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .section-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #7c3aed;
            margin-bottom: 16px;
            background: #f5f3ff;
            padding: 6px 16px;
            border-radius: 99px;
            border: 1px solid #ddd6fe;
        }

        .hero-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 42px;
            color: #0f172a;
            letter-spacing: -1px;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 15px;
            color: var(--text-muted);
            margin-bottom: 60px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .societe-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            text-align: left;
        }

        @media (max-width: 768px) {
            .societe-grid {
                grid-template-columns: 1fr;
            }
            .main-container {
                padding: 50px 20px;
            }
            .topbar {
                padding: 12px 20px;
            }
            .btn-pill-status {
                display: none;
            }
            .hero-title {
                font-size: 32px;
            }
        }

        .societe-card {
            position: relative;
            display: flex;
            flex-direction: column;
            background: var(--card-bg);
            border-radius: 24px;
            padding: 36px;
            border: 1px solid var(--border-subtle);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
            text-decoration: none;
            color: inherit;
            overflow: hidden;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .societe-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, var(--c-glow), transparent 70%);
            opacity: 0.6;
            transition: opacity 0.4s, transform 0.4s;
            pointer-events: none;
        }

        .societe-card:hover:not(.disabled) {
            transform: translateY(-8px);
            background: var(--card-bg-hover);
            border-color: var(--c-border);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1), 0 0 25px -5px var(--c-glow);
        }

        .societe-card:hover:not(.disabled)::before {
            opacity: 1;
            transform: scale(1.3);
        }

        .card-header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        .card-kicker {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--c2);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-kicker::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c2);
            box-shadow: 0 0 10px var(--c2);
        }

        .card-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 20px;
            color: var(--c2);
            background: #f8fafc;
            border: 1px solid var(--border-subtle);
            transition: all 0.35s ease;
        }

        .societe-card:hover:not(.disabled) .card-icon-box {
            background: linear-gradient(135deg, var(--c1), var(--c2));
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 0 20px var(--c-glow);
            transform: rotate(-5deg) scale(1.05);
        }

        .societe-card h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .societe-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 32px;
            flex-grow: 1;
            position: relative;
            z-index: 1;
        }

        .card-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
        }

        .tag-chip {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            padding: 5px 12px;
            border-radius: 8px;
            background: #f1f5f9;
            border: 1px solid var(--border-subtle);
            color: #475569;
            transition: all 0.2s;
        }

        .societe-card:hover:not(.disabled) .tag-chip {
            background: #fff;
            border-color: var(--c-border);
            color: var(--c1);
        }

        .btn-open {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--c1), var(--c2));
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.25s ease;
            width: 100%;
            position: relative;
            z-index: 1;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px -3px var(--c-glow);
        }

        .societe-card:hover:not(.disabled) .btn-open {
            box-shadow: 0 10px 25px -5px var(--c-glow);
            filter: brightness(1.1);
        }

        .societe-card:hover:not(.disabled) .btn-open i {
            transform: translateX(6px);
        }

        .btn-open i {
            transition: transform 0.3s ease;
        }

        .card-kyntus {
            --c1: var(--v-c1);
            --c2: var(--v-c2);
            --c-border: var(--v-border);
            --c-glow: var(--v-glow);
        }

        .card-tesseo {
            --c1: var(--e-c1);
            --c2: var(--e-c2);
            --c-border: var(--e-border);
            --c-glow: var(--e-glow);
        }

        .societe-card.disabled {
            opacity: 0.6;
            cursor: not-allowed;
            background: #f8fafc;
            border-color: #e2e8f0;
            box-shadow: none;
        }

        .societe-card.disabled::before {
            display: none;
        }

        .societe-card.disabled .card-kicker {
            color: #94a3b8;
        }
        .societe-card.disabled .card-kicker::before {
            background: #94a3b8;
            box-shadow: none;
        }

        .societe-card.disabled .btn-open {
            background: #e2e8f0;
            color: #94a3b8;
            box-shadow: none;
        }
        .societe-card.disabled h2 {
            color: #94a3b8;
        }
    </style>
</head>

<body>

<?php
    $user = auth()->user();
    $isAdmin = $user && $user->role === 'admin';
    $canKyntus = $isAdmin || ($user && $user->can_kyntus);
    $canTesseo = $isAdmin || ($user && $user->can_tesseo);
?>

<!-- Arrière-plan grille + halos -->
<div class="mission-bg">
    <div class="nebula-violet"></div>
    <div class="nebula-emerald"></div>
    <div class="mission-grid"></div>
</div>

<!-- Canvas animé -->
<canvas id="motion-canvas"></canvas>

<!-- Barre de navigation -->
<div class="topbar">
    <div class="brand">
        <div class="brand-icon"><i class="fa-solid fa-bolt"></i></div>
        <div class="brand-text">
            <span class="brand-title">Benifice</span>
            <span class="brand-sub">Mission Control</span>
        </div>
    </div>

    <div class="nav-pills-group">
        <div class="btn-pill btn-pill-status">
            <span class="dot-live"></span> SYSTÈME ACTIF
        </div>

        @if($isAdmin)
            <a href="{{ route('admin.users.index') }}" class="btn-pill btn-pill-admin">
                <i class="fa-solid fa-users-gear"></i> Gestion Utilisateurs
            </a>
        @endif

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn-pill btn-pill-logout">
                <i class="fa-solid fa-power-off"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

<!-- Contenu Principal -->
<div class="main-container">

    <div class="section-kicker">
        <i class="fa-solid fa-satellite-dish"></i> SÉLECTION D'ENVIRONNEMENT
    </div>

    <h1 class="hero-title">Bienvenue sur votre espace</h1>
    <p class="hero-subtitle">Sélectionnez la société dont vous souhaitez consulter les exports, les données de contrôle et les analyses de performance.</p>

    <div class="societe-grid">

        <!-- CARTE KYNTUS -->
        @if($canKyntus)
            <a class="societe-card card-kyntus" href="{{ route('exports.index', ['societe' => 'kyntus']) }}">
        @else
            <div class="societe-card card-kyntus disabled" title="Accès non autorisé">
        @endif

            <div class="card-header-top">
                <span class="card-kicker">{{ $canKyntus ? 'ACCÈS AUTORISÉ' : 'VERROUILLÉ' }}</span>
                <div class="card-icon-box">
                    <i class="fa-solid fa-building"></i>
                </div>
            </div>

            <h2>Kyntus</h2>

            <p>
                Exports RACC / SAV / PRESTA, contrôle qualité, 
                delta et évolution mensuelle.
            </p>

            <div class="card-tags">
                <span class="tag-chip">RACC</span>
                <span class="tag-chip">SAV</span>
                <span class="tag-chip">PRESTA</span>
                <span class="tag-chip">DELTA</span>
            </div>

            <div class="btn-open">
                @if($canKyntus)
                    <span>Ouvrir l'espace</span>
                    <i class="fa-solid fa-arrow-right"></i>
                @else
                    <span>Accès non autorisé</span>
                    <i class="fa-solid fa-lock"></i>
                @endif
            </div>

        @if($canKyntus)
            </a>
        @else
            </div>
        @endif


        <!-- CARTE TESSEO -->
        @if($canTesseo)
            <a class="societe-card card-tesseo" href="{{ route('exports.index', ['societe' => 'tesseo']) }}">
        @else
            <div class="societe-card card-tesseo disabled" title="Accès non autorisé">
        @endif

            <div class="card-header-top">
                <span class="card-kicker">{{ $canTesseo ? 'ACCÈS AUTORISÉ' : 'VERROUILLÉ' }}</span>
                <div class="card-icon-box">
                    <i class="fa-solid fa-city"></i>
                </div>
            </div>

            <h2>Tesseo</h2>

            <p>
                Exports RACC / SAV / PRESTA, contrôle qualité, 
                delta et évolution mensuelle.
            </p>

            <div class="card-tags">
                <span class="tag-chip">RACC</span>
                <span class="tag-chip">SAV</span>
                <span class="tag-chip">PRESTA</span>
                <span class="tag-chip">DELTA</span>
            </div>

            <div class="btn-open">
                @if($canTesseo)
                    <span>Ouvrir l'espace</span>
                    <i class="fa-solid fa-arrow-right"></i>
                @else
                    <span>Accès non autorisé</span>
                    <i class="fa-solid fa-lock"></i>
                @endif
            </div>

        @if($canTesseo)
            </a>
        @else
            </div>
        @endif

    </div>
</div>

<!-- Script Animation : Dawair (Cercles) + Khyota (Fils lumineux) -->
<script>
    const canvas = document.getElementById('motion-canvas');
    const ctx = canvas.getContext('2d');

    let width, height;
    let nodes = [];
    let rings = [];
    let waveTime = 0;

    function resize() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
        initElements();
    }

    class TechRing {
        constructor(xRatio, yRatio, radius, speed, color, dashPattern) {
            this.xRatio = xRatio;
            this.yRatio = yRatio;
            this.baseRadius = radius;
            this.angle = Math.random() * Math.PI * 2;
            this.speed = speed;
            this.color = color;
            this.dashPattern = dashPattern;
            this.orbitOffset = Math.random() * Math.PI * 2;
        }

        update() {
            this.angle += this.speed;
            this.orbitOffset += 0.008;
        }

        draw() {
            const cx = width * this.xRatio + Math.cos(this.orbitOffset) * 28;
            const cy = height * this.yRatio + Math.sin(this.orbitOffset) * 22;

            ctx.save();
            ctx.translate(cx, cy);
            ctx.rotate(this.angle);

            ctx.beginPath();
            ctx.setLineDash(this.dashPattern);
            ctx.arc(0, 0, this.baseRadius, 0, Math.PI * 2);
            ctx.strokeStyle = `rgba(${this.color}, 0.15)`;
            ctx.lineWidth = 1.5;
            ctx.stroke();

            ctx.beginPath();
            ctx.setLineDash([]);
            ctx.arc(0, 0, this.baseRadius * 0.72, 0, Math.PI * 1.4);
            ctx.strokeStyle = `rgba(${this.color}, 0.25)`;
            ctx.lineWidth = 1.8;
            ctx.stroke();

            const satX = Math.cos(this.angle * 1.5) * this.baseRadius;
            const satY = Math.sin(this.angle * 1.5) * this.baseRadius;
            ctx.beginPath();
            ctx.arc(satX, satY, 3.5, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(${this.color}, 0.7)`;
            ctx.shadowBlur = 10;
            ctx.shadowColor = `rgba(${this.color}, 0.8)`;
            ctx.fill();

            ctx.restore();
        }
    }

    class NetworkNode {
        constructor() {
            this.x = Math.random() * width;
            this.y = Math.random() * height;
            this.vx = (Math.random() - 0.5) * 1.1;
            this.vy = (Math.random() - 0.5) * 1.1;
            this.radius = Math.random() * 2.2 + 1.5;
            this.color = Math.random() > 0.5 ? '139, 92, 246' : '16, 185, 129';
        }

        update() {
            this.x += this.vx;
            this.y += this.vy;

            if (this.x < 0 || this.x > width) this.vx *= -1;
            if (this.y < 0 || this.y > height) this.vy *= -1;
        }

        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(${this.color}, 0.6)`;
            ctx.shadowBlur = 6;
            ctx.shadowColor = `rgba(${this.color}, 0.6)`;
            ctx.fill();
            ctx.shadowBlur = 0;
        }
    }

    function initElements() {
        rings = [
            new TechRing(0.16, 0.28, 130, 0.004, '139, 92, 246', [14, 10]),
            new TechRing(0.84, 0.72, 150, -0.0035, '16, 185, 129', [18, 12]),
            new TechRing(0.80, 0.22, 85, 0.006, '56, 189, 248', [8, 8]),
            new TechRing(0.20, 0.78, 95, -0.005, '139, 92, 246', [10, 8])
        ];

        nodes = [];
        const nodeCount = Math.min(Math.floor((width * height) / 13000), 85);
        for (let i = 0; i < nodeCount; i++) {
            nodes.push(new NetworkNode());
        }
    }

    function drawFlowingThreads() {
        waveTime += 0.015;
        const threads = [
            { yBase: height * 0.22, amp: 35, freq: 0.0025, speed: 1.0, color: '139, 92, 246', alpha: 0.1 },
            { yBase: height * 0.52, amp: 45, freq: 0.0020, speed: -0.8, color: '56, 189, 248', alpha: 0.08 },
            { yBase: height * 0.82, amp: 38, freq: 0.0028, speed: 1.2, color: '16, 185, 129', alpha: 0.1 }
        ];

        threads.forEach(t => {
            ctx.beginPath();
            for (let x = 0; x <= width; x += 15) {
                const y = t.yBase + Math.sin(x * t.freq + waveTime * t.speed) * t.amp;
                if (x === 0) ctx.moveTo(x, y);
                else ctx.lineTo(x, y);
            }
            ctx.strokeStyle = `rgba(${t.color}, ${t.alpha})`;
            ctx.lineWidth = 1.5;
            ctx.stroke();
        });
    }

    function drawNodeConnections() {
        const maxDist = 165;
        for (let i = 0; i < nodes.length; i++) {
            for (let j = i + 1; j < nodes.length; j++) {
                const dx = nodes[i].x - nodes[j].x;
                const dy = nodes[i].y - nodes[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);

                if (dist < maxDist) {
                    const alpha = (1 - dist / maxDist) * 0.2;
                    ctx.beginPath();
                    ctx.moveTo(nodes[i].x, nodes[i].y);
                    ctx.lineTo(nodes[j].x, nodes[j].y);
                    ctx.strokeStyle = `rgba(${nodes[i].color}, ${alpha})`;
                    ctx.lineWidth = 1.1;
                    ctx.stroke();
                }
            }
        }
    }

    function animate() {
        ctx.clearRect(0, 0, width, height);

        drawFlowingThreads();

        for (let ring of rings) {
            ring.update();
            ring.draw();
        }

        for (let node of nodes) {
            node.update();
            node.draw();
        }
        drawNodeConnections();

        requestAnimationFrame(animate);
    }

    window.addEventListener('resize', resize);
    resize();
    animate();
</script>

</body>
</html>