# Étude fonctionnelle reconstruite

3T Manager Copilot est une interface conversationnelle de pilotage commercial touristique. Un utilisateur authentifié pose une question en langage naturel ; l'application sélectionne une capacité métier, interroge les données PostgreSQL en lecture seule et restitue un texte, un tableau et, lorsque le contrat le permet, un graphique.

## Périmètre réellement couvert

- authentification et profil ;
- création, consultation, renommage et suppression de conversations ;
- questions sur réservations, produits, chiffre d'affaires, marge, annulations, fournisseurs, hôtels, agences, clients, destinations, prix et devises ;
- clarification et refus contrôlé des questions ambiguës ou hors périmètre ;
- visualisation automatique et trace d'exécution ;
- état de santé des dépendances ;
- administration des utilisateurs pour le rôle ADMIN ;
- intégration Power BI déclarée mais optionnelle.

## Hors périmètre constaté

Les écritures métier SQL, l'exposition de noms de clients, la suppression de réservations par langage naturel, la garantie d'une réponse à toute question arbitraire et la disponibilité production ne sont pas garanties par le code audité.
