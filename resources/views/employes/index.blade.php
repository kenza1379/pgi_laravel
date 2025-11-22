@extends('layouts.app')

@section('content')

<div class="w-full">

    <!-- TITRE + BOUTON AJOUT -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold tracking-wide">Liste des employés</h1>

        <a href="{{ route('employes.create') }}"  class="btn">
            + Ajouter un employé
        </a>
    </div>

    <!-- TABLEAU -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 overflow-hidden">

        <table class="w-full border-collapse">

            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="p-3 text-sm font-semibold text-gray-700">ID</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Prénom</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Nom</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Email</th> <!-- ⭐ AJOUT -->
                    <th class="p-3 text-sm font-semibold text-gray-700">Poste</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Salaire</th>
                    <th class="p-3 text-sm font-semibold text-gray-700">Date d’embauche</th>
                    <th class="p-3 text-sm font-semibold text-gray-700 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @foreach($employes as $employe)
                <tr class="hover:bg-gray-50 transition">

                    <td class="p-3 text-sm">{{ $employe->id }}</td>
                    <td class="p-3 text-sm">{{ $employe->prenom }}</td>
                    <td class="p-3 text-sm">{{ $employe->nom }}</td>
                    <td class="p-3 text-sm">{{ $employe->email }}</td> <!-- ⭐ AJOUT -->
                    <td class="p-3 text-sm">{{ $employe->poste }}</td>
                    <td class="p-3 text-sm">{{ number_format($employe->salaire, 2) }} €</td>
                    <td class="p-3 text-sm">{{ $employe->date_embauche }}</td>

                    <td class="p-3 text-center">
                        <div class="flex justify-center gap-2">

                            <!-- Modifier -->
                            <a href="{{ route('employes.edit', $employe->id) }}"
                               class="px-3 py-1 border border-gray-300 rounded-md text-sm hover:bg-gray-100 transition">
                                ✏️ Modifier
                            </a>

                            <!-- Supprimer -->
                            <form action="{{ route('employes.destroy', $employe->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Supprimer cet employé ?')"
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
