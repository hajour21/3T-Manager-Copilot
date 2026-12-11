# Orchestration

1. FastAPI reçoit `/internal/v1/chat` avec token.
2. La requête et le contexte sont nettoyés ; le contexte est limité aux derniers messages.
3. Le fallback reconnaît les formulations déterministes connues.
4. Sinon Ollama est interrogé pour l'intention ou l'appel d'outil structuré.
5. Les arguments sont normalisés par allow-list.
6. Laravel exécute un outil métier avec le scope utilisateur.
7. Le résultat structuré est validé puis transformé en réponse.
8. Laravel persiste message, statut, métadonnées et trace.

Les erreurs sont traduites en clarification, refus hors périmètre, erreur métier ou indisponibilité. Le LLM n'est pas autorisé à fournir directement un chiffre financier non calculé.
