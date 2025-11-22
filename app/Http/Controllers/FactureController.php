<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Commande;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with('commande.client')->get();
        return view('factures.index', compact('factures'));
    }

    public function create()
    {
        $commandes = Commande::with('client')->get();
        return view('factures.create', compact('commandes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'commande_id' => 'required|exists:commandes,id',
            'date_facture' => 'required|date',
            'montant_total' => 'required|numeric|min:0',
        ]);

        $commande = Commande::find($validated['commande_id']);

        Facture::create([
            'commande_id'   => $commande->id,
            'client_id'     => $commande->client_id,
            'date_facture'  => $validated['date_facture'],
            'montant_total' => $validated['montant_total'],
        ]);

        return redirect()->route('factures.index')
            ->with('success', 'Facture créée avec succès ✅');
    }

    public function show(Facture $facture)
    {
        // Charge tout pour l'affichage HTML
        $facture->load('client', 'commande.lignes.produit');

        return view('factures.show', compact('facture'));
    }

    public function destroy(Facture $facture)
    {
        $facture->delete();
        return redirect()->route('factures.index')->with('success', 'Facture supprimée 🗑️');
    }

    // 📄 Téléchargement PDF
    public function download(Facture $facture)
    {
        // Charge TOUT avant PDF sinon rien ne s'affiche
        $facture->load('client', 'commande.lignes.produit');

        // Charge la vue PDF
        $pdf = Pdf::loadView('factures.pdf', compact('facture'))
                  ->setPaper('a4');

        // Retourne le téléchargement
        return $pdf->download('facture_'.$facture->id.'.pdf');
    }
}
