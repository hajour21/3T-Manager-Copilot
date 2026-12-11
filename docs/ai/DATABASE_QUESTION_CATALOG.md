# Catalogue des questions métier autorisées

Le catalogue est fondé sur l'inspection en lecture seule de PostgreSQL `3t_manager_copilot`.

## Tables métier

Les questions de l'assistant portent uniquement sur `agencies`, `clients`, `fournisseurs`, `hotels`, `exchange_rates` et `bookings`. Les tables Laravel (`users`, `conversations`, `messages`, sessions, cache, jobs, etc.) sont exclues du périmètre analytique.

## Familles prises en charge

- réservations par période, produit, statut, canal, agence, fournisseur, hôtel ou devise ;
- chiffre d'affaires, coût net, marge brute, taux de marge et taux de majoration ;
- comparaison de périodes, tendances mensuelles et évolution selon date de création ou date de service ;
- classements financiers des fournisseurs et comparaison des agences ;
- hôtels les plus réservés et destinations hôtelières (`hotels.ville`) ;
- clients agrégés par pays et type, sans exposition nominative ;
- annulations par canal ou fournisseur ;
- conversion EUR/USD/TND à une date précise avec les taux du même jour ;
- suivi conversationnel, clarifications et résolution des homonymes.

## Règle anti-hors-contexte

Une question métier liée à ce catalogue doit produire un résultat ou une clarification. Une demande de modification, de suppression, de SQL libre, d'accès aux comptes techniques ou de données absentes doit être refusée explicitement. L'assistant ne doit jamais inventer une colonne, un taux, une destination ou un résultat.

Les vols et transferts ne possèdent pas de destination structurée dans le schéma vérifié : aucune destination ne doit leur être attribuée artificiellement.
