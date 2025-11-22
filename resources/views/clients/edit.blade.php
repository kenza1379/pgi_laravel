@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-10">

    <!-- Cadre -->
    <div class="w-full max-w-3xl bg-white p-12 rounded-xl shadow-lg border border-gray-200">

        <!-- Titre -->
        <h1 class="text-3xl font-light tracking-wide text-center mb-8">
            Modifier le client
        </h1>

        <form method="POST" action="{{ route('clients.update', $client->id) }}">
            @csrf
            @method('PUT')

            <!-- GRID 2 colonnes -->
            <div class="grid grid-cols-2 gap-6">

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Nom</label>
                    <input type="text" name="nom"
                           value="{{ $client->nom }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black"
                           required>
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Prénom</label>
                    <input type="text" name="prenom"
                           value="{{ $client->prenom }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black"
                           required>
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Email</label>
                    <input type="email" name="email"
                           value="{{ $client->email }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black"
                           required>
                </div>

                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Téléphone</label>
                    <input type="text" name="telephone"
                           value="{{ $client->telephone }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black">
                </div>

                <div class="col-span-2">
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Adresse</label>
                    <input type="text" name="adresse"
                           value="{{ $client->adresse }}"
                           class="w-full border border-gray-300 rounded-md p-3 text-sm focus:ring-black focus:border-black">
                </div>

            </div>

            <!-- Boutons -->
            <div class="flex justify-between mt-10">

                <a href="{{ route('clients.index') }}"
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
