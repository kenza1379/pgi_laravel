@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-12">

    <div class="w-full max-w-2xl bg-white p-12 rounded-2xl shadow-xl border border-gray-200">

        <h1 class="text-3xl font-light tracking-wide text-center mb-10">
            Modifier l’employé
        </h1>

        <form method="POST" action="{{ route('employes.update', $employe->id) }}">
            @csrf
            @method('PUT')

            <!-- Prénom -->
            <div class="mb-5">
                <label class="text-sm text-gray-600">Prénom</label>
                <input type="text" name="prenom" value="{{ old('prenom', $employe->prenom) }}"
                       class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                       required>
            </div>

            <!-- Nom -->
            <div class="mb-5">
                <label class="text-sm text-gray-600">Nom</label>
                <input type="text" name="nom" value="{{ old('nom', $employe->nom) }}"
                       class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                       required>
            </div>

            <!-- Email -->
            <div class="mb-5">
                <label class="text-sm text-gray-600">Email</label>
                <input type="email" name="email" value="{{ old('email', $employe->email) }}"
                       class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                       required>

                @error('email')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Poste -->
            <div class="mb-5">
                <label class="text-sm text-gray-600">Poste</label>
                <input type="text" name="poste" value="{{ old('poste', $employe->poste) }}"
                       class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                       required>
            </div>

            <!-- Salaire -->
            <div class="mb-5">
                <label class="text-sm text-gray-600">Salaire (€)</label>
                <input type="number" step="0.01" name="salaire" value="{{ old('salaire', $employe->salaire) }}"
                       class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                       required>
            </div>

            <!-- Date d’embauche -->
            <div class="mb-10">
                <label class="text-sm text-gray-600">Date d’embauche</label>
                <input type="date" name="date_embauche" value="{{ old('date_embauche', $employe->date_embauche) }}"
                       class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                       required>
            </div>

            <!-- Boutons -->
            <div class="flex justify-center gap-6">
                <a href="{{ route('employes.index') }}"
                   class="px-6 py-2 border border-gray-400 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    Retour
                </a>

                <button type="submit"
                        class="px-8 py-2.5 bg-black text-white rounded-lg hover:bg-gray-900 transition shadow-md">
                    Mettre à jour
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
