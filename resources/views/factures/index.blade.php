@extends('layouts.app')

@section('content')

<div class="w-full">

    <!-- TITRE SANS BOUTON AJOUT -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold tracking-wide">Liste des factures</h1>
    </div>

    <!-- TABLEAU -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 overflow-hidden">

        <table class="w-full border-collapse">

            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="p-3 text-sm font-semibold text-gray-700">ID</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Client</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Commande</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Date</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Montant</th>
                    <th class="p-3 text-sm font-semibold text-gray-700 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @foreach ($factures as $facture)
                <tr class="hover:bg-gray-50 transition">

                    <td class="p-3 text-sm">{{ $facture->id }}</td>
                    <td class="p-3 text-sm">{{ $facture->client->prenom }} {{ $facture->client->nom }}</td>
                    <td class="p-3 text-sm">#{{ $facture->commande->id }}</td>
                    <td class="p-3 text-sm">{{ $facture->date_facture }}</td>
                    <td class="p-3 text-sm">{{ number_format($facture->montant_total,2) }} €</td>

                    <td class="p-3 text-center">
                        <div class="flex justify-center gap-2">

                            <!-- Voir -->
                            <a href="{{ route('factures.show', $facture->id) }}"
                               class="px-3 py-1 border border-gray-300 rounded-md text-sm hover:bg-gray-100 transition">
                                👁️ Voir
                            </a>

                            <!-- PDF -->
                            <a href="{{ route('factures.download', $facture->id) }}"
                               class="px-3 py-1 border border-blue-300 text-blue-600 rounded-md text-sm hover:bg-blue-100 transition">
                                📄 PDF
                            </a>

                            <!-- Supprimer -->
                            <form action="{{ route('factures.destroy', $facture->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Supprimer cette facture ?')"
                                        class="px-3 py-1 border border-red-300 text-red-600 rounded-md text-sm hover:bg-red-100 transition">
                                    🗑️
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection
