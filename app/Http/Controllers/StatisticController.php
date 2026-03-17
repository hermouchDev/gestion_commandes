<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use App\Models\Client;

class StatisticController extends Controller
{
    public function index()
    {
        $commandesParClient = Client::withCount('commandes')
            ->orderBy('commandes_count', 'desc')
            ->get();

        $chiffreAffairesParProduit = DB::table('details_commandes')
            ->join('produits', 'details_commandes.produit_id', '=', 'produits.id')
            ->select('produits.nom', DB::raw('SUM(details_commandes.quantite * details_commandes.prix_unitaire) as chiffre_d_affaires'))
            ->groupBy('produits.id', 'produits.nom')
            ->orderBy('chiffre_d_affaires', 'desc')
            ->get();

        return view('statistics.index', compact('commandesParClient', 'chiffreAffairesParProduit'));
    }
}
