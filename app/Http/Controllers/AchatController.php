<?php

namespace App\Http\Controllers;

use App\Models\Achat;
use App\Models\AchatLigne;
use App\Models\Fournisseur;
use App\Models\Produit;
use Illuminate\Http\Request;

class AchatController extends Controller
{
    // 📌 Liste des achats
    public function index()
    {
        $achats = Achat::with('fournisseur')->orderBy('date_achat', 'desc')->get();
        return view('achats.index', compact('achats'));
    }

    // 📌 Formulaire de création d'un achat PRO
    public function create()
    {
        $fournisseurs = Fournisseur::all();
        $produits = Produit::all();
        return view('achats.create', compact('fournisseurs', 'produits'));
    }

    // 📌 Enregistrer un achat + ses lignes (mais sans mise à jour du stock)
    public function store(Request $request)
    {
        $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'date_achat' => 'required|date',
            'produit_id.*' => 'required|exists:produits,id',
            'prix_achat.*' => 'required|numeric|min:0',
            'quantite.*' => 'required|integer|min:1',
        ]);

        // 🔹 Création de l'achat
        $achat = Achat::create([
            'fournisseur_id' => $request->fournisseur_id,
            'date_achat' => $request->date_achat,
            'montant_total' => 0, // sera recalculé
            'statut' => 'en attente',
        ]);

        $total = 0;

        // 🔹 Création des lignes
        foreach ($request->produit_id as $index => $produit_id) {

            $prix = $request->prix_achat[$index];
            $qte = $request->quantite[$index];
            $ligne_total = $prix * $qte;

            AchatLigne::create([
                'achat_id' => $achat->id,
                'produit_id' => $produit_id,
                'prix_achat' => $prix,
                'quantite' => $qte,
                'total' => $ligne_total,
            ]);

            $total += $ligne_total;
        }

        // 🔹 Mise à jour du montant total
        $achat->update([
            'montant_total' => $total
        ]);

        return redirect()->route('achats.index')->with('success', 'Achat enregistré (en attente de validation).');
    }

    // 📌 Voir un achat + ses lignes
    public function show(Achat $achat)
    {
        $achat->load('lignes.produit', 'fournisseur');
        return view('achats.show', compact('achat'));
    }

    // 📌 Valider l'achat = mise à jour des stocks
    public function valider(Achat $achat)
    {
        if ($achat->statut === 'validé') {
            return back()->with('error', 'Cet achat est déjà validé.');
        }

        foreach ($achat->lignes as $ligne) {
            $produit = $ligne->produit;
            $produit->stock += $ligne->quantite;
            $produit->save();
        }

        $achat->update(['statut' => 'validé']);

        return back()->with('success', 'Achat validé et stock mis à jour.');
    }

    // 📌 Supprimer un achat (possible seulement si non validé)
    public function destroy(Achat $achat)
    {
        if ($achat->statut === 'validé') {
            return back()->with('error', 'Impossible de supprimer un achat validé.');
        }

        $achat->lignes()->delete();
        $achat->delete();

        return redirect()->route('achats.index')->with('success', 'Achat supprimé.');
    }
}
