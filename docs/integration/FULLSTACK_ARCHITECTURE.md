# Architecture full stack réelle

React/TypeScript/Vite communique uniquement avec Laravel par Axios et cookies Sanctum. Laravel centralise l’authentification, les conversations, les calculs et l’accès PostgreSQL. La connexion `business` est dédiée aux six tables métier en lecture seule ; la connexion `application` contient les tables techniques.

FastAPI, Groq et Ollama ne sont pas intégrés dans cette phase. Power BI reste externe et son état est retourné par Laravel.

Flux : `React → Laravel API v1 → services/repositories → PostgreSQL`.
