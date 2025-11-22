<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    // 🔹 Liste des produits
    public function index()
    {
        $produits = Produit::orderBy('nom')->get();
        return view('produits.index', compact('produits'));
    }

    // 🔹 Formulaire de création
    public function create()
    {
        return view('produits.create');
    }

    // 🔹 Enregistrer un produit (sans prix_achat, stock = 0 forcé)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference'   => 'required|string|max:255|unique:produits,reference',
            'nom'         => 'required|string|max:255',
            'marque'      => 'nullable|string|max:255',
            'type'        => 'nullable|string|max:255',
            'couleur'     => 'nullable|string|max:255',
            'taille'      => 'nullable|string|max:255',
            'prix_vente'  => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        // Stock toujours 0 à la création
        $validated['stock'] = 0;

        Produit::create($validated);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit ajouté avec succès.');
    }

    // 🔹 Formulaire d’édition
    public function edit(Produit $produit)
    {
        return view('produits.edit', compact('produit'));
    }

    // 🔹 Mettre à jour un produit (sans prix_achat, stock non modifiable)
    public function update(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            'reference'   => 'required|string|max:255|unique:produits,reference,' . $produit->id,
            'nom'         => 'required|string|max:255',
            'marque'      => 'nullable|string|max:255',
            'type'        => 'nullable|string|max:255',
            'couleur'     => 'nullable|string|max:255',
            'taille'      => 'nullable|string|max:255',
            'prix_vente'  => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        // Empêcher toute modification du stock via l'interface
        unset($validated['stock']);

        $produit->update($validated);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit mis à jour avec succès.');
    }

    // 🔹 Supprimer un produit
    public function destroy(Produit $produit)
    {
        // Empêcher suppression si achat ou vente existe
        if ($produit->achatLignes()->exists()) {
            return back()->with('error', 'Impossible de supprimer ce produit : il a déjà été acheté.');
        }

        if ($produit->commandeLignes()->exists()) {
            return back()->with('error', 'Impossible de supprimer ce produit : il est présent dans une commande client.');
        }

        $produit->delete();

        return redirect()->route('produits.index')
            ->with('success', 'Produit supprimé.');
    }

    public function show($id)
    {
        $produit = Produit::findOrFail($id);
        return view('produits.show', compact('produit'));
    }
}
