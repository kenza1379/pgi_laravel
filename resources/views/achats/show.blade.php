@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-10">

    <div class="w-full max-w-3xl bg-white p-12 rounded-xl shadow-lg border border-gray-200">

        <h1 class="text-3xl font-light tracking-wide text-center mb-10">
            Détails de l'achat #{{ $achat->id }}
        </h1>

        <div class="grid grid-cols-2 gap-8">

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Fournisseur</p>
                <p class="text-lg font-semibold">{{ $achat->fournisseur->nom }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Date</p>
                <p class="text-lg font-semibold">{{ $achat->date_achat }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Statut</p>
                <p class="text-lg font-semibold
                    @if($achat->statut === 'validé') text-green-600
                    @else text-yellow-600 @endif">
                    {{ ucfirst($achat->statut) }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Total (€)</p>
                <p class="text-lg font-semibold">
                    {{ number_format($achat->montant_total, 2) }} €
                </p>
            </div>

        </div>

        <!-- Produits -->
        <div class="mt-12">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-3">Lignes d'achat</p>

            <div class="bg-gray-50 rounded-lg border border-gray-200 p-4">

                <table class="w-full text-sm">
                    <thead class="text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="pb-2 text-left">Produit</th>
                            <th class="pb-2 text-left">Prix</th>
                            <th class="pb-2 text-left">Qté</th>
                            <th class="pb-2 text-left">Total</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @foreach($achat->lignes as $ligne)
                        <tr>
                            <td class="py-2">{{ $ligne->produit->reference }} — {{ $ligne->produit->nom }}</td>
                            <td>{{ number_format($ligne->prix_achat, 2) }} €</td>
                            <td>{{ $ligne->quantite }}</td>
                            <td>{{ number_format($ligne->total, 2) }} €</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>

        <!-- Boutons -->
        <div class="flex justify-between mt-12">

            <a href="{{ route('achats.index') }}"
               class="px-6 py-2 border border-gray-400 text-gray-700 rounded-md hover:bg-gray-100 transition">
                ← Retour
            </a>

            @if($achat->statut !== 'validé')
                <a href="{{ route('achats.valider', $achat->id) }}"
                   class="px-6 py-2 bg-black text-white rounded-md font-semibold hover:bg-gray-900 transition shadow">
                    Valider l'achat
                </a>
            @endif

        </div>

    </div>

</div>

@endsection
