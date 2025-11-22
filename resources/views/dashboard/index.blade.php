@extends('layouts.app')

@section('content')

<div class="w-full mx-0 px-0">

    <h1 class="text-2xl font-bold mb-6">Tableau de bord</h1>

    <!-- 🔹 CHIFFRES CLÉS -->
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white shadow p-3 rounded border border-gray-300">
            <p class="text-gray-600 text-xs">Ventes du mois</p>
            <p class="text-xl font-bold">{{ number_format($ventes_mois, 2) }} €</p>
        </div>

        <div class="bg-white shadow p-3 rounded border border-gray-300">
            <p class="text-gray-600 text-xs">Achats du mois</p>
            <p class="text-xl font-bold">{{ number_format($achats_mois, 2) }} €</p>
        </div>

        <div class="bg-white shadow p-3 rounded border border-gray-300">
            <p class="text-gray-600 text-xs">Bénéfice</p>
            <p class="text-xl font-bold">{{ number_format($benefice, 2) }} €</p>
        </div>

        <div class="bg-white shadow p-3 rounded border border-gray-300">
            <p class="text-gray-600 text-xs">Commandes</p>
            <p class="text-xl font-bold">{{ $nb_commandes }}</p>
        </div>
    </div>

    <!-- 🔹 GRAPHIQUES EN LIGNE 1 (CÔTE À CÔTÉ) -->
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div class="bg-white p-3 shadow rounded border border-gray-300">
            <h2 class="font-bold mb-2 text-xs">Ventes mensuelles</h2>
            <canvas id="chartVentes" height="120"></canvas>
        </div>

        <div class="bg-white p-3 shadow rounded border border-gray-300">
            <h2 class="font-bold mb-2 text-xs">Achats mensuels</h2>
            <canvas id="chartAchats" height="120"></canvas>
        </div>
    </div>

    <!-- 🔹 BENEFICE (compact) -->
    <div class="bg-white p-3 shadow rounded border border-gray-300 mb-4">
        <h2 class="font-bold mb-2 text-xs">Bénéfice mensuel</h2>
        <canvas id="chartBenefice" height="70"></canvas>
    </div>

    <!-- 🔹 SECTION FINALE : 2 colonnes -->
    <div class="grid grid-cols-2 gap-4">

        <!-- 🔸 COLONNE GAUCHE (Best + Stock) -->
        <div class="space-y-4">

            <div class="bg-white p-3 shadow rounded border border-gray-300">
                <h2 class="font-bold mb-2 text-xs">Produits les plus vendus</h2>
                <canvas id="chartBest" height="70"></canvas>
            </div>

            <div class="bg-white p-3 shadow rounded border border-gray-300">
                <h2 class="font-bold mb-2 text-xs">⚠️ Stock faible</h2>

                @forelse ($stock_faible as $p)
                    <p class="text-xs">{{ $p->nom }} — <strong>{{ $p->stock }}</strong> restants</p>
                @empty
                    <p class="text-xs">Aucun produit critique.</p>
                @endforelse
            </div>

        </div>

        <!-- 🔸 COLONNE DROITE (Ventes par type – taille idéale) -->
        <div class="bg-white p-3 shadow rounded border border-gray-300" style="height: 220px;">
            <h2 class="font-bold mb-1 text-xs">Ventes par type</h2>

            <div class="w-full flex justify-center items-center" style="height: 170px;">
                <canvas id="chartTypes" height="120"></canvas>
            </div>
        </div>

    </div>

</div>

@endsection


@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const mois = [1,2,3,4,5,6,7,8,9,10,11,12];

// ------- VENTES -------
new Chart(document.getElementById('chartVentes'), {
    type: 'line',
    data: {
        labels: mois,
        datasets: [{
            data: @json(array_values($ventes_par_mois_array)),
            borderColor: "black",
            borderWidth: 2,
            tension: 0.3
        }]
    },
    options: { plugins:{ legend:{ display:false }} }
});

// ------- ACHATS -------
new Chart(document.getElementById('chartAchats'), {
    type: 'line',
    data: {
        labels: mois,
        datasets: [{
            data: @json(array_values($achats_par_mois_array)),
            borderColor: "gray",
            borderWidth: 2,
            tension: 0.3
        }]
    },
    options:{ plugins:{ legend:{ display:false }} }
});

// ------- BENEFICE -------
new Chart(document.getElementById('chartBenefice'), {
    type: 'bar',
    data: {
        labels: mois,
        datasets: [{
            data: @json(array_values($benefice_par_mois_array)),
            backgroundColor: "black"
        }]
    },
    options:{ plugins:{ legend:{ display:false }} }
});

// ------- BEST SELLERS -------
new Chart(document.getElementById('chartBest'), {
    type: 'bar',
    data: {
        labels: @json($top_produits->pluck('nom')),
        datasets: [{
            data: @json($top_produits->pluck('total_vendu')),
            backgroundColor: "gray"
        }]
    },
    options:{ plugins:{ legend:{ display:false }} }
});

// ------- TYPES -------
new Chart(document.getElementById('chartTypes'), {
    type: 'doughnut',
    data: {
        labels: @json($ventes_par_type->pluck('type')),
        datasets: [{
            data: @json($ventes_par_type->pluck('total')),
            backgroundColor: ["black","gray","#bfbfbf","#e5e5e5"],
        }]
    },
    options:{
        cutout: '55%',
        plugins:{ legend:{ display:false } }
    }
});
</script>

@endsection
