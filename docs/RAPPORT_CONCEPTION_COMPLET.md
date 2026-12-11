# 3T Manager Copilot — rapport de rétro-ingénierie complet

## 1. Synthèse

3T Manager Copilot est un prototype full-stack d'aide au pilotage touristique. Son architecture sépare l'interface React, l'API Laravel, le microservice FastAPI, Ollama et deux bases PostgreSQL. Le système est fonctionnel localement pour les scénarios vérifiés, avec une stratégie de calcul déterministe côté métier et une orchestration IA limitée par des contrats et des outils.

## 2. Périmètre et acteurs

Les acteurs réels sont l'utilisateur authentifié actif et le rôle `ADMIN`, identifié par l'enum et les middlewares Laravel. Les systèmes secondaires sont le navigateur, Ollama, PostgreSQL et Power BI optionnel. Voir `reverse-engineering/05_acteurs.md`.

## 3. Fonctionnalités

Les besoins BF-001 à BF-018 couvrent authentification, conversations, questions analytiques, filtres, finance, prix, devises, annulations, visualisations, clarification, refus contrôlé, administration et santé. Les exigences non fonctionnelles BNF-001 à BNF-011 distinguent les garanties de code des aspects non mesurés.

## 4. Architecture

Le navigateur appelle Laravel. Laravel contrôle l'identité, persiste les conversations et appelle FastAPI. FastAPI nettoie le texte, choisit une intention déterministe ou LLM, normalise l'appel et demande à Laravel d'exécuter un outil. Laravel lit PostgreSQL métier via un rôle read-only. Le LLM ne reçoit pas les calculs comme source de vérité.

## 5. Données

Le schéma métier possède six tables : `agencies`, `clients`, `fournisseurs`, `hotels`, `exchange_rates`, `bookings`, plus les vues analytics. La base active auditée contient 3 agences, 250 clients, 10 fournisseurs, 30 hôtels, 1000 réservations et 1095 taux. Le schéma contient FKs, checks et index. La base application porte users, conversations, messages et tables techniques Laravel.

## 6. IA et prompts

Sept prompts sont enregistrés dans `prompt_registry.py`. Le traitement combine règles déterministes, Ollama, Pydantic, allow-lists et outils Laravel. Le catalogue d'outils couvre les comptes, agrégations, finance, classements, clients, hôtels, destinations, prix, annulations, conversion et visualisation. Le détail est dans `ai/`.

## 7. Sécurité

La base métier est read-only, les requêtes sont paramétrées, les arguments sont filtrés, les opérations SQL sont refusées, l'accès API est protégé par Sanctum et les endpoints internes par token. La protection PII est présente mais doit être considérée comme une défense en profondeur, pas comme une garantie absolue.

## 8. API et déploiement

Les routes réelles sont cataloguées dans `api/api_laravel.md` et `api/api_fastapi.md`. Compose déploie cinq services principaux et permet un profil Ollama. Le tutoriel d'installation est dans `deployment/installation.md`.

## 9. Tests et évaluation

Le dépôt contient des tests unitaires/feature Python et Laravel, un jeu de 50 questions, ground truth, script d'évaluation et smoke test. L'E2E vérifié couvre auth, CSRF, santé, conversations, Dubai, Azur Palace, tous les hôtels, destinations et transferts. Les métriques du benchmark complet 50 questions ne sont pas inventées : elles sont non mesurées tant qu'une exécution de benchmark n'est pas publiée.

## 10. Limites et industrialisation

Les principales limites sont la couverture du fallback, la dépendance aux ressources Ollama, la duplication des catalogues d'outils, le volume de démonstration, l'absence de SLA/HA et la couverture partielle des métriques. La roadmap recommande d'abord le benchmark, la centralisation des contrats, l'observabilité et la sécurité des secrets, avant le multi-tenant et la mise en production.

## 11. Traçabilité finale

| Élément | Valeur auditée |
|---|---:|
| Tables métier | 6 |
| Vues analytics | 2 |
| Outils Laravel déclarés | 24 environ, selon le registre actuel |
| Prompts enregistrés | 7 |
| Questions d'évaluation | 50 |
| Smoke scenarios vérifiés | auth, Dubai, prix hôtel, prix global hôtels, destinations, transferts |
| Acteurs humains identifiés | 2 catégories |
| Métriques benchmark 50 cas | Non mesurées dans ce rapport |

## 12. Conclusion

Le projet fournit une base défendable de prototype IA local, calculant les indicateurs par code et PostgreSQL. Il ne faut pas le présenter comme une plateforme de production multi-tenant ou comme un agent capable de répondre à toute formulation sans clarification. Les documents associés indiquent explicitement les preuves, les limites et les propositions futures.
