@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-12">

    <!-- Cadre principal -->
    <div class="w-full max-w-2xl bg-white p-12 rounded-2xl shadow-xl border border-gray-200">

        <!-- Titre -->
        <h1 class="text-3xl font-light tracking-wide text-center mb-3">
            AJOUTER UN VÉLO
        </h1>

        <p class="text-center text-gray-500 text-sm mb-10 leading-relaxed">
            Veuillez renseigner les informations ci-dessous pour enregistrer un nouveau vélo dans votre inventaire.
        </p>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('produits.store') }}">
            @csrf

            <!-- Référence -->
            <div class="mb-5">
                <input type="text" name="reference" placeholder="Référence"
                       value="{{ old('reference') }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50" required>
            </div>

            <!-- Nom -->
            <div class="mb-5">
                <input type="text" name="nom" placeholder="Nom du vélo"
                       value="{{ old('nom') }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50" required>
            </div>

            <!-- Marque -->
            <div class="mb-5">
                <input type="text" name="marque" placeholder="Marque"
                       value="{{ old('marque') }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50">
            </div>

            <!-- Type -->
            <div class="mb-5">
                <input type="text" name="type" placeholder="Type (VTT, Route, Ville, etc.)"
                       value="{{ old('type') }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50">
            </div>

            <!-- Couleur -->
            <div class="mb-5">
                <input type="text" name="couleur" placeholder="Couleur"
                       value="{{ old('couleur') }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50">
            </div>

            <!-- Taille -->
            <div class="mb-5">
                <input type="text" name="taille" placeholder="Taille (S, M, L, 54, 56…)"
                       value="{{ old('taille') }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50">
            </div>

            <!-- Prix de vente -->
            <div class="mb-5">
                <input type="number" step="0.01" name="prix_vente" placeholder="Prix de vente (€)"
                       value="{{ old('prix_vente') }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50" required>
            </div>

            <!-- Stock initial (caché) -->
            <input type="hidden" name="stock" value="0">

            <!-- Description -->
            <div class="mb-10">
                <textarea name="description" rows="3" placeholder="Description"
                          class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50">{{ old('description') }}</textarea>
            </div>

            <!-- Boutons -->
            <div class="flex justify-center gap-6">

                <!-- Retour -->
                <a href="{{ route('produits.index') }}"
                   class="px-6 py-2 border border-gray-400 text-gray-700 rounded-lg hover:bg-gray-100 transition font-medium shadow">
                    Retour
                </a>

                <!-- Enregistrer (NOIR) -->
                <button type="submit"
                    class="px-8 py-2.5 bg-black text-white rounded-lg hover:bg-gray-900 transition font-semibold shadow-md">
                    Enregistrer
                </button>

            </div>

        </form>
    </div>

</div>

@endsection

