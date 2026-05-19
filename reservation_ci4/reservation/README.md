# Salle de Sport & Bien-être — Système de Réservation

Projet CodeIgniter 4 + SQLite — Architecture MVC simple pour débutants.

## Prérequis

- PHP 8.1+
- Composer
- Extension PHP : `pdo_sqlite`, `sqlite3`

## Installation

### 1. Créer le projet CodeIgniter 4

```bash
composer create-project codeigniter4/appstarter reservation
cd reservation
```

### 2. Copier les fichiers du projet

Remplacez / copiez les fichiers suivants dans votre projet :

```
app/
├── Config/
│   ├── App.php
│   ├── Database.php
│   ├── Filters.php
│   └── Routes.php
├── Controllers/
│   ├── AdminController.php
│   ├── AuthController.php
│   └── ClientController.php
├── Database/
│   ├── Migrations/
│   │   ├── 2024-01-01-000001_CreateUsersTable.php
│   │   ├── 2024-01-01-000002_CreateRessourcesTable.php
│   │   ├── 2024-01-01-000003_CreateCreneauxTable.php
│   │   └── 2024-01-01-000004_CreateReservationsTable.php
│   └── Seeds/
│       └── MainSeeder.php
├── Filters/
│   └── AuthFilter.php
├── Models/
│   ├── CreneauModel.php
│   ├── ReservationModel.php
│   ├── RessourceModel.php
│   └── UserModel.php
└── Views/
    ├── admin/
    │   ├── clients.php
    │   ├── creneau_form.php
    │   ├── creneaux.php
    │   ├── dashboard.php
    │   ├── reservations.php
    │   ├── ressource_form.php
    │   └── ressources.php
    ├── auth/
    │   ├── login.php
    │   └── register.php
    ├── client/
    │   ├── creneaux.php
    │   ├── mes_reservations.php
    │   └── profil.php
    └── layout/
        ├── footer.php
        └── header.php
```

### 3. Créer la base de données et les données de test

```bash
php spark migrate
php spark db:seed MainSeeder
```

### 4. Lancer le serveur

```bash
php spark serve
```

Ouvrir : http://localhost:8080

---

## Comptes de test

| Rôle          | Email               | Mot de passe |
|---------------|---------------------|--------------|
| Administrateur| admin@sport.com     | admin123     |
| Client        | jean@sport.com      | client123    |

---

## Structure MVC

```
Models/     → Accès base de données (une classe par table)
Views/      → Affichage HTML (layout/ + auth/ + client/ + admin/)
Controllers/ → Logique métier (AuthController, ClientController, AdminController)
Filters/    → Protection des routes (AuthFilter vérifie la session)
```

## Parcours client

1. S'inscrire → `/register`
2. Se connecter → `/login`
3. Voir les créneaux disponibles → `/client/creneaux`
4. Réserver un créneau → `/client/reserver/{id}`
5. Voir ses réservations → `/client/mes-reservations`
6. Annuler une réservation en attente
7. Modifier son profil → `/client/profil`

## Parcours admin

1. Se connecter avec le compte admin
2. Tableau de bord → `/admin/dashboard`
3. Gérer les réservations (confirmer/refuser) → `/admin/reservations`
4. Gérer les créneaux → `/admin/creneaux`
5. Gérer les ressources (salles, terrains) → `/admin/ressources`
6. Voir la liste des clients → `/admin/clients`

---

## Base de données (SQLite)

Fichier : `writable/database.sqlite`

| Table         | Description                          |
|---------------|--------------------------------------|
| users         | Comptes (client et admin)            |
| ressources    | Salles, terrains, cours              |
| creneaux      | Créneaux horaires par ressource      |
| reservations  | Réservations liées à user + créneau  |

Statuts d'une réservation : `en_attente`, `confirmee`, `annulee`, `refusee`
