@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-10">

    <div class="w-full max-w-3xl bg-white p-12 rounded-xl shadow-lg border border-gray-200">

        <!-- Titre centré -->
        <h1 class="text-3xl font-light tracking-wide text-center mb-10">
            Détails du produit
        </h1>

        <!-- Contenu en 2 colonnes -->
        <div class="grid grid-cols-2 gap-8">

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Référence</p>
                <p class="text-lg font-semibold">{{ $produit->reference }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Nom</p>
                <p class="text-lg font-semibold">{{ $produit->nom }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Marque</p>
                <p class="text-lg font-semibold">{{ $produit->marque }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Prix de vente</p>
                <p class="text-lg font-semibold">{{ number_format($produit->prix_vente, 2) }} €</p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Stock</p>
                <p class="text-lg font-semibold {{ $produit->stock <= 2 ? 'text-red-600' : 'text-gray-800' }}">
                    {{ $produit->stock }}
                </p>
            </div>

        </div>

        <!-- Description séparée -->
        <div class="mt-10">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Description</p>
            <div class="bg-gray-50 p-4 rounded-md border border-gray-200 text-sm text-gray-700 leading-relaxed">
                {{ $produit->description ?? 'Aucune description.' }}
            </div>
        </div>

        <!-- Boutons -->
        <div class="flex justify-between mt-12">

            <a href="{{ route('produits.index') }}"
               class="px-6 py-2 border border-gray-400 text-gray-700 rounded-md hover:bg-gray-100 transition font-medium">
                ← Retour
            </a>

            <a href="{{ route('produits.edit', $produit->id) }}"
               class="px-6 py-2 bg-black text-white rounded-md font-semibold hover:bg-gray-900 transition shadow">
                Modifier
            </a>

        </div>

    </div>

</div>

@endsection
