@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-10">

    <!-- Titre animé -->
    <h1 class="text-4xl font-bold text-center mb-4">
        <span id="typewriter" class="border-r-4 border-blue-500 pr-2"></span>
    </h1>

    <!-- Description -->
    <p class="text-center text-gray-600 mb-10 text-lg">
        Bienvenue sur votre panneau d'administration.<br>
        Utilisez le menu ci-dessous pour accéder aux différents modules du PGI.
    </p>

    <!-- Les 4 modules -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">

        <!-- RH -->
        <a href="{{ route('employes.index') }}"
           class="block bg-white shadow-lg hover:shadow-2xl transition rounded-xl p-6 text-center border border-gray-200">
            <h2 class="text-2xl font-semibold mb-2 text-blue-600">👥 Ressources Humaines</h2>
            <p class="text-gray-500">Gestion des employés et des présences</p>
        </a>

        <!-- Ventes -->
        <a href="{{ route('clients.index') }}"
           class="block bg-white shadow-lg hover:shadow-2xl transition rounded-xl p-6 text-center border border-gray-200">
            <h2 class="text-2xl font-semibold mb-2 text-green-600">🛒 Ventes</h2>
            <p class="text-gray-500">Clients, commandes et facturation</p>
        </a>

        <!-- Achats -->
        <a href="{{ route('fournisseurs.index') }}"
           class="block bg-white shadow-lg hover:shadow-2xl transition rounded-xl p-6 text-center border border-gray-200">
            <h2 class="text-2xl font-semibold mb-2 text-purple-600">📦 Achats</h2>
            <p class="text-gray-500">Fournisseurs, commandes d'achat</p>
        </a>

        <!-- Stocks -->
        <a href="{{ route('produits.index') }}"
           class="block bg-white shadow-lg hover:shadow-2xl transition rounded-xl p-6 text-center border border-gray-200">
            <h2 class="text-2xl font-semibold mb-2 text-orange-600">🏷️ Stocks</h2>
            <p class="text-gray-500">Produits, inventaire et mouvements</p>
        </a>

    </div>
</div>

<!-- Animation machine à écrire -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const text = "Bienvenue, Administrateur";
        let i = 0;

        function type() {
            if (i < text.length) {
                document.getElementById("typewriter").textContent += text.charAt(i);
                i++;
                setTimeout(type, 80);
            }
        }
        type();
    });
</script>

@endsection
