@extends('layouts.app')

@section('content')

<div class="w-full">

    <!-- TITRE + BOUTON AJOUT -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold tracking-wide">Liste des produits</h1>

        <a href="{{ route('produits.create') }}"  class="btn">
            + Ajouter un produit
        </a>
    </div>

    <!-- TABLEAU PRODUITS -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 overflow-hidden">

        <table class="w-full border-collapse">

            <!-- EN-TÊTES -->
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="p-3 text-sm font-semibold text-gray-700">Référence</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Nom</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Marque</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Prix vente</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Stock</th>
                    <th class="p-3 text-sm font-semibold text-gray-700 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @foreach ($produits as $produit)
                <tr class="hover:bg-gray-50 transition">

                    <td class="p-3 text-sm">{{ $produit->reference }}</td>
                    <td class="p-3 text-sm">{{ $produit->nom }}</td>
                    <td class="p-3 text-sm">{{ $produit->marque }}</td>
                    <td class="p-3 text-sm">{{ number_format($produit->prix_vente, 2) }} €</td>

                    <td class="p-3 text-sm">
                        @if ($produit->stock <= 2)
                            <span class="text-red-600 font-semibold">{{ $produit->stock }}</span>
                        @else
                            <span>{{ $produit->stock }}</span>
                        @endif
                    </td>

                    <td class="p-3 text-center">

                        <div class="flex justify-center gap-2">

                            <!-- BTN Voir -->
                            <a href="{{ route('produits.show', $produit->id) }}"
                                class="px-3 py-1 border border-gray-300 rounded-md text-sm hover:bg-gray-100 transition">
                                👁️ Voir
                            </a>

                            <!-- BTN Modifier -->
                            <a href="{{ route('produits.edit', $produit->id) }}"
                                class="px-3 py-1 border border-gray-300 rounded-md text-sm hover:bg-gray-100 transition">
                                ✏️ Modifier
                            </a>

                            <!-- BTN Supprimer -->
                            <form action="{{ route('produits.destroy', $produit->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Supprimer ce produit ?')"
                                        class="px-3 py-1 border border-red-300 text-red-600 rounded-md text-sm hover:bg-red-100 transition">
                                    🗑️ Supprimer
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
