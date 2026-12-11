# Choix technologiques reconstruits

| Technologie | Rôle | Avantage | Limite observée |
|---|---|---|---|
| React/Vite | UI interactive | composant et feedback rapide | dépendance au bundle et cache navigateur |
| Laravel | API et métier | auth, validation, services et Eloquent | API synchrone, orchestration distribuée |
| FastAPI/Pydantic | microservice IA | contrats explicites et faible overhead | catalogue d'outils à maintenir |
| PostgreSQL | données | contraintes, agrégations, lecture seule | dépendance au schéma importé |
| Ollama/Qwen3:4b | LLM local | confidentialité et coût d'API réduit | qualité/latence dépendantes de la machine |
| Docker Compose | reproductibilité locale | démarrage cohérent et health checks | pas une stratégie HA production |

La préférence locale est cohérente avec l'exigence de ne pas envoyer les données métier à une API externe. Ce bénéfice n'est pas une preuve d'absence de fuite : les logs, prompts et configuration doivent encore être contrôlés.
