@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-10">

    <div class="w-full max-w-3xl bg-white p-10 rounded-xl shadow-lg border border-gray-200">

        <h1 class="text-3xl font-light text-center mb-8">
            Facture #{{ $facture->id }}
        </h1>

        <div class="grid grid-cols-2 gap-6 text-sm">

            <div>
                <p class="text-gray-500 text-xs uppercase">Client</p>
                <p class="text-lg font-semibold">{{ $facture->client->prenom }} {{ $facture->client->nom }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-xs uppercase">Commande</p>
                <p class="text-lg font-semibold">#{{ $facture->commande->id }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-xs uppercase">Date</p>
                <p class="text-lg font-semibold">{{ $facture->date_facture }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-xs uppercase">Montant total</p>
                <p class="text-lg font-semibold">{{ number_format($facture->montant_total,2) }} €</p>
            </div>

        </div>

        <div class="flex justify-between mt-12">

            <a href="{{ route('factures.index') }}"
                class="px-6 py-2 border border-gray-400 rounded-md hover:bg-gray-100 transition">
                ← Retour
            </a>

            <a href="{{ route('factures.download', $facture->id) }}"
                class="px-6 py-2 bg-black text-white rounded-md hover:bg-gray-900 transition">
                📄 Télécharger PDF
            </a>

        </div>

    </div>

</div>

@endsection
