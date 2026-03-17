<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Statistiques') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nombre de commandes par client -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium mb-4 text-blue-600">Nombre de commandes par client</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="py-2 px-4 border-b border-r text-left">Client</th>
                                        <th class="py-2 px-4 border-b text-right">Nombre de Commandes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($commandesParClient as $client)
                                        <tr class="hover:bg-gray-50">
                                            <td class="py-2 px-4 border-b border-r">{{ $client->nom }} {{ $client->prenom }}</td>
                                            <td class="py-2 px-4 border-b text-right font-bold">{{ $client->commandes_count }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Chiffre d'affaires par produit -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium mb-4 text-green-600">Chiffre d'affaires par produit</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="py-2 px-4 border-b border-r text-left">Produit</th>
                                        <th class="py-2 px-4 border-b text-right">Chiffre d'affaires</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($chiffreAffairesParProduit as $produit)
                                        <tr class="hover:bg-gray-50">
                                            <td class="py-2 px-4 border-b border-r">{{ $produit->nom }}</td>
                                            <td class="py-2 px-4 border-b text-right font-bold text-green-700">{{ number_format($produit->chiffre_d_affaires, 2) }} €</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
