# Contrat Laravel ↔ FastAPI

## Appel Laravel vers FastAPI

Laravel appelle `POST /internal/v1/chat` avec un bearer token technique, `X-Request-Id` et un payload limité : `request_id`, question, conversation, derniers messages, période, devise, préférence de visualisation, périmètre calculé côté Laravel et clarification éventuelle.

Les identifiants PostgreSQL, mots de passe, données d'authentification et données nominatives clients ne sont jamais transmis. Le contexte conversationnel est limité aux derniers messages configurés.

La passerelle utilise un timeout de connexion de 2 secondes et le timeout de réponse `AI_SERVICE_TIMEOUT`. Aucun retry automatique n'est fait pour les opérations conversationnelles afin d'éviter les doublons.

## Réponse attendue

```json
{
  "status": "success",
  "answer": "...",
  "data": {},
  "clarification": null,
  "warnings": [],
  "trace": []
}
```

Le statut doit appartenir à `success`, `clarification_required`, `no_data`, `out_of_scope`, `unauthorized`, `service_unavailable` ou `error`. Toute autre réponse est rejetée comme invalide.

## Outils internes

`GET /internal/v1/tools` expose uniquement les définitions de la liste blanche. `POST /internal/v1/tools/{tool}/execute` exige le bearer technique et un contexte signé par HMAC dans `X-3T-Scope` / `X-3T-Scope-Signature`. Le périmètre déclaré par le navigateur n'est jamais accepté.

Le registre refuse les outils inconnus, les paramètres manquants et les agences hors périmètre. Aucun outil SQL arbitraire ou outil d'écriture n'est exposé.
