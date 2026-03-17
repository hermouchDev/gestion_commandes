# 📦 Gestion de Commandes

Application Laravel de gestion de commandes développée dans le cadre du module **M205 — Développer en back-end**.

**Formation** : Direction Régionale Casa - Settat  
**Année** : 2025/2026  
**Auteur** : BOUZYAN WAHIBA

---

## 📸 Aperçu de l'application

### Liste des Commandes
![Liste des Commandes](public/screenshots/screenshot1.png)

### Créer une Commande
![Créer une Commande](public/screenshots/screenshot2.png)

### Détails d'une Commande
![Détails d'une Commande](public/screenshots/screenshot3.png)

### Statistiques
![Statistiques](public/screenshots/screenshot4.png)

### Le profile d'utilisateur
![Ajouter des Produits](public/screenshots/screenshot5.png)

---

## 🚀 Fonctionnalités

- ✅ Authentification (inscription / connexion) via Laravel Breeze
- ✅ Gestion des **commandes** (CRUD complet)
- ✅ Gestion des **clients** et **produits** via Eloquent
- ✅ Affichage en liste avec **pagination (10 par page)**
- ✅ Ajout de produits à une commande existante
- ✅ **Validation** des formulaires
- ✅ **Relations Eloquent** entre les tables
- ✅ **Statistiques** : Nb commandes par client, chiffre d'affaires par produit
- ✅ **Événements Laravel** : Historique des modifications de statut

---

## 🗃️ Structure de la base de données

| Table                 | Description                              |
|-----------------------|------------------------------------------|
| `users`               | Comptes utilisateurs (authentification)  |
| `clients`             | Informations des clients                 |
| `produits`            | Catalogue produits (nom, prix, stock)    |
| `commandes`           | En-tête de commande (client, date, statut)|
| `details_commandes`   | Lignes de commande (produit, qté, prix)  |

---

## ⚙️ Installation

### Pré-requis
- PHP >= 8.2
- Composer
- MySQL (XAMPP)
- Node.js & NPM

### Étapes

```bash
# 1. Cloner ou naviguer dans le dossier du projet
cd "c:\xampp\htdocs\Controle 4\gestion-commandes"

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances frontend
npm install

# 4. Copier le fichier d'environnement
cp .env.example .env

# 5. Générer la clé d'application
php artisan key:generate

# 6. Configurer la base de données dans .env
# Modifier les valeurs suivantes :
# DB_DATABASE=gestion_commandes
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Créer la base de données MySQL
# Ouvrez phpMyAdmin et créez une base de données nommée : gestion_commandes

# 8. Lancer les migrations et peupler la base
php artisan migrate:fresh --seed

# 9. Démarrer le serveur de développement
php artisan serve

# 10. Dans un autre terminal, compiler les assets
npm run dev
```

---

## 🔑 Compte par défaut (Seeder)

| Champ     | Valeur               |
|-----------|----------------------|
| Email     | admin@example.com    |
| Mot de passe | password          |

---

## 🌐 URLs importantes

| URL                              | Description                  |
|----------------------------------|------------------------------|
| `http://127.0.0.1:8000`          | Page d'accueil               |
| `http://127.0.0.1:8000/login`    | Connexion                    |
| `http://127.0.0.1:8000/commandes`| Liste des commandes          |
| `http://127.0.0.1:8000/statistics`| Statistiques                |

---

## 📁 Structure du projet

```
app/
├── Events/
│   └── CommandeStatusChanged.php   # Événement de changement de statut
├── Http/Controllers/
│   ├── CommandeController.php      # CRUD Commandes
│   └── StatisticController.php     # Statistiques
├── Listeners/
│   └── LogCommandeHistory.php      # Listener : log des modifications
└── Models/
    ├── Client.php
    ├── Commande.php
    └── Produit.php

database/
├── migrations/
│   ├── create_clients_table.php
│   ├── create_produits_table.php
│   ├── create_commandes_table.php
│   └── create_details_commandes_table.php
└── seeders/
    └── DatabaseSeeder.php

resources/views/
├── commandes/
│   ├── index.blade.php             # Liste paginée
│   ├── create.blade.php            # Formulaire création
│   ├── edit.blade.php              # Formulaire modification
│   ├── show.blade.php              # Détails + produits
│   └── add_products.blade.php      # Ajout produits à une commande
└── statistics/
    └── index.blade.php             # Tableau de bord statistiques
```

---

## 🛠️ Technologies utilisées

- **Laravel 12** — Framework PHP
- **Laravel Breeze** — Authentification
- **Eloquent ORM** — Relations entre modèles
- **Tailwind CSS** — Mise en page et style
- **MySQL** — Base de données
- **Vite** — Build des assets frontend
