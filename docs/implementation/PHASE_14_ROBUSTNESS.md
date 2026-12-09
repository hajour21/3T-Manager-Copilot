# Phase 14 — Robustesse et observabilité

## Réalisé

- Exceptions métier avec codes et statuts stables.
- Rendu JSON global avec request ID sans stack trace dans les réponses.
- Logs HTTP structurés sans secrets ni corps de conversation.
- Health checks de l'application et des dépendances.
- Limite de payload configurable.
- Rate limiting chat et interservices.

## Vérification

Pint réussi ; les tests couvrent les codes d'exception, les états externes non configurés et le rejet des payloads trop volumineux. Les métriques de tokens LLM ne sont pas exposées car aucun fournisseur n'est encore opérationnel.
