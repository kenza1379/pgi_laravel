<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\CommandeLigne;
use App\Models\Client;
use App\Models\Produit;
use App\Models\Facture; // 🔥 Ajouté pour créer une facture automatiquement
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    // 📌 Liste des commandes
    public function index()
    {
        $commandes = Commande::with('client')->orderBy('date_commande', 'desc')->get();
        return view('commandes.index', compact('commandes'));
    }

    // 📌 Formulaire de création
    public function create()
    {
        $clients = Client::all();
        $produits = Produit::all()->keyBy('id');
        return view('commandes.create', compact('clients', 'produits'));
    }

    // 📌 Enregistrer une commande + ses lignes
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_commande' => 'required|date',
            'produit_id.*' => 'required|exists:produits,id',
            'quantite.*' => 'required|integer|min:1',
        ]);

        $commande = Commande::create([
            'client_id'     => $request->client_id,
            'date_commande' => $request->date_commande,
            'montant_total' => 0,
            'statut'        => 'en attente',
        ]);

        $total = 0;

        foreach ($request->produit_id as $i => $prodId) {

            $produit = Produit::findOrFail($prodId);
            $prix    = $produit->prix_vente;
            $qte     = $request->quantite[$i];
            $ligneTotal = $prix * $qte;

            CommandeLigne::create([
                'commande_id' => $commande->id,
                'produit_id'  => $prodId,
                'prix_vente'  => $prix,
                'quantite'    => $qte,
                'total'       => $ligneTotal,
            ]);

            $total += $ligneTotal;
        }

        $commande->update(['montant_total' => $total]);

        return redirect()->route('commandes.index')
            ->with('success', 'Commande créée (en attente de validation).');
    }

    // 📌 Affichage d'une commande
    public function show(Commande $commande)
    {
        $commande->load('lignes.produit', 'client');
        return view('commandes.show', compact('commande'));
    }

    // 📌 Validation d'une commande = diminution du stock + création facture
    public function valider(Commande $commande)
    {
        if ($commande->statut === 'validée') {
            return back()->with('error', 'Cette commande est déjà validée.');
        }

        foreach ($commande->lignes as $ligne) {
            if ($ligne->produit->stock < $ligne->quantite) {
                return back()->with('error', "Stock insuffisant pour le produit : {$ligne->produit->nom}");
            }
        }

        // 🔥 Diminution réelle des stocks
        foreach ($commande->lignes as $ligne) {
            $produit = $ligne->produit;
            $produit->stock -= $ligne->quantite;
            $produit->save();
        }

        // 🔥 Statut validée
        $commande->update(['statut' => 'validée']);

        // 🔥 Création automatique d'une facture si inexistante
        if (!$commande->facture) {
            Facture::create([
                'commande_id'   => $commande->id,
                'client_id'     => $commande->client_id,
                'date_facture'  => now()->format('Y-m-d'),
                'montant_total' => $commande->montant_total,
            ]);
        }

        return back()->with('success', 'Commande validée. Stock mis à jour. La facture a été générée automatiquement.');
    }

    // 📌 Suppression (uniquement si non validée)
    public function destroy(Commande $commande)
    {
        if ($commande->statut === 'validée') {
            return back()->with('error', 'Impossible de supprimer une commande validée.');
        }

        $commande->lignes()->delete();
        $commande->delete();

        return redirect()->route('commandes.index')
            ->with('success', 'Commande supprimée.');
    }
}
