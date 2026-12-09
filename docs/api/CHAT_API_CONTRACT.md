# Contrat conversationnel

## Endpoints

- `POST /api/v1/conversations`
- `GET /api/v1/conversations`
- `GET /api/v1/conversations/{id}`
- `PATCH /api/v1/conversations/{id}`
- `DELETE /api/v1/conversations/{id}`
- `GET /api/v1/conversations/{id}/messages`
- `POST /api/v1/chat`

Les conversations sont stockées sur la connexion `application`. Une conversation authentifiée est liée à `user_id`. En démonstration contrôlée, elle est liée à l'identifiant de session serveur ; aucun `user_id`, rôle ou périmètre fourni dans le JSON n'est utilisé pour autoriser l'accès.

## ChatRequest

```json
{
  "question": "Quel est le chiffre d'affaires confirmé ce mois-ci ?",
  "conversation_id": null,
  "preferred_currency": "TND",
  "visualization": "auto",
  "include_trace": true,
  "clarification_response": null
}
```

La question est limitée à 4000 caractères. Les valeurs de visualisation sont `auto`, `table`, `chart` et `none`. Le contexte d'autorisation n'est pas un champ accepté.

## ChatResponse

La réponse contient `conversation_id`, `message_id`, `status`, `answer`, `data`, `period`, `scope`, `currency`, `table`, `chart`, `clarification`, `trace`, `warnings` et `execution_time_ms`. Le statut actuel est `service_unavailable` tant qu'aucun microservice IA n'est configuré. Aucune réponse métier fictive n'est générée.

Les statuts prévus sont `success`, `clarification_required`, `no_data`, `out_of_scope`, `unauthorized`, `service_unavailable` et `error`.
