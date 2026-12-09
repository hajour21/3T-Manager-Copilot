# Observabilité et robustesse

## Erreurs

Les exceptions métier utilisent des codes stables, des messages français et un statut HTTP explicite. Les états `no_data`, `clarification_required`, `not_configured` et `degraded` sont des états applicatifs normaux, non des succès artificiels.

Les réponses API incluent le `request_id`. Les détails techniques et les traces ne sont pas exposés en production ; les erreurs contrôlées restent limitées aux détails de validation autorisés.

## Logs

Le middleware `RequestLogging` écrit une entrée structurée avec request ID, endpoint, méthode, statut, durée et type d'erreur. Il ne journalise pas le corps des requêtes, les mots de passe, les tokens, les chaînes de connexion ou les conversations complètes. Les métriques LLM ne sont pas inventées ; elles seront ajoutées uniquement lorsque le fournisseur retournera réellement les tokens et la latence.

## Health checks

- `/api/v1/health` : état de l'application Laravel.
- `/api/v1/health/database` : vérification réelle de la base métier.
- `/api/v1/health/dependencies` : base technique, base métier, IA et Power BI avec `healthy`, `unavailable`, `degraded` ou `not_configured`.

Un service IA configuré n'est pas annoncé `healthy` sans vérification réelle. Power BI non configuré reste `not_configured`.

## Limites

Les payloads API sont limités à 1 MiB par défaut. Le chat est limité à 20 requêtes par minute par utilisateur/IP et les endpoints interservices à 60 par minute et IP. Les limites sont configurables par environnement.
