<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Achat;
use App\Models\Produit;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 📈 1. Ventes du mois
        $ventes_mois = Commande::whereMonth('date_commande', now()->month)
            ->where('statut', 'validée')
            ->sum('montant_total');

        // 📉 2. Achats du mois
        $achats_mois = Achat::whereMonth('date_achat', now()->month)
            ->sum('montant_total');

        // 💰 3. Bénéfice du mois
        $benefice = $ventes_mois - $achats_mois;

        // 🧾 4. Nombre total de commandes
        $nb_commandes = Commande::count();

        // 📈 5. VENTES par mois brut depuis la BD
        $ventes_par_mois = Commande::select(
            DB::raw('MONTH(date_commande) as mois'),
            DB::raw('SUM(montant_total) as total')
        )
        ->where('statut', 'validée')
        ->groupBy('mois')
        ->orderBy('mois')
        ->pluck('total', 'mois');

        // 📉 6. ACHATS par mois brut
        $achats_par_mois = Achat::select(
            DB::raw('MONTH(date_achat) as mois'),
            DB::raw('SUM(montant_total) as total')
        )
        ->groupBy('mois')
        ->orderBy('mois')
        ->pluck('total', 'mois');

        // 🔧 7. NORMALISATION → toujours 12 mois dans le bon ordre
        $ventes_par_mois_array = array_fill(1, 12, 0);
        foreach ($ventes_par_mois as $mois => $total) {
            $ventes_par_mois_array[$mois] = $total;
        }

        $achats_par_mois_array = array_fill(1, 12, 0);
        foreach ($achats_par_mois as $mois => $total) {
            $achats_par_mois_array[$mois] = $total;
        }

        // 💵 8. Bénéfice mensuel = ventes - achats
        $benefice_par_mois_array = [];
        for ($m = 1; $m <= 12; $m++) {
            $benefice_par_mois_array[$m] = $ventes_par_mois_array[$m] - $achats_par_mois_array[$m];
        }

        // 🥇 9. Top 5 produits les plus vendus
        $top_produits = DB::table('commande_lignes')
            ->join('produits', 'produits.id', '=', 'commande_lignes.produit_id')
            ->select('produits.nom', DB::raw('SUM(commande_lignes.quantite) as total_vendu'))
            ->groupBy('produits.nom')
            ->orderByDesc('total_vendu')
            ->limit(5)
            ->get();

        // 🧩 10. Répartition des ventes par type
        $ventes_par_type = DB::table('commande_lignes')
            ->join('produits', 'produits.id', '=', 'commande_lignes.produit_id')
            ->select('produits.type', DB::raw('SUM(commande_lignes.quantite) as total'))
            ->groupBy('produits.type')
            ->get();

        // ⚠️ 11. Stock faible
        $stock_faible = Produit::where('stock', '<=', 3)
            ->orderBy('stock', 'asc')
            ->get();

        return view('dashboard.index', compact(
            'ventes_mois',
            'achats_mois',
            'benefice',
            'nb_commandes',
            'top_produits',
            'ventes_par_type',
            'stock_faible',
            'ventes_par_mois_array',
            'achats_par_mois_array',
            'benefice_par_mois_array'
        ));
    }
}
