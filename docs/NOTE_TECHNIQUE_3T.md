# Note technique — 3T Manager Copilot

## Objet

Cette note présente l'implémentation auditée d'un copilote local pour managers d'agences de voyages. Elle est une synthèse de rétro-ingénierie et non un historique de conception.

## Architecture

React/Vite fournit l'interface. Laravel expose l'API, protège les routes avec Sanctum, persiste les conversations et exécute les calculs métier. FastAPI orchestre l'intention, les prompts et les appels d'outils. Ollama héberge localement Qwen3:4b par défaut. PostgreSQL application et métier sont séparés. Docker Compose fournit la reproductibilité locale.

## Données

Le schéma métier est relationnel : agences, clients, fournisseurs, hôtels, taux de change et réservations. La base observée contient 1000 réservations, 30 hôtels, 10 fournisseurs, 3 agences et 250 clients. Les contraintes SQL contrôlent produits, devises, canaux, dates et prix. Les calculs sont faits par Laravel et SQL ; le LLM ne produit pas les chiffres de référence.

## IA et choix local

Le local Ollama réduit l'envoi de données à un fournisseur externe et permet un coût d'inférence maîtrisé. En contrepartie, la qualité, la latence et le débit dépendent de la machine. Le système combine fallback déterministe et modèle local. Les arguments sont validés avant exécution et les réponses sont fondées sur le résultat outil.

## Frameworks

React facilite l'interface interactive ; Laravel apporte middleware, validation, sessions et services métier ; FastAPI/Pydantic formalise le contrat du microservice ; PostgreSQL garantit contraintes et agrégations ; Docker Compose simplifie l'installation locale. Une implémentation Python directe aurait moins de dépendances mais perdrait une partie de la structuration des contrats et de la séparation présente.

## Installation

```powershell
ollama pull qwen3:4b
docker compose up -d --build
python scripts/e2e_smoke.py
```

Frontend : `http://127.0.0.1:5173`. Les logs se consultent par `docker compose logs --tail=100 backend ai-service`.

## Validation

Le smoke test E2E vérifie auth, CSRF, bases, FastAPI, une question de réservations, les prix d'Azur Palace, les prix de tous les hôtels, toutes les destinations et les transferts. Le dépôt possède 50 questions de benchmark et ground truth. Les scores complets, la latence moyenne et l'exactitude numérique restent non mesurés tant que le benchmark n'est pas exécuté avec un fichier de prédictions conforme.

## Limites et industrialisation

Le prototype ne fournit pas de SLA, haute disponibilité, multi-tenant complet ni garantie de compréhension universelle. Les priorités sont : benchmark CI, catalogue d'outils unique, logs structurés, gestion des secrets, durcissement RBAC, optimisation SQL, puis intégration progressive aux systèmes réels de 3T.
