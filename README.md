# Gestion commerciale — React + Laravel API

TPs du module **Framework Programmation Web**.

Application de gestion commerciale composée de deux projets :

| Dossier | Rôle | Technologies | Port |
|---|---|---|---|
| [`backend/`](backend) | API REST | Laravel 13, MySQL, Eloquent | 8000 |
| [`frontend/`](frontend) | Interface | React 19, Vite | 5173 |

```
React (Vite :5173) → fetch('/api/...') → proxy Vite → Laravel (:8000) → Eloquent → MySQL
```

## Fonctionnalités

CRUD complet (lister, ajouter, modifier, supprimer) pour quatre rubriques :

- **Fournisseurs** : nom, ville
- **Articles** : désignation, prix, stock
- **Clients** : nom, ville, email
- **Commandes** : numéro, client_id, date, total

La validation est faite côté Laravel (erreurs 422). Les clés étrangères empêchent de supprimer un fournisseur qui a des articles, ou un client qui a des commandes.

## Routes de l'API

| Méthode | URL | Action |
|---|---|---|
| GET | `/api/{ressource}` | Lister |
| POST | `/api/{ressource}` | Ajouter |
| PUT | `/api/{ressource}/{id}` | Modifier |
| DELETE | `/api/{ressource}/{id}` | Supprimer |

`{ressource}` = `fournisseurs`, `articles`, `clients` ou `commandes`.

## Installation

Prérequis : PHP 8.3+, Composer, MySQL, Node.js 20.19+ ou 22.12+.

### 1. Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Créer la base `gestion_commerciale` dans MySQL, vérifier `DB_USERNAME` / `DB_PASSWORD` dans `.env`, puis :

```bash
php artisan migrate
php artisan serve
```

### 2. Frontend (React)

Dans un second terminal :

```bash
cd frontend
npm install
npm run dev
```

Ouvrir http://localhost:5173

### 3. Partage sur le réseau local (TP13)

```bash
php artisan serve --host=127.0.0.1 --port=8000
npm run dev -- --host 0.0.0.0
```

Puis ouvrir `http://<adresse IPv4 du PC>:5173` depuis un autre appareil du même réseau.

> L'API n'a pas d'authentification : à utiliser uniquement en local, avec des données de test.

## Organisation par TP

| TP | Contenu | Fichiers principaux |
|---|---|---|
| TP06 | Installation React + Vite, première page | `frontend/src/App.jsx`, `App.css` |
| TP07 | Composants, `DataTable`, navigation | `frontend/src/components/DataTable.jsx`, `data.js` |
| TP08 | API REST Laravel (GET) | `backend/routes/api.php`, `Api/FournisseurController.php` |
| TP09 | Proxy Vite, `fetch`, `useEffect` | `frontend/vite.config.js`, `FournisseursApi.jsx` |
| TP10 | Ajout (POST) avec validation | `FournisseurController@store`, `FournisseursCrud.jsx` |
| TP11 | Modification (PUT) et suppression (DELETE) | `FournisseurController@update/destroy` |
| TP12 | Quatre modules CRUD, composant générique | `Api/*Controller.php`, `CrudResource.jsx` |
| TP13 | Hébergement local et partage réseau | voir ci-dessus |
