# Day1 — Initialisation du projet
**Objectifs** : poser le socle React + Laravel + MySQL.
**Implémenté** : projet Laravel 13 configuré pour MySQL (`.env.example`, CORS via `FRONTEND_URL`), route `GET /api/health` (état API + connexion BD), API uniquement (racine `/` = description JSON) ; application React 19 / Vite / Tailwind 4 / React Router 7 avec mise en page (barre latérale responsive, barre supérieure), tableau de bord affichant l'état de l'API, pages « en cours de développement », page 404, palette et typographie du projet.
**Fichiers clés** : `backend/app/Http/Controllers/Api/HealthController.php`, `backend/routes/api.php`, `frontend/src/layouts/AppLayout.jsx`, `frontend/src/components/layout/*`, `frontend/src/services/http.js`.
**Base de données** : tables Laravel par défaut (users, cache, jobs). **API** : `GET /api/health`.
**Limites** : aucun module métier, pas d'authentification.
**Lancer** : `cd backend && composer install && cp .env.example .env && php artisan key:generate && php artisan migrate && php artisan serve` puis `cd frontend && npm install && cp .env.example .env && npm run dev` (http://localhost:5173). PHP ≥ 8.4.1, MySQL 8, Node 22.
**Tests** : `php artisan test` (3 tests, exécutés avec succès).
