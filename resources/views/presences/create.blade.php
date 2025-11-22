@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Enregistrer une Présence</h1>

    <form method="POST" action="{{ route('presences.store') }}">
        @csrf
        <div class="mb-3">
            <label>Employé</label>
            <select name="employe_id" class="form-control" required>
                <option value="">-- Sélectionner un employé --</option>
                @foreach($employes as $employe)
                    <option value="{{ $employe->id }}">{{ $employe->prenom }} {{ $employe->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Statut</label>
            <select name="statut" class="form-control" required>
                <option value="Présent">Présent</option>
                <option value="Absent">Absent</option>
                <option value="Retard">Retard</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">💾 Enregistrer</button>
        <a href="{{ route('presences.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
</div>
@endsection
