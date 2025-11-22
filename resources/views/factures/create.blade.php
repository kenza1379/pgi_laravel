@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-12">

    <div class="w-full max-w-2xl bg-white p-10 rounded-xl shadow-lg border border-gray-200">

        <h1 class="text-2xl font-light tracking-wide text-center mb-10">
            Créer une facture
        </h1>

        <form method="POST" action="{{ route('factures.store') }}">
            @csrf

            <!-- Commande -->
            <div class="mb-6">
                <label class="text-sm text-gray-600 mb-1 block">Commande associée</label>
                <select name="commande_id"
                        class="w-full p-3 border border-gray-300 bg-gray-50 rounded-md"
                        required>
                    <option value="">— Sélectionner —</option>
                    @foreach($commandes as $commande)
                        <option value="{{ $commande->id }}">
                            #{{ $commande->id }} — {{ $commande->client->prenom }} {{ $commande->client->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Date -->
            <div class="mb-6">
                <label class="text-sm text-gray-600 mb-1 block">Date de facture</label>
                <input type="date" name="date_facture"
                       class="w-full p-3 border border-gray-300 bg-gray-50 rounded-md"
                       required>
            </div>

            <!-- Montant -->
            <div class="mb-10">
                <label class="text-sm text-gray-600 mb-1 block">Montant total (€)</label>
                <input type="number" step="0.01" name="montant_total"
                       class="w-full p-3 border border-gray-300 bg-gray-50 rounded-md"
                       required>
            </div>

            <!-- Boutons -->
            <div class="flex justify-center gap-5">

                <a href="{{ route('factures.index') }}"
                   class="px-6 py-2 border border-gray-400 rounded-md hover:bg-gray-100 transition">
                    Retour
                </a>

                <button type="submit"
                        class="px-7 py-2 bg-black text-white rounded-md hover:bg-gray-900 transition shadow-md">
                    Enregistrer
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
