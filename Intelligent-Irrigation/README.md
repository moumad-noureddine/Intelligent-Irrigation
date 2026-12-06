# Day7 — Application finale
**Implémenté en plus du Day6** : rapports (`rapports` + `parcelle_rapport`, export PDF via dompdf et CSV compatible Excel), journal d'activité (`journal_activites`, trait `Journalise`, connexions et échecs), administration (`role:administrateur` : gestion des comptes, consultation du journal), réinitialisation du mot de passe (lien vers la page React), navigation selon le rôle, pages Rapports, Utilisateurs, Journal, Mot de passe oublié.

## Lancer avec Docker (recommandé)
Prérequis : Docker Desktop (ou Docker Engine) avec Docker Compose v2, et une connexion Internet pour télécharger les images et dépendances au premier lancement. Exécuter les commandes depuis la racine du dépôt cloné :
```bash
cp .env.example .env
docker compose up --build
```
Le premier démarrage construit les images, démarre MySQL, applique les migrations et charge les données de démonstration si la base est vide. Attendre que les services soient prêts, puis ouvrir :

- Application : http://localhost:3000
- API : http://localhost:8000/api
- Santé de l'API : http://localhost:8000/api/health
- MySQL : `127.0.0.1:3307`

Comptes de démonstration : `agriculteur@irrigation.test` et `admin@irrigation.test`, mot de passe `password`.

Arrêter l'application avec `Ctrl+C`, ou dans un autre terminal avec `docker compose down`. Cette commande conserve les données MySQL. Pour la relancer après le premier build : `docker compose up`. Les journaux sont disponibles avec `docker compose logs -f backend` (le lien de réinitialisation de mot de passe y apparaît).

Les valeurs de `.env.example` sont destinées au développement et à la démonstration locale. Ne pas exposer cette configuration en production. `docker compose down -v` supprime aussi le volume MySQL et donc toutes les données.

## Lancer sans Docker
Prérequis : PHP ≥ 8.4.1 (extensions pdo_mysql, mbstring, xml, intl, zip, bcmath), Composer 2, MySQL 8, Node 22.
Créer la base de données `intelligent_irrigation` dans MySQL, puis ouvrir deux terminaux depuis la racine du dépôt.

Terminal 1 — API Laravel :
```bash
cd backend
composer install
cp .env.example .env   # ajuster DB_USERNAME / DB_PASSWORD si nécessaire
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Terminal 2 — interface React :
```bash
cd frontend
npm install
cp .env.example .env
npm run dev   # http://localhost:5173
```

Terminal 3 — tâches planifiées (simulation et moteur d'irrigation) :
```bash
cd backend
php artisan schedule:work
```
Comptes : `agriculteur@irrigation.test`, `admin@irrigation.test` (mot de passe `password`).

**Tests** : 47 tests / 246 assertions OK (SQLite et MySQL 8.4). `docker compose up` n'a pas pu être exécuté dans l'environnement de développement (pas de réseau pour les builds) : à vérifier sur votre poste.
