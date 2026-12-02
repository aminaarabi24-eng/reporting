<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Benifice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card p-4 shadow-sm">
        <h2>Benifice</h2>

        <p>Bienvenue {{ auth()->user()->name }}</p>

        @if(auth()->user()->role === 'admin')
            <span class="badge bg-primary">ADMIN</span>
        @else
            <span class="badge bg-success">UTILISATEUR</span>
        @endif

        <hr>

        <p>Connexion réussie.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger">Déconnexion</button>
        </form>
    </div>
</div>

</body>
</html>
