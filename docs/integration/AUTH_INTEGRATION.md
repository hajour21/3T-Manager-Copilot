# Intégration authentification

Sanctum utilise les sessions stateful, CSRF et cookies HttpOnly. React ne stocke aucun token dans `localStorage` et ne contacte jamais PostgreSQL ou FastAPI directement.

Les routes protégées utilisent `auth:sanctum` et `active`. Les routes d’administration utilisent en plus `role:ADMIN`. Le périmètre manager est calculé côté Laravel à partir de `users.agency_id` et, si nécessaire, de `user_agencies`.

La migration `users.agency_id` ne peut pas recevoir de FK PostgreSQL vers `business.agencies` car les deux connexions sont des bases distinctes ; Laravel vérifie l’agence par lecture métier.
