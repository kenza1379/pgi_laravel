@extends('layouts.app')

@section('content')


<div class="w-full flex justify-center mt-12">

    <!-- Cadre principal -->
    <div class="w-full max-w-2xl bg-white p-12 rounded-2xl shadow-xl border border-gray-200">

        <!-- Titre -->
        <h1 class="text-3xl font-light tracking-wide text-center mb-3">
            AJOUTER UN CLIENT
        </h1>

        <p class="text-center text-gray-500 text-sm mb-10 leading-relaxed">
            Veuillez remplir les informations ci-dessous pour ajouter un nouveau client.
        </p>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('clients.store') }}">
            @csrf

            <!-- Champ Nom -->
            <div class="mb-5">
                <input type="text" name="nom" placeholder="Nom"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50" required>
            </div>

            <!-- Champ Prénom -->
            <div class="mb-5">
                <input type="text" name="prenom" placeholder="Prénom"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50">
            </div>

            <!-- Champ Email -->
            <div class="mb-5">
                <input type="email" name="email" placeholder="Email"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50">
            </div>

            <!-- Champ Téléphone -->
            <div class="mb-5">
                <input type="text" name="telephone" placeholder="Téléphone"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50">
            </div>

            <!-- Champ Adresse -->
            <div class="mb-10">
                <input type="text" name="adresse" placeholder="Adresse"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-black focus:border-black bg-gray-50">
            </div>

            <!-- Boutons -->
            <div class="flex justify-center gap-6">

                <!-- Bouton Retour -->
                <a href="{{ route('clients.index') }}"
                   class="px-6 py-2 border border-gray-400 text-gray-700 rounded-lg hover:bg-gray-100 transition font-medium shadow">
                    Retour
                </a>

                <!-- Bouton Enregistrer (bien visible) -->
                <button type="submit"
                    class="px-8 py-2.5 bg-black text-white rounded-lg hover:bg-gray-900 transition font-semibold shadow-md">
                    Enregistrer
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
