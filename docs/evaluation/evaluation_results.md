# Évaluation et résultats réellement disponibles

Le jeu `evaluation/questions.json` contient 50 questions couvrant finance, comparaison, réservations, classements, annulations, clients, devises, sécurité et clarification. `ground_truth.json` et `ground_truth.sql` existent.

## Exécution vérifiée

Le smoke test `scripts/e2e_smoke.py` vérifie actuellement : santé des dépendances, CSRF, login, création de conversation, question Dubai, prix d'Azur Palace, prix de tous les hôtels, toutes les destinations et transferts. Résultat observé : `E2E OK`.

La base active contient 1000 bookings, dont 523 hôtels, 254 vols et 223 transferts. Azur Palace correspond à 38 bookings.

## Métriques non inventées

Le benchmark complet des 50 questions avec comparaison numérique n'est pas déclaré comme exécuté dans ce rapport. `evaluation/evaluate.py` calcule le statut et l'égalité des filtres lorsqu'un fichier de prédictions lui est fourni ; il marque l'exactitude numérique comme non implémentée sans schéma de résultat. Latence moyenne, exactitude globale, tokens et taux de réussite des 50 cas : **non mesurés ici**.
