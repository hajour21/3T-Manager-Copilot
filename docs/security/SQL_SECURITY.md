# Sécurité SQL et protection des données

## Mesures implémentées

- Les modèles métier utilisent la connexion `business` et refusent les opérations d'écriture au niveau applicatif.
- `BusinessReadOnlyTransaction` exécute les lectures dans une transaction PostgreSQL en lecture seule avec `statement_timeout` et `lock_timeout` locaux.
- `BusinessQueryLimits` limite les lignes, la taille des pages, les paramètres et les regroupements.
- `QueryAllowList` autorise uniquement des colonnes, regroupements, agrégations et directions de tri connus. Les entrées libres ne sont jamais utilisées comme identifiants SQL.
- Aucun endpoint Laravel n'accepte du SQL arbitraire. Le futur agent devra appeler des outils métier paramétrés.
- `database/roles.sql` prépare des rôles séparés sans mot de passe versionné.

## Application PostgreSQL

Le script de rôles n'a pas été exécuté. Son application doit être réalisée par un administrateur PostgreSQL, après revue des schémas et des vues analytiques réellement présentes. Le compte runtime ne doit pas être `postgres`.

Les tests de privilèges INSERT/UPDATE/DELETE/DROP, de schémas interdits et de timeout PostgreSQL nécessitent une base isolée et un rôle réellement provisionné. Ils ne sont donc pas déclarés comme validés dans cette phase.

## Données et IA

Les données nominatives clients ne doivent pas être envoyées aux fournisseurs LLM. Les réponses transmises à l'agent doivent être agrégées, limitées et validées par un service métier Laravel. Aucun secret ne doit être écrit dans les logs ou les réponses API.

## Résultat

Les contrôles applicatifs unitaires sont couverts. La protection effective des privilèges PostgreSQL reste à vérifier après disponibilité d'un compte de lecture seule et d'une base de test isolée.
