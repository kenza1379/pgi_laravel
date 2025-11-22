@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-12">

    <div class="w-full max-w-3xl bg-white p-12 rounded-2xl shadow-xl border border-gray-200">

        <h1 class="text-3xl font-light tracking-wide text-center mb-3">
            NOUVEL ACHAT
        </h1>

        <p class="text-center text-gray-500 text-sm mb-10">
            Remplissez les informations ci-dessous pour enregistrer un nouvel achat.
        </p>

        <form method="POST" action="{{ route('achats.store') }}">
            @csrf

            <!-- Fournisseur -->
            <div class="mb-5">
                <select name="fournisseur_id"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black"
                    required>
                    <option value="">— Choisir un fournisseur —</option>
                    @foreach($fournisseurs as $f)
                        <option value="{{ $f->id }}">{{ $f->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Date -->
            <div class="mb-10">
                <input type="date" name="date_achat"
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm bg-gray-50 focus:ring-black focus:border-black"
                    required>
            </div>

            <!-- Lignes -->
            <h2 class="text-xl font-semibold mb-3">Produits</h2>

            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">

                <table class="w-full text-sm" id="lignesTable">
                    <thead class="text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="pb-2 text-left">Produit</th>
                            <th class="pb-2 text-left">Prix achat</th>
                            <th class="pb-2 text-left">Qté</th>
                            <th class="pb-2 text-left">Total</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <select name="produit_id[]" class="border border-gray-300 p-2 rounded w-full bg-white" required>
                                    <option value="">Choisir...</option>
                                    @foreach($produits as $p)
                                        <option value="{{ $p->id }}">{{ $p->reference }} — {{ $p->nom }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <td><input type="number" step="0.01" name="prix_achat[]" class="border p-2 rounded w-full prix"></td>

                            <td><input type="number" name="quantite[]" class="border p-2 rounded w-full quantite"></td>

                            <td><input type="number" class="border p-2 rounded w-full total" readonly></td>

                            <td>
                                <button type="button"
                                        class="px-3 py-1 border border-red-300 text-red-600 rounded-md text-sm removeRow">
                                    X
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <button type="button" id="addRow"
                        class="mt-3 px-4 py-1 border border-gray-400 rounded-md hover:bg-gray-100 text-sm">
                    + Ajouter une ligne
                </button>

            </div>

            <h3 class="text-lg font-medium">
                Total : <span id="montant_total">0.00</span> €
            </h3>

            <div class="flex justify-center gap-6 mt-10">
                <a href="{{ route('achats.index') }}"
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

<script>
document.getElementById('addRow').addEventListener('click', function () {
    const table = document.querySelector('#lignesTable tbody');
    const newRow = table.rows[0].cloneNode(true);

    newRow.querySelectorAll('input').forEach(input => input.value = '');
    newRow.querySelector('.total').value = '';

    table.appendChild(newRow);
    updateEvents();
});

function updateEvents() {
    document.querySelectorAll('.prix, .quantite').forEach(input =>
        input.addEventListener('input', updateTotals)
    );

    document.querySelectorAll('.removeRow').forEach(btn =>
        btn.addEventListener('click', function () {
            if (document.querySelectorAll('#lignesTable tbody tr').length > 1) {
                this.closest('tr').remove();
                updateTotals();
            }
        })
    );
}

function updateTotals() {
    let overallTotal = 0;

    document.querySelectorAll('#lignesTable tbody tr').forEach(row => {
        const prix = parseFloat(row.querySelector('.prix').value) || 0;
        const quantite = parseInt(row.querySelector('.quantite').value) || 0;
        const total = prix * quantite;

        row.querySelector('.total').value = total.toFixed(2);
        overallTotal += total;
    });

    document.getElementById('montant_total').textContent = overallTotal.toFixed(2);
}

updateEvents();
</script>

@endsection
