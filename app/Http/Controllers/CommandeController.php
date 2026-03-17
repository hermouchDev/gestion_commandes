<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Commande;
use App\Models\Client;
use App\Models\Produit;

class CommandeController extends Controller
{
    public function index()
    {
        // 10 commandes per page with relations
        $commandes = Commande::with(['client', 'produits'])->paginate(10);
        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('commandes.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_commande' => 'required|date',
            'statut' => 'required|string',
        ]);

        Commande::create($validated);

        return redirect()->route('commandes.index')->with('success', 'Commande créée avec succès.');
    }

    public function show(Commande $commande)
    {
        $commande->load(['client', 'produits']);
        return view('commandes.show', compact('commande'));
    }

    public function edit(Commande $commande)
    {
        $clients = Client::all();
        return view('commandes.edit', compact('commande', 'clients'));
    }

    public function update(Request $request, Commande $commande)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_commande' => 'required|date',
            'statut' => 'required|string',
        ]);

        $oldStatus = $commande->statut;
        
        $commande->update($validated);

        if ($oldStatus !== $commande->statut) {
            event(new \App\Events\CommandeStatusChanged($commande, $oldStatus));
        }

        return redirect()->route('commandes.index')->with('success', 'Commande modifiée avec succès.');
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();
        return redirect()->route('commandes.index')->with('success', 'Commande supprimée avec succès.');
    }

    public function addProducts(Commande $commande)
    {
        $produits = Produit::all();
        $commande->load('produits');
        return view('commandes.add_products', compact('commande', 'produits'));
    }

    public function storeProducts(Request $request, Commande $commande)
    {
        $validated = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        // Attach product to the command via the pivot table
        $commande->produits()->attach($request->produit_id, [
            'quantite' => $request->quantite,
            'prix_unitaire' => $request->prix_unitaire
        ]);

        return redirect()->route('commandes.show', $commande)->with('success', 'Produit ajouté à la commande avec succès.');
    }
}
