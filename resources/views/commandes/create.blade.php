@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-12">

    <div class="w-full max-w-4xl bg-white p-10 rounded-2xl shadow-xl border border-gray-200">

        <!-- Titre -->
        <h1 class="text-3xl font-light tracking-wide text-center mb-3">
            CRÉER UNE COMMANDE
        </h1>

        <p class="text-center text-gray-500 text-sm mb-10">
            Sélectionnez un client, ajoutez des produits et générez une nouvelle commande.
        </p>

        <form method="POST" action="{{ route('commandes.store') }}">
            @csrf

            <!-- Client -->
            <div class="mb-8">
                <label class="text-xs text-gray-500 mb-1 block">Client</label>
                <select name="client_id"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black"
                    required>
                    <option value="">-- Sélectionner un client --</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Date -->
            <div class="mb-10">
                <label class="text-xs text-gray-500 mb-1 block">Date de commande</label>
                <input type="date" name="date_commande"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black"
                    required>
            </div>

            <!-- Sous-titre Produits -->
            <h2 class="text-lg font-semibold mb-2">Produits</h2>

            <!-- Tableau -->
            <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden" id="lignes-table">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-2">Produit</th>
                        <th class="p-2">Prix (€)</th>
                        <th class="p-2">Quantité</th>
                        <th class="p-2">Total (€)</th>
                        <th class="p-2"></th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="border-t border-gray-200">
                        <!-- PRODUIT -->
                        <td class="p-2">
                            <select name="produit_id[]" class="w-full produit-select border border-gray-300 rounded p-2 bg-gray-50" required>
                                <option value="">-- Choisir --</option>
                                @foreach ($produits as $prod)
                                    <option value="{{ $prod->id }}">{{ $prod->nom }} ({{ $prod->reference }})</option>
                                @endforeach
                            </select>
                        </td>

                        <!-- PRIX -->
                        <td class="p-2">
                            <input type="number" name="prix_vente[]" readonly
                                class="w-full prix-field border border-gray-300 rounded p-2 bg-gray-100">
                        </td>

                        <!-- QUANTITÉ -->
                        <td class="p-2">
                            <input type="number" name="quantite[]" min="1" value="1"
                                class="w-full quantite-field border border-gray-300 rounded p-2 bg-gray-50" required>
                        </td>

                        <!-- TOTAL -->
                        <td class="p-2">
                            <input type="number" readonly
                                class="w-full total-field border border-gray-300 rounded p-2 bg-gray-100">
                        </td>

                        <!-- SUPPR -->
                        <td class="p-2 text-center">
                            <button type="button"
                                class="remove-line text-red-600 font-bold hover:text-red-800">X</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Ajouter ligne -->
            <button type="button" id="add-line"
                class="mt-4 px-5 py-2 border border-gray-400 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                + Ajouter une ligne
            </button>

            <!-- Boutons -->
            <div class="flex justify-center gap-6 mt-10">

                <a href="{{ route('commandes.index') }}"
                    class="px-6 py-2 border border-gray-400 text-gray-700 rounded-lg hover:bg-gray-100 transition shadow">
                    Retour
                </a>

                <button type="submit"
                    class="px-8 py-2.5 bg-black text-white rounded-lg hover:bg-gray-900 transition font-semibold shadow-md">
                    Créer la commande
                </button>

            </div>

        </form>
    </div>
</div>

@endsection


@section('scripts')
<script>
let produits = @json($produits);

// 🔵 Ajouter une ligne
document.getElementById('add-line').addEventListener('click', () => {
    let tbody = document.querySelector('#lignes-table tbody');
    let row = tbody.children[0].cloneNode(true);

    row.querySelectorAll('input').forEach(i => i.value = "");
    row.querySelector('.quantite-field').value = 1;
    row.querySelector('.produit-select').selectedIndex = 0;

    tbody.appendChild(row);
});

// 🔴 Supprimer une ligne
document.addEventListener('click', e => {
    if (e.target.classList.contains('remove-line')) {
        let rows = document.querySelectorAll('#lignes-table tbody tr');
        if (rows.length > 1) e.target.closest('tr').remove();
    }
});

// 🟢 Mise à jour auto des prix et totaux
document.addEventListener('change', e => {

    if (e.target.classList.contains('produit-select')) {
        let id = e.target.value;
        let row = e.target.closest('tr');

        let prixField = row.querySelector('.prix-field');
        let qteField  = row.querySelector('.quantite-field');
        let totalField = row.querySelector('.total-field');

        prixField.value = produits[id]?.prix_vente ?? "";

        if (prixField.value && qteField.value) {
            totalField.value = (prixField.value * qteField.value).toFixed(2);
        }
    }

    if (e.target.classList.contains('quantite-field')) {
        let row = e.target.closest('tr');
        let prix = row.querySelector('.prix-field').value;
        let qte  = e.target.value;
        let totalField = row.querySelector('.total-field');

        if (prix && qte) {
            totalField.value = (prix * qte).toFixed(2);
        }
    }
});
</script>
@endsection
