<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use App\Models\Employe;
use Illuminate\Http\Request;

class PresenceController extends Controller
{
    public function index()
    {
        $presences = Presence::with('employe')->get();
        return view('presences.index', compact('presences'));
    }

    public function create()
    {
        $employes = Employe::all();
        return view('presences.create', compact('employes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'date' => 'required|date',
            'statut' => 'required|in:Présent,Absent,Retard',
        ]);

        Presence::create($validated);
        return redirect()->route('presences.index')->with('success', 'Présence enregistrée ✅');
    }

    public function edit(Presence $presence)
    {
        $employes = Employe::all();
        return view('presences.edit', compact('presence', 'employes'));
    }

    public function update(Request $request, Presence $presence)
    {
        $validated = $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'date' => 'required|date',
            'statut' => 'required|in:Présent,Absent,Retard',
        ]);

        $presence->update($validated);
        return redirect()->route('presences.index')->with('success', 'Présence mise à jour ✏️');
    }

    public function destroy(Presence $presence)
    {
        $presence->delete();
        return redirect()->route('presences.index')->with('success', 'Présence supprimée 🗑️');
    }
}
