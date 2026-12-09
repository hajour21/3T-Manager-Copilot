# Phase 08 — Couche analytique PostgreSQL et Power BI

## Réalisé

- Préparation de `database/analytics_views.sql` avec schéma `analytics` et vues analytiques.
- Préparation de `database/powerbi_roles.sql` avec permissions read-only.
- Ajout de `PowerBIService`, qui retourne `not_configured` sans inventer d'accès.
- Documentation du modèle, des connexions et de la correspondance des métriques.

## Limites vérifiées

Les scripts DDL n'ont pas été appliqués à PostgreSQL et n'ont donc pas été déclarés fonctionnels. La connexion métier n'était pas disponible pour vérifier les cardinalités, l'absence de duplication, les droits effectifs ou les plans `EXPLAIN`. Aucun rapport Power BI n'a été créé.

La destination est volontairement `NULL` dans les vues, car aucune colonne destination n'a été vérifiée dans les six tables disponibles. La colonne `etoiles` suit le nom attendu documenté ; elle devra être ajustée avant application si l'inspection PostgreSQL confirme un nom différent.
