@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Modifier la Présence</h1>

    <form method="POST" action="{{ route('presences.update', $presence->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Employé</label>
            <select name="employe_id" class="form-control" required>
                @foreach($employes as $employe)
                    <option value="{{ $employe->id }}" {{ $presence->employe_id == $employe->id ? 'selected' : '' }}>
                        {{ $employe->prenom }} {{ $employe->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="{{ $presence->date }}" required>
        </div>
        <div class="mb-3">
            <label>Statut</label>
            <select name="statut" class="form-control" required>
                <option value="Présent" {{ $presence->statut == 'Présent' ? 'selected' : '' }}>Présent</option>
                <option value="Absent" {{ $presence->statut == 'Absent' ? 'selected' : '' }}>Absent</option>
                <option value="Retard" {{ $presence->statut == 'Retard' ? 'selected' : '' }}>Retard</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">✅ Mettre à jour</button>
        <a href="{{ route('presences.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
</div>
@endsection
