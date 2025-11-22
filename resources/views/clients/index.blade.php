@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Clients</h1>

        <a href="{{ route('clients.create') }}" class="btn">
            + Ajouter un client
        </a>
    </div>

    <div class="bg-white shadow rounded border border-gray-300">
        <table class="w-full border-collapse">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="p-3 text-left text-sm font-semibold">ID</th>
                    <th class="p-3 text-left text-sm font-semibold">Nom</th>
                    <th class="p-3 text-left text-sm font-semibold">Prénom</th>
                    <th class="p-3 text-left text-sm font-semibold">Email</th>
                    <th class="p-3 text-left text-sm font-semibold">Téléphone</th>
                    <th class="p-3 text-left text-sm font-semibold">Adresse</th>
                    <th class="p-3 text-left text-sm font-semibold text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($clients as $client)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3 text-sm">{{ $client->id }}</td>
                        <td class="p-3 text-sm">{{ $client->nom }}</td>
                        <td class="p-3 text-sm">{{ $client->prenom }}</td>
                        <td class="p-3 text-sm">{{ $client->email }}</td>
                        <td class="p-3 text-sm">{{ $client->telephone }}</td>
                        <td class="p-3 text-sm">{{ $client->adresse }}</td>

                        <td class="p-3 text-center space-x-2">
                            <div class="flex justify-center gap-2">

                                <!-- Modifier -->
                                <a href="{{ route('clients.edit', $client->id) }}"
                                    class="px-3 py-1 border border-gray-300 rounded-md text-sm hover:bg-gray-100 transition">
                                    ✏️ Modifier
                                </a>

                                <!-- Supprimer -->
                                <form action="{{ route('clients.destroy', $client->id) }}"
                                    method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Supprimer ce client ?')"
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
