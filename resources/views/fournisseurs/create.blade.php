@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-12">

    <div class="w-full max-w-2xl bg-white p-12 rounded-2xl shadow-xl border border-gray-200">

        <h1 class="text-3xl font-light tracking-wide text-center mb-3">
            AJOUTER UN FOURNISSEUR
        </h1>

        <p class="text-center text-gray-500 text-sm mb-10">
            Veuillez remplir les informations ci-dessous.
        </p>

        <form method="POST" action="{{ route('fournisseurs.store') }}">
            @csrf

            <!-- Nom -->
            <div class="mb-5">
                <input type="text" name="nom" placeholder="Nom"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black"
                       required>
            </div>

            <!-- Email -->
            <div class="mb-5">
                <input type="email" name="email" placeholder="Email"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
            </div>

            <!-- Téléphone -->
            <div class="mb-5">
                <input type="text" name="telephone" placeholder="Téléphone"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
            </div>

            <!-- Adresse -->
            <div class="mb-10">
                <input type="text" name="adresse" placeholder="Adresse"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
            </div>

            <!-- Boutons -->
            <div class="flex justify-center gap-6">

                <a href="{{ route('fournisseurs.index') }}"
                   class="px-6 py-2 border border-gray-400 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    Retour
                </a>

                <button type="submit"
                        class="px-8 py-2.5 bg-black text-white rounded-lg hover:bg-gray-900 transition shadow-md">
                    Enregistrer
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
