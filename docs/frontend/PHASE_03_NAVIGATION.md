# Frontend Phase 03 — Layout et navigation

## Réalisé

- `AppLayout`, `Sidebar`, `Header`, `Breadcrumbs`, `PageContainer` et `MobileNavigation`.
- Sidebar réduisible sur desktop et tiroir mobile.
- Navigation avec `NavLink` et état actif.
- Déconnexion depuis la sidebar.
- Profil réel basé sur `/auth/me`.
- Page 404 dédiée.
- Routes `/assistant` et `/assistant/:conversationId` compatibles avec les routes conversationnelles existantes.
- Layout protégé par l’authentification Laravel.

## Navigation affichée

- Vue d’ensemble : disponible via `/dashboard`.
- Assistant IA : disponible via `/assistant`.
- Mon profil : disponible via `/profile`.
- Administration : visible uniquement pour un utilisateur `ADMIN`.

Les rubriques Réservations, Fournisseurs, Agences, Hôtels, Destinations, Finance, Power BI et Paramètres ne sont pas affichées comme fonctionnelles tant que leurs API et écrans validés ne sont pas disponibles.

## Vérifications

- TypeScript : réussi.
- Tests Vitest : 2 réussis.
- Build Vite : réussi.
- Backend non modifié.
