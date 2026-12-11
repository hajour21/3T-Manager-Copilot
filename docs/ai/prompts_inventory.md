# Inventaire des prompts

| Prompt | Fichier | Responsabilité |
|---|---|---|
| system_prompt | `ai-service/app/prompts/system_prompt.py` | rôle, périmètre et règles générales |
| intent_prompt | `intent_prompt.py` | intention et paramètres |
| clarification_prompt | `clarification_prompt.py` | demande de précision |
| tool_calling_prompt | `tool_calling_prompt.py` | sélection/appel structuré d'outils |
| response_prompt | `response_prompt.py` | restitution commerciale |
| visualization_prompt | `visualization_prompt.py` | sélection de restitution graphique |
| context_prompt | `context_prompt.py` | contexte conversationnel |

Le registre `prompt_registry.py` extrait les métadonnées et expose l'état de configuration. Les prompts ne sont pas modifiés par cette documentation.
