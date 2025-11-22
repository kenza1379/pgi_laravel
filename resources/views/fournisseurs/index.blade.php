@extends('layouts.app')

@section('content')

<div class="w-full">

    <!-- TITRE + BOUTON AJOUT -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold tracking-wide">Liste des fournisseurs</h1>

        <a href="{{ route('fournisseurs.create') }}" class="btn">
            + Nouveau fournisseur
        </a>
    </div>

    <!-- TABLEAU -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 overflow-hidden">

        <table class="w-full border-collapse">

            <!-- EN-TÊTES -->
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="p-3 text-sm font-semibold text-gray-700">ID</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Nom</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Email</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Téléphone</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Adresse</th>
                    <th class="p-3 text-sm font-semibold text-gray-700 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @foreach($fournisseurs as $f)
                <tr class="hover:bg-gray-50 transition">

                    <td class="p-3 text-sm">{{ $f->id }}</td>
                    <td class="p-3 text-sm">{{ $f->nom }}</td>
                    <td class="p-3 text-sm">{{ $f->email }}</td>
                    <td class="p-3 text-sm">{{ $f->telephone }}</td>
                    <td class="p-3 text-sm">{{ $f->adresse }}</td>

                    <td class="p-3 text-center">
                        <div class="flex justify-center gap-2">

                            <!-- Modifier -->
                            <a href="{{ route('fournisseurs.edit', $f->id) }}"
                               class="px-3 py-1 border border-gray-300 rounded-md text-sm hover:bg-gray-100 transition">
                                ✏️ Modifier
                            </a>

                            <!-- Supprimer -->
                            <form action="{{ route('fournisseurs.destroy', $f->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Supprimer ce fournisseur ?')"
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
