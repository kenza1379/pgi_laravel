@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-12">

    <div class="w-full max-w-2xl bg-white p-12 rounded-2xl shadow-xl border border-gray-200">

        <h1 class="text-3xl font-light tracking-wide text-center mb-10">
            Modifier l'achat
        </h1>

        <form method="POST" action="{{ route('achats.update', $achat->id) }}">
            @csrf @method('PUT')

            <div class="mb-5">
                <label class="text-sm text-gray-600">Fournisseur</label>
                <select name="fournisseur_id"
                        class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
                    @foreach($fournisseurs as $f)
                        <option value="{{ $f->id }}" {{ $achat->fournisseur_id == $f->id ? 'selected' : '' }}>
                            {{ $f->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-5">
                <label class="text-sm text-gray-600">Date d'achat</label>
                <input type="date" name="date_achat"
                    value="{{ $achat->date_achat }}"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
            </div>

            <div class="mb-5">
                <label class="text-sm text-gray-600">Montant total (€)</label>
                <input type="number" step="0.01" name="montant_total"
                    value="{{ $achat->montant_total }}"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
            </div>

            <div class="mb-5">
                <label class="text-sm text-gray-600">Statut</label>
                <select name="statut"
                        class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black">
                    <option value="en attente" {{ $achat->statut == 'en attente' ? 'selected' : '' }}>En attente</option>
                    <option value="validé" {{ $achat->statut
