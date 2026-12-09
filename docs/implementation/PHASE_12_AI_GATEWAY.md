# Phase 12 — Communication interservices Laravel/FastAPI

## Réalisé

- `FastApiGateway` via Laravel HTTP Client, token technique, timeout de connexion/réponse, correlation ID et validation stricte du JSON.
- Aucun retry automatique pour éviter les messages conversationnels dupliqués.
- `ToolRegistryService` avec les outils autorisés et limites déclarées ; exécution actuellement activée uniquement pour la conversion monétaire et le comptage de réservations.
- Endpoints internes exacts `GET /internal/v1/tools` et `POST /internal/v1/tools/{tool}/execute`.
- Middleware bearer technique et contexte HMAC signé.
- Documentation du contrat et de l'architecture.

## Vérification

Pint réussi ; 53 tests réussis, 164 assertions. Les tests utilisent `Http::fake` et ne valident pas une communication réseau réelle. FastAPI n'a pas été développé ni intégré.

Les migrations et données métier n'ont pas été modifiées.
