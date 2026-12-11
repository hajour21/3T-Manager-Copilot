# Architecture IA

Le traitement réel suit ce pipeline :

```mermaid
flowchart TD
 Q[Question utilisateur] --> S[Sanitisation PII]
 S --> D{Fallback déterministe ?}
 D -- oui --> I[Intention + filtres]
 D -- non --> L[Ollama / intent prompt]
 L --> I
 I --> V[Validation paramètres]
 V --> T[Laravel Tool Registry]
 T --> SQL[Services métier + PostgreSQL]
 SQL --> R[Résultats structurés]
 R --> G[Réponse déterministe / response prompt]
 G --> C[Contrôle et trace]
```

Le registre de prompts contient sept modules : `system_prompt`, `intent_prompt`, `clarification_prompt`, `tool_calling_prompt`, `response_prompt`, `visualization_prompt`, `context_prompt`. Les outils sont sélectionnés soit par le fallback déterministe, soit par un appel structuré au provider Ollama ; leurs arguments sont filtrés par allow-list.

Le fichier `app/services.py` expose le catalogue FastAPI ; `ToolRegistryService.php` exécute réellement les opérations Laravel. Cette duplication est un point de cohérence à surveiller.
