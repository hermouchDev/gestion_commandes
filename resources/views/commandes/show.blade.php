<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails de la Commande #') }}{{ $commande->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">Informations Générales</h3>
                        <a href="{{ route('commandes.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition-colors duration-200">
                            Retour à la liste
                        </a>
                    </div>
                    
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600 text-sm font-bold">Client:</p>
                            <p class="text-gray-900">{{ $commande->client->nom }} {{ $commande->client->prenom }}</p>
                            <p class="text-gray-600 text-sm mt-1">{{ $commande->client->email }}</p>
                            <p class="text-gray-600 text-sm">{{ $commande->client->telephone }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm font-bold">Date de Commande:</p>
                            <p class="text-gray-900">{{ $commande->date_commande }}</p>
                            
                            <p class="text-gray-600 text-sm font-bold mt-4">Statut:</p>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ ucfirst($commande->statut) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">Produits dans cette commande</h3>
                        <a href="{{ route('commandes.addProducts', $commande) }}" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded transition-colors duration-200">
                            Ajouter des Produits
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="py-2 px-4 border-b border-r text-left">Produit</th>
                                    <th class="py-2 px-4 border-b border-r text-left">Quantité</th>
                                    <th class="py-2 px-4 border-b border-r text-left">Prix Unitaire</th>
                                    <th class="py-2 px-4 border-b border-r text-left">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $totalCommande = 0; @endphp
                                @forelse ($commande->produits as $produit)
                                    @php 
                                        $totalLigne = $produit->pivot->quantite * $produit->pivot->prix_unitaire;
                                        $totalCommande += $totalLigne;
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-2 px-4 border-b border-r">{{ $produit->nom }}</td>
                                        <td class="py-2 px-4 border-b border-r">{{ $produit->pivot->quantite }}</td>
                                        <td class="py-2 px-4 border-b border-r">{{ number_format($produit->pivot->prix_unitaire, 2) }} €</td>
                                        <td class="py-2 px-4 border-b border-r font-semibold">{{ number_format($totalLigne, 2) }} €</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-gray-500">Aucun produit dans cette commande.</td>
                                    </tr>
                                @endforelse
                                    <tr class="bg-gray-100">
                                        <td colspan="3" class="py-3 px-4 border-t text-right font-bold text-lg">Total de la commande:</td>
                                        <td class="py-3 px-4 border-t font-bold text-lg text-blue-600">{{ number_format($totalCommande, 2) }} €</td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
