# Phase 11 — Backend conversationnel et messagerie

## Réalisé

- Migrations techniques `conversations` et `messages` sur la connexion `application` uniquement.
- Modèles UUID `Conversation` et `Message`, relations et métadonnées JSONB.
- Services de conversations, messages, contexte, clarification et chat.
- Isolation par utilisateur authentifié ou session serveur ; aucune autorisation issue du navigateur.
- Endpoints conversationnels et validation `ChatRequest`.
- Interface `AiGatewayContract` et implémentation `UnavailableAiGateway`.

## État IA

Groq, Ollama et FastAPI ne sont pas intégrés. Le chat retourne `service_unavailable` explicitement et stocke le statut de la réponse sans inventer de résultat métier.

## Vérification

`vendor/bin/pint --test` et `php artisan test` ont été exécutés le 08/12/2026 : Pint réussi ; 47 tests réussis, 154 assertions.

Les tests unitaires couvrent la structure des clarifications, la validation d'entrée et l'indisponibilité IA. Les migrations n'ont pas été exécutées sur PostgreSQL métier. Les tests nécessitant les nouvelles tables techniques doivent être lancés après migration d'une base `application` isolée.
