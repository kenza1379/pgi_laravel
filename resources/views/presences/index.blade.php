@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Suivi des Présences</h1>

    <a href="{{ route('presences.create') }}"  class="btn">
        ➕ Nouvelle présence
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Employé</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($presences as $presence)
                <tr>
                    <td>{{ $presence->id }}</td>
                    <td>{{ $presence->employe->prenom }} {{ $presence->employe->nom }}</td>
                    <td>{{ $presence->date }}</td>
                    <td>{{ $presence->statut }}</td>
                    <td>
                        <a href="{{ route('presences.edit', $presence->id) }}" class="btn btn-warning btn-sm">✏️ Modifier</a>
                        <form action="{{ route('presences.destroy', $presence->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette entrée ?')">🗑️ Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
