<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Produit;
use App\Models\Commande;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $client1 = Client::create(['nom' => 'Doe', 'prenom' => 'John', 'email' => 'john@example.com', 'telephone' => '1234567890', 'adresse' => '123 Main St']);
        $client2 = Client::create(['nom' => 'Smith', 'prenom' => 'Jane', 'email' => 'jane@example.com', 'telephone' => '0987654321', 'adresse' => '456 Oak Ave']);

        $produit1 = Produit::create(['nom' => 'Laptop', 'description' => 'High performance laptop', 'prix' => 1200.00, 'stock' => 10]);
        $produit2 = Produit::create(['nom' => 'Mouse', 'description' => 'Wireless mouse', 'prix' => 25.00, 'stock' => 50]);
        $produit3 = Produit::create(['nom' => 'Keyboard', 'description' => 'Mechanical keyboard', 'prix' => 80.00, 'stock' => 20]);

        $commande1 = Commande::create(['client_id' => $client1->id, 'date_commande' => now(), 'statut' => 'en_attente']);
        $commande1->produits()->attach($produit1->id, ['quantite' => 1, 'prix_unitaire' => $produit1->prix]);
        $commande1->produits()->attach($produit2->id, ['quantite' => 2, 'prix_unitaire' => $produit2->prix]);

        $commande2 = Commande::create(['client_id' => $client2->id, 'date_commande' => now()->subDays(2), 'statut' => 'livree']);
        $commande2->produits()->attach($produit3->id, ['quantite' => 1, 'prix_unitaire' => $produit3->prix]);
    }
}
