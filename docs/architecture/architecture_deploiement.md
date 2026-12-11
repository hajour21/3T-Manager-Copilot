# Architecture de déploiement locale

`docker-compose.yml` définit `backend`, `frontend`, `application-db`, `business-db` et `ai-service`. `ollama` est disponible dans un profil Compose facultatif, tandis que la configuration courante pointe vers Ollama de l'hôte (`host.docker.internal`). Les ports par défaut sont 5173, 8080, 8100 et 11434.

Les bases utilisent des volumes nommés. Les services possèdent des health checks et `restart: unless-stopped`. Aucun serveur cloud, cluster ou environnement de production n'est déclaré dans le dépôt.
