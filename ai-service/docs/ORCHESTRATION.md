# Orchestration opérationnelle

Le service FastAPI suit désormais le flux suivant :

1. La requête interne arrive avec un périmètre calculé par Laravel.
2. Ollama analyse la question avec le Prompt Intent et retourne un JSON.
3. FastAPI refuse les demandes hors périmètre, interdites ou ambiguës.
4. L'outil autorisé est sélectionné à partir d'une liste blanche.
5. FastAPI appelle uniquement l'API interne Laravel avec le périmètre signé par HMAC.
6. Laravel exécute les services déterministes et retourne les données réellement calculées.
7. Le Prompt Response produit la restitution textuelle à partir des résultats reçus.

FastAPI n'accède jamais directement à PostgreSQL et ne calcule pas les indicateurs métier.

## Séquence

```text
Laravel -> FastAPI : question + scope autorisé
FastAPI -> Ollama : Tool Calling / intention
Ollama --> FastAPI : outil + arguments structurés
FastAPI -> Laravel : exécution interne signée
Laravel -> PostgreSQL : lecture et calcul déterministes
Laravel --> FastAPI : résultat métier + métadonnées
FastAPI -> Ollama : restitution des résultats validés
Ollama --> FastAPI : réponse textuelle
FastAPI --> Laravel : réponse, trace et durée
```

États de trace utilisés : `received`, `context_resolved`, `intent_validated`,
`clarification_required`, `tools_planned`, `tools_executed`,
`response_generated`, `response_validated`, `completed`, `unauthorized`,
`out_of_scope` et `failed`.

## Configuration locale

Dans `ai-service/.env` :

```env
LLM_PROVIDER=ollama
OLLAMA_MODEL=qwen3:4b
OLLAMA_BASE_URL=http://127.0.0.1:11434
LARAVEL_BASE_URL=http://127.0.0.1:8080
LARAVEL_INTERNAL_TOKEN=le-même-token-que-AI_SERVICE_TOKEN-dans-Laravel
```

Le backend Laravel doit être démarré et son `AI_SERVICE_URL` doit pointer vers FastAPI, par exemple `http://127.0.0.1:8100`.

## Limites actuelles

Les outils listés sont exposés par contrat. Les outils sans implémentation déterministe Laravel retournent une erreur contrôlée et ne produisent aucun résultat inventé. La communication réelle nécessite que Laravel, FastAPI, Ollama et la base soient démarrés simultanément.
