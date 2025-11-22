@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-12">

    <div class="w-full max-w-2xl bg-white p-12 rounded-2xl shadow-xl border border-gray-200">

        <h1 class="text-3xl font-light tracking-wide text-center mb-3">
            AJOUTER UN EMPLOYÉ
        </h1>

        <p class="text-center text-gray-500 text-sm mb-10">
            Remplissez les informations ci-dessous.
        </p>

        <form method="POST" action="{{ route('employes.store') }}">
            @csrf

            <!-- Prénom -->
            <div class="mb-5">
                <input type="text" name="prenom" placeholder="Prénom"
                    class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                    value="{{ old('prenom') }}" required>
            </div>

            <!-- Nom -->
            <div class="mb-5">
                <input type="text" name="nom" placeholder="Nom"
                    class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                    value="{{ old('nom') }}" required>
            </div>

            <!-- Email -->
            <div class="mb-5">
                <input type="email" name="email" placeholder="Email"
                    class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                    value="{{ old('email') }}" required>

                @error('email')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Poste -->
            <div class="mb-5">
                <input type="text" name="poste" placeholder="Poste"
                    class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                    value="{{ old('poste') }}" required>
            </div>

            <!-- Salaire -->
            <div class="mb-5">
                <input type="number" step="0.01" name="salaire" placeholder="Salaire (€)"
                    class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                    value="{{ old('salaire') }}" required>
            </div>

            <!-- Date d’embauche -->
            <div class="mb-10">
                <input type="date" name="date_embauche"
                    class="w-full p-3 border border-gray-300 bg-gray-50 rounded-lg text-sm focus:ring-black focus:border-black"
                    value="{{ old('date_embauche') }}" required>
            </div>

            <!-- Boutons -->
            <div class="flex justify-center gap-6">

                <a href="{{ route('employes.index') }}"
                    class="px-6 py-2 border border-gray-400 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    Retour
                </a>

                <button type="submit"
                        class="px-8 py-2.5 bg-black text-white rounded-lg hover:bg-gray-900 transition shadow-md">
                    Enregistrer
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
