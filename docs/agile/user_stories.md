# User Stories reconstruites

Les stories ci-dessous sont une reconstruction à partir du comportement et du code.

## US-001 — Se connecter

En tant qu'utilisateur, je souhaite ouvrir une session afin d'accéder à mes conversations.

**Acceptation :** Given un compte actif, When `/auth/login` reçoit des identifiants valides, Then Sanctum crée une session ; des identifiants invalides sont rejetés.

## US-002 — Poser une question métier

En tant qu'utilisateur authentifié, je souhaite poser une question en français afin d'obtenir une analyse calculée sur PostgreSQL.

**Acceptation :** Given une conversation, When `/chat` reçoit une question valide, Then Laravel appelle le service IA, l'outil autorisé est exécuté et la réponse est persistée.

## US-003 — Comprendre une question filtrée

En tant que manager, je souhaite préciser ville, produit, période ou devise afin de limiter le résultat.

**Acceptation :** Given `hotel_city`, `produit` ou période, When l'outil est exécuté, Then les filtres sont transmis à la requête paramétrée.

## US-004 — Obtenir une analyse financière

En tant que manager, je souhaite consulter CA et marge afin de piloter l'activité.

**Acceptation :** Given une période et une devise valides, Then le service financier retourne un résultat décimal calculé.

## US-005 — Visualiser un résultat

En tant que manager, je souhaite voir un tableau ou graphique afin de comparer rapidement les résultats.

**Acceptation :** Given une réponse avec lignes structurées, Then le frontend affiche le tableau et tente une visualisation automatique adaptée.

## US-006 — Être protégé contre les demandes sensibles

En tant qu'organisation, je souhaite refuser SQL et données nominatives afin de réduire le risque d'exposition.

**Acceptation :** Given une instruction SQL ou une demande de noms clients, Then le système renvoie un refus contrôlé sans exécuter d'écriture.

## US-007 — Administrer les comptes

En tant qu'ADMIN, je souhaite lister et modifier les utilisateurs afin de gérer les accès.

**Acceptation :** Given le rôle ADMIN, Then les routes `/admin/users` sont accessibles ; sinon elles sont interdites.

## US-008 — Évaluer l'agent

En tant qu'ingénieur, je souhaite exécuter les questions de référence afin de mesurer l'agent.

**Acceptation :** Given un fichier de prédictions, Then `evaluation/evaluate.py` calcule les métriques effectivement disponibles et marque le reste non mesuré.
