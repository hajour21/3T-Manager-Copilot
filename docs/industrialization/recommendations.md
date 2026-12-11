# Recommandations d'industrialisation

| Priorité | Recommandation | Impact | Pré-requis |
|---|---|---|---|
| P0 | Exécuter le benchmark 50 cas dans CI avec métriques numériques | confiance | schéma de prédiction complet |
| P0 | Centraliser le catalogue des outils et contrats | maintenabilité | versionnement API |
| P0 | Corriger encodage et ajouter lint/format CI | qualité | aucun changement fonctionnel |
| P1 | Ajouter observabilité structurée et métriques latence/Ollama | exploitation | stockage métriques |
| P1 | Renforcer gestion secrets et rotation tokens | sécurité | secret manager |
| P1 | Indexer et paginer les analyses volumineuses | performance | profilage SQL |
| P2 | Multi-tenant réel par agence | isolation | modèle d'autorisation validé |
| P2 | Déploiement GPU/LLM routage local | latence | capacité infra |
| P2 | Évaluation continue des prompts et modèles | qualité IA | dataset annoté |
