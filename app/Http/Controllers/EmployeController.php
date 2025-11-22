<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    public function index()
    {
        $employes = Employe::all();
        return view('employes.index', compact('employes'));
    }

    public function create()
    {
        return view('employes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
            'email' => 'required|email|unique:employes,email',
            'salaire' => 'required|numeric|min:0',
            'date_embauche' => 'required|date',
        ]);

        Employe::create($validated);
        return redirect()->route('employes.index')->with('success', 'Employé ajouté avec succès ✅');
    }

    public function edit(Employe $employe)
    {
        return view('employes.edit', compact('employe'));
    }

    public function update(Request $request, Employe $employe)
    {
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
            'email' => 'required|email|unique:employes,email,' . $employe->id,
            'salaire' => 'required|numeric|min:0',
            'date_embauche' => 'required|date',
        ]);

        $employe->update($validated);
        return redirect()->route('employes.index')->with('success', 'Employé mis à jour avec succès ✏️');
    }

    public function destroy(Employe $employe)
    {
        $employe->delete();
        return redirect()->route('employes.index')->with('success', 'Employé supprimé 🗑️');
    }
}
