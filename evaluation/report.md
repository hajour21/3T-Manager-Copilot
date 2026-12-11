# Rapport de benchmark 3T Manager Copilot

## Méthodologie

50 questions ont été envoyées le 2026-12-11T12:30:30.568618+00:00 au microservice FastAPI réel, configuré avec Ollama et `qwen3:4b`. Aucun mock n'a été utilisé. Le benchmark direct couvre l'orchestration IA, les appels Laravel métier et PostgreSQL. Le parcours authentifié complet est couvert séparément par `scripts/e2e_smoke.py`.

## Résultats principaux

| Métrique | Résultat |
|---|---:|
| Overall accuracy (statut) | 46/50 = 92.00% |
| Numerical accuracy | Non mesurée : contrat de résultat champ par champ absent |
| Parameter accuracy | 40/50 = 80.00% |
| Clarification accuracy | 5/5 = 100.00% |
| Refusal accuracy | 3/3 = 100.00% |
| Strict error rate | 6/50 = 12.00% |
| Latence moyenne | 5425.19 ms |
| Latence médiane | 132.33 ms |
| Latence P95 | 60147.22 ms |
| Latence min / max | 6.68 / 73040.09 ms |

Tool calling accuracy et tokens : **Non mesurés** (contrat ground truth / compteurs absents).

## Analyse

- Les écarts de statut sont Q002, Q024, Q016 et Q043.
- Q016 et Q043 correspondent à une indisponibilité du service Laravel signalée par FastAPI, pas à un résultat métier accepté.
- Q041 et Q049 contiennent un marqueur de raisonnement interne dans la réponse utilisateur ; ce défaut est compté par un contrôle heuristique et doit être corrigé côté prompt/validation de sortie.
- La latence maximale est élevée et doit être reliée aux appels lents et/ou au cold start Ollama ; aucune latence ne doit être présentée comme garantie de production.

## Limites

Le script de benchmark existant appelle directement `/internal/v1/chat` et ne persiste pas une conversation frontend pour chaque question. L'authentification, CSRF, la conversation et le chemin frontend sont validés par le smoke test E2E. Les questions de suivi nécessitent donc une campagne conversationnelle dédiée pour une mesure complète.

## Recommandations

1. Ajouter un contrat de sortie structuré par outil et une comparaison champ par champ.
2. Ajouter un test de non-régression pour empêcher toute fuite de raisonnement interne.
3. Stabiliser/rejouer Q016 et Q043 après diagnostic de la disponibilité Laravel.
4. Ajouter un benchmark conversationnel avec conservation du contexte.
5. Installer les dépendances de test dans des images CI dédiées afin d'exécuter pytest et PHPUnit.
