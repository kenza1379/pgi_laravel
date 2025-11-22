@extends('layouts.app')

@section('content')

<div class="w-full">

   

        <!-- TITRE + BOUTON AJOUT -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold tracking-wide">Liste des commandes</h1>

            <a href="{{ route('commandes.create') }}"  class="btn">
                + Nouvelle commande
            </a>
        </div>
    
     <div class="bg-white shadow-md rounded-lg border border-gray-200 overflow-hidden">

        <!-- TABLEAU -->
        <table class="w-full border-collapse">

            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="p-3 text-sm font-semibold text-gray-700">ID</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Client</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Date</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Total (€)</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Statut</th>
                    <th class="p-3 text-sm font-semibold text-gray-700 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @foreach($commandes as $cmd)
                <tr class="hover:bg-gray-50 transition">

                    <td class="p-3 text-sm">{{ $cmd->id }}</td>

                    <td class="p-3 text-sm">
                        {{ $cmd->client->nom }} {{ $cmd->client->prenom }}
                    </td>

                    <td class="p-3 text-sm">{{ $cmd->date_commande }}</td>

                    <td class="p-3 text-sm">
                        {{ number_format($cmd->montant_total, 2) }} €
                    </td>

                    <td class="p-3 text-sm">
                        @if($cmd->statut === 'validée')
                            <span class="text-green-600 font-semibold">Validée</span>
                        @elseif($cmd->statut === 'annulée')
                            <span class="text-red-600 font-semibold">Annulée</span>
                        @else
                            <span class="text-yellow-600 font-semibold">En attente</span>
                        @endif
                    </td>

                    <td class="p-3 text-center">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('commandes.show', $cmd->id) }}"
                               class="px-3 py-1 border border-gray-300 rounded-md text-sm hover:bg-gray-100 transition">
                                👁️ Voir
                            </a>

                            @if($cmd->statut !== 'validée')
                            <form action="{{ route('commandes.destroy', $cmd->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cette commande ?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 border border-red-300 text-red-600 rounded-md text-sm hover:bg-red-100 transition">
                                    🗑️ Supprimer
                                </button>
                            </form>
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
