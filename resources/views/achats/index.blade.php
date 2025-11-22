@extends('layouts.app')

@section('content')

<div class="w-full">

    <!-- TITRE + BOUTON AJOUT -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold tracking-wide">Liste des achats</h1>

        <a href="{{ route('achats.create') }}" class="btn">
            + Nouvel achat
        </a>
    </div>

    <!-- TABLEAU -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 overflow-hidden">

        <table class="w-full border-collapse">

            <!-- EN-TÊTES -->
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="p-3 text-sm font-semibold text-gray-700">ID</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Fournisseur</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Date</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Montant total</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Statut</th>
                    <th class="p-3 text-sm font-semibold text-gray-700 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @foreach($achats as $achat)
                <tr class="hover:bg-gray-50 transition">

                    <td class="p-3 text-sm">{{ $achat->id }}</td>

                    <td class="p-3 text-sm">{{ $achat->fournisseur->nom }}</td>

                    <td class="p-3 text-sm">{{ $achat->date_achat }}</td>

                    <td class="p-3 text-sm">
                        {{ number_format($achat->montant_total, 2) }} €
                    </td>

                    <td class="p-3 text-sm">
                        @if($achat->statut === 'validé')
                            <span class="text-green-600 font-semibold">Validé</span>
                        @else
                            <span class="text-yellow-600 font-semibold">En attente</span>
                        @endif
                    </td>

                    <td class="p-3 text-center">

                        <div class="flex justify-center gap-2">

                            <!-- Voir -->
                            <a href="{{ route('achats.show', $achat->id) }}"
                                class="px-3 py-1 border border-gray-300 rounded-md text-sm hover:bg-gray-100 transition">
                                👁️ Voir
                            </a>

                            <!-- Valider -->
                            @if($achat->statut !== 'validé')
                                <a href="{{ route('achats.valider', $achat->id) }}"
                                   onclick="return confirm('Valider cet achat ?')"
                                   class="px-3 py-1 border border-green-300 text-green-700 rounded-md text-sm hover:bg-green-100 transition">
                                    ✅ Valider
                                </a>

                                <!-- Supprimer -->
                                <form action="{{ route('achats.destroy', $achat->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Supprimer cet achat ?')"
                                        class="px-3 py-1 border border-red-300 text-red-600 rounded-md text-sm hover:bg-red-100 transition">
                                        🗑️ Supprimer
                                    </button>
                                </form>
                            @else
                                <span class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-500">Validé</span>
                            @endif

                        </div>

                    </td>

                </tr>
                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection
