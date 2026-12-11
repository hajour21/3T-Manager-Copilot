# Architecture globale

```mermaid
flowchart LR
 B[Navigateur] --> F[React/Vite ou Nginx]
 F --> L[Laravel API :8080]
 L --> A[FastAPI IA :8100]
 A --> O[Ollama :11434]
 L --> DB[(PostgreSQL application)]
 L --> BDB[(PostgreSQL métier read-only)]
 L -. optionnel .-> P[Power BI]
```

Laravel est la frontière métier et de sécurité. FastAPI orchestre l'intention et les appels structurés. Ollama produit du langage, mais ne calcule pas les indicateurs. Les deux bases sont séparées dans Compose.

## Communications

- navigateur → Laravel : HTTP/JSON + cookies Sanctum ;
- Laravel → FastAPI : HTTP interne avec token de service ;
- FastAPI → Laravel : endpoints internes d'outils avec token ;
- Laravel → PostgreSQL : PDO/Eloquent, requêtes paramétrées ;
- FastAPI → Ollama : HTTP `/api/chat` ou provider Ollama.
