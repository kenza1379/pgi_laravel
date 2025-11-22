@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-10">

    <div class="w-full max-w-3xl bg-white p-12 rounded-xl shadow-lg border border-gray-200">

        <!-- Titre centré -->
        <h1 class="text-3xl font-light tracking-wide text-center mb-10">
            Détails de la commande #{{ $commande->id }}
        </h1>

        <!-- Infos principales en 2 colonnes -->
        <div class="grid grid-cols-2 gap-8">

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Client</p>
                <p class="text-lg font-semibold">
                    {{ $commande->client->nom }} {{ $commande->client->prenom }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Date</p>
                <p class="text-lg font-semibold">
                    {{ $commande->date_commande }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Statut</p>
                <p class="text-lg font-semibold
                    @if($commande->statut === 'validée') text-green-600
                    @elseif($commande->statut === 'annulée') text-red-600
                    @else text-yellow-600 @endif">
                    
                    {{ ucfirst($commande->statut) }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Total (€)</p>
                <p class="text-lg font-semibold">
                    {{ number_format($commande->montant_total, 2) }} €
                </p>
            </div>

        </div>

        <!-- PRODUITS -->
        <div class="mt-12">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-3">Produits de la commande</p>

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
                        @foreach($commande->lignes as $ligne)
                            <tr class="py-2">
                                <td class="py-2">{{ $ligne->produit->nom }}</td>
                                <td>{{ number_format($ligne->prix_vente, 2) }} €</td>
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

            <!-- RETOUR -->
            <a href="{{ route('commandes.index') }}"
               class="px-6 py-2 border border-gray-400 text-gray-700 rounded-md hover:bg-gray-100 transition font-medium">
                ← Retour
            </a>

            <!-- 🔥 Bouton VOIR LA FACTURE si elle existe -->
            @if($commande->facture)
                <a href="{{ route('factures.show', $commande->facture->id) }}"
                   class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition shadow">
                    📄 Voir la facture
                </a>
            @endif

            <!-- VALIDER LA COMMANDE -->
            @if($commande->statut !== 'validée')
                <a href="{{ route('commandes.valider', $commande->id) }}"
                   class="px-6 py-2 bg-black text-white rounded-md font-semibold hover:bg-gray-900 transition shadow">
                    Valider la commande
                </a>
            @endif

        </div>

    </div>

</div>

@endsection
