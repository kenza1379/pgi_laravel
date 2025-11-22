@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-10">

    <!-- Cadre -->
    <div class="w-full max-w-3xl bg-white p-12 rounded-xl shadow-lg border border-gray-200">

        <!-- Titre -->
        <h1 class="text-3xl font-light tracking-wide text-center mb-8">
            Modifier le vélo
        </h1>

        <form method="POST" action="{{ route('produits.update', $produit->id) }}">
            @csrf
            @method('PUT')

            <!-- GRID 2 colonnes -->
            <div class="grid grid-cols-2 gap-6">

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Référence</label>
                    <input type="text" name="reference"
                           value="{{ $produit->reference }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black"
                           required>
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Nom</label>
                    <input type="text" name="nom"
                           value="{{ $produit->nom }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black"
                           required>
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Marque</label>
                    <input type="text" name="marque"
                           value="{{ $produit->marque }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black">
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Type</label>
                    <input type="text" name="type"
                           value="{{ $produit->type }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black">
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Couleur</label>
                    <input type="text" name="couleur"
                           value="{{ $produit->couleur }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black">
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Taille</label>
                    <input type="text" name="taille"
                           value="{{ $produit->taille }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black">
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Prix de vente (€)</label>
                    <input type="number" step="0.01" name="prix_vente"
                           value="{{ $produit->prix_vente }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black"
                           required>
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Stock actuel</label>
                    <div class="w-full p-3 border border-gray-200 bg-gray-50 rounded-md text-sm text-gray-700">
                        {{ $produit->stock }}
                    </div>
                </div>

            </div>

            <!-- Description -->
            <div class="mt-8">
                <label class="text-xs text-gray-500 uppercase tracking-wide">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black">{{ $produit->description }}</textarea>
            </div>

            <!-- Boutons -->
            <div class="flex justify-between mt-10">

                <a href="{{ route('produits.index') }}"
                   class="px-6 py-2 border border-gray-400 text-gray-700 rounded-md hover:bg-gray-100 transition font-medium">
                    ← Retour
                </a>

                <button type="submit"
                    class="px-8 py-3 bg-black text-white rounded-md hover:bg-gray-900 transition font-semibold shadow-md">
                    Mettre à jour
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

