<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'PGI Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f3f3f3;
            color: #111;
            font-family: 'Inter', sans-serif;
        }

        /* HEADER */
        .topbar {
            background: #111;
            color: white;
            padding: 16px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .btn {
        background: #000 !important;
        color: #fff !important;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        }
        
        .btn:hover {
            background: #333 !important;
        }

        .topbar a {
            color: white;
            margin-right: 20px;
            font-size: 14px;
            text-decoration: none;
            opacity: 0.8;
            transition: 0.2s;
        }
        .topbar a:hover {
            opacity: 1;
        }

        /* BOUTON LOGOUT */
        .btn-logout {
            background: #333;
            padding: 8px 16px;
            border-radius: 6px;
            color: white;
            transition: 0.2s;
        }
        .btn-logout:hover {
            background: #555;
        }

        /* ZONE DE CONTENU */
        main {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <nav class="topbar">
        <div class="text-lg font-semibold">PGI Vélos</div>

        <div>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('clients.index') }}">Clients</a>
            <a href="{{ route('produits.index') }}">Produits</a>
            <a href="{{ route('commandes.index') }}">Ventes</a>
            <a href="{{ route('achats.index') }}">Achats</a>
            <a href="{{ route('factures.index') }}">Factures</a>
            <a href="{{ route('fournisseurs.index') }}">Fournisseurs</a>
            <a href="{{ route('employes.index') }}">RH</a>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-logout">Déconnexion</button>
        </form>
    </nav>

    <!-- CONTENU -->
    <main>
        @yield('content')
    </main>

    @yield('scripts')
</body>
</html>
