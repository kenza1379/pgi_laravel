@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-12">

    <div class="w-full max-w-2xl bg-white p-12 rounded-2xl shadow-xl border border-gray-200">

        <h1 class="text-3xl font-light tracking-wide text-center mb-10">
            Modifier le fournisseur
        </h1>

        <form method="POST" action="{{ route('fournisseurs.update', $fournisseur->id) }}">
            @csrf @method('PUT')

            <!-- Nom -->
            <div class="mb-5">
                <label class="text-sm text-gray-600">Nom</label>
                <input type="text" name="nom" value="{{ $fournisseur->nom }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black"
                       required>
            </div>

            <!-- Email -->
            <div class="mb-5">
                <label class="text-sm text-gray-600">Email</label>
                <input type="email" name="email" value="{{ $fournisseur->email }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
            </div>

            <!-- Telephone -->
            <div class="mb-5">
                <label class="text-sm text-gray-600">Téléphone</label>
                <input type="text" name="telephone" value="{{ $fournisseur->telephone }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
            </div>

            <!-- Adresse -->
            <div class="mb-5">
                <label class="text-sm text-gray-600">Adresse</label>
                <input type="text" name="adresse" value="{{ $fournisseur->adresse }}"
                       class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
            </div>

            <!-- Boutons -->
            <div class="flex justify-center gap-6 mt-10">
                <a href="{{ route('fournisseurs.index') }}"
                   class="px-6 py-2 border border-gray-400 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    Retour
                </a>

                <button type="submit"
                        class="px-8 py-2.5 bg-black text-white rounded-lg hover:bg-gray-900 transition shadow-md">
                    Mettre à jour
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
