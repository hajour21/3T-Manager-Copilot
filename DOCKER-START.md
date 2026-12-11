# Démarrage Docker de 3T Manager Copilot

## Prérequis

- Docker Desktop démarré avec Docker Compose.
- Ollama installé sur Windows et lancé avec le modèle `qwen3:4b`.
- Les CSV validés dans `C:\Users\user\Desktop\3t\3T_Dataset`.

## Lancement en un clic

Double-cliquer sur `run-3t-docker.cmd`.

Le script crée une configuration locale `.env` si elle n'existe pas, construit les images et démarre :

- PostgreSQL applicatif et PostgreSQL métier isolés ;
- Laravel sur `http://localhost:8080` ;
- FastAPI sur `http://localhost:8101` ;
- frontend sur `http://localhost:5173`.

Ouvrir ensuite `http://localhost:5173`.

## Commandes utiles

```powershell
docker compose ps
docker compose logs -f backend ai-service frontend
docker compose down
```

Ne pas utiliser `docker compose down -v` : cette commande supprime les volumes PostgreSQL Docker.

Le mode Docker autonome utilise son propre volume `business_db_data`. Il ne modifie pas la base PostgreSQL Windows existante.

## Ollama

Le conteneur FastAPI contacte Ollama installé sur Windows via `host.docker.internal:11434`. Vérifier avant le démarrage :

```powershell
ollama list
ollama run qwen3:4b
```

Si Ollama n'est pas lancé, l'application et l'API démarrent, mais les demandes IA retournent un état de service indisponible.
