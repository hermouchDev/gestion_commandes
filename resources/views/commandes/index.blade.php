<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestion des Commandes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium">Liste des Commandes</h3>
                        <a href="{{ route('commandes.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded transition-colors duration-200">
                            Ajouter une Commande
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="py-2 px-4 border-b border-r text-left">ID</th>
                                    <th class="py-2 px-4 border-b border-r text-left">Client</th>
                                    <th class="py-2 px-4 border-b border-r text-left">Date</th>
                                    <th class="py-2 px-4 border-b border-r text-left">Statut</th>
                                    <th class="py-2 px-4 border-b border-r text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($commandes as $commande)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-2 px-4 border-b border-r">{{ $commande->id }}</td>
                                        <td class="py-2 px-4 border-b border-r">{{ $commande->client->nom }} {{ $commande->client->prenom }}</td>
                                        <td class="py-2 px-4 border-b border-r">{{ $commande->date_commande }}</td>
                                        <td class="py-2 px-4 border-b border-r">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                {{ ucfirst($commande->statut) }}
                                            </span>
                                        </td>
                                        <td class="py-2 px-4 border-b border-r text-sm">
                                            <a href="{{ route('commandes.show', $commande) }}" class="text-primary-600 hover:text-primary-900 mr-2">Détails</a>
                                            <a href="{{ route('commandes.edit', $commande) }}" class="text-amber-600 hover:text-amber-900 mr-2">Modifier</a>
                                            <form action="{{ route('commandes.destroy', $commande) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $commandes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
