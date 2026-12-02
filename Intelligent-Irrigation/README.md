# Day3 — Authentification
**Implémenté** : Laravel Sanctum (jetons personnels Bearer, expiration 7 jours), `AuthController` (register, login, me, logout), Form Requests de validation, refus des comptes désactivés, limitation 10 tentatives/min, réponses 401 JSON ; données restreintes au propriétaire (scopes `appartenantA` + policies) ; front : `AuthContext`, stockage du jeton, intercepteurs Axios (jeton, 401 → déconnexion), `ProtectedRoute`/`GuestRoute`, pages Connexion et Inscription (photo de verger), menu utilisateur avec déconnexion.
**BD** : table `personal_access_tokens`. **API** : `POST /api/auth/register|login|logout`, `GET /api/auth/me` ; routes métier protégées par `auth:sanctum`.
**Comptes** : `agriculteur@irrigation.test` / `password`.
**Limites** : pas encore de création/modification de données. **Tests** : 13 tests OK.
