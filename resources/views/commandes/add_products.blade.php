<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un Produit à la Commande #') }}{{ $commande->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('commandes.storeProducts', $commande) }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="produit_id" class="block text-gray-700 text-sm font-bold mb-2">Produit:</label>
                            <select name="produit_id" id="produit_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="">-- Sélectionnez un produit --</option>
                                @foreach ($produits as $produit)
                                    <option value="{{ $produit->id }}" data-prix="{{ $produit->prix }}" {{ old('produit_id') == $produit->id ? 'selected' : '' }}>
                                        {{ $produit->nom }} (Stock: {{ $produit->stock }}, Prix: {{ $produit->prix }} €)
                                    </option>
                                @endforeach
                            </select>
                            @error('produit_id')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="quantite" class="block text-gray-700 text-sm font-bold mb-2">Quantité:</label>
                            <input type="number" min="1" name="quantite" id="quantite" value="{{ old('quantite', 1) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            @error('quantite')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="prix_unitaire" class="block text-gray-700 text-sm font-bold mb-2">Prix Unitaire (€):</label>
                            <input type="number" step="0.01" min="0" name="prix_unitaire" id="prix_unitaire" value="{{ old('prix_unitaire') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <p class="text-gray-500 text-xs mt-1">Sera rempli automatiquement en sélectionnant un produit, mais peut être modifié.</p>
                            @error('prix_unitaire')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Ajouter le produit
                            </button>
                            <a href="{{ route('commandes.show', $commande) }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const produitSelect = document.getElementById('produit_id');
            const prixInput = document.getElementById('prix_unitaire');
            
            produitSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    prixInput.value = selectedOption.getAttribute('data-prix');
                } else {
                    prixInput.value = '';
                }
            });
            
            // Initial trigger if a product is already selected (e.g. on validation error)
            if (produitSelect.value && !prixInput.value) {
                const selectedOption = produitSelect.options[produitSelect.selectedIndex];
                prixInput.value = selectedOption.getAttribute('data-prix');
            }
        });
    </script>
</x-app-layout>
