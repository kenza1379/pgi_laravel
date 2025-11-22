@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Modifier une Commande</h1>

    <form method="POST" action="{{ route('commandes.update', $commande->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Client</label>
            <select name="client_id" class="form-control" required>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ $commande->client_id == $client->id ? 'selected' : '' }}>
                        {{ $client->prenom }} {{ $client->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Date de commande</label>
            <input type="date" name="date_commande" class="form-control" value="{{ $commande->date_commande }}" required>
        </div>
        <div class="mb-3">
            <label>Total (€)</label>
            <input type="number" step="0.01" name="total" class="form-control" value="{{ $commande->total }}" required>
        </div>
        <button type="submit" class="btn btn-success">✅ Mettre à jour</button>
        <a href="{{ route('commandes.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
</div>
@endsection
