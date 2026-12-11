# Catalogue complet des questions métier

## Périmètre réellement disponible

L'assistant interroge uniquement les six tables métier en lecture seule : `agencies` (nom, segment, ville), `clients` (type, pays), `fournisseurs` (nom, type, pays), `hotels` (nom, ville, étoiles, fournisseur), `exchange_rates` (date, devise, taux TND) et `bookings` (dates, produit, statut, canal, relations, prix, devise).

Les tables Laravel (`users`, `conversations`, `messages`, sessions, etc.) ne sont jamais une source d'analyse métier.

Les questions possibles sont une combinaison de quatre éléments : indicateur, période, filtres et dimension. Il est donc impossible d'énumérer chaque phrase française, mais les familles ci-dessous couvrent les combinaisons autorisées.

## Filtres transversaux

Une question peut combiner :

- date de création ou date de service ;
- date de début et date de fin ;
- produit : hôtel, transfert, vol ;
- statut : confirmée, annulée ;
- canal : B2B, B2C ;
- agence, fournisseur ou hôtel ;
- ville hôtelière via `hotels.ville` ;
- devise originale : EUR, USD, TND ;
- devise de restitution : TND, EUR ou USD pour les indicateurs financiers.

Exemples : « à Hammamet », « pour Dubai », « dans les hôtels de Marrakech », « créées en juin 2026 », « uniquement les réservations B2B confirmées ».

## Réservations

- Combien de réservations avons-nous ?
- Combien de réservations confirmées ou annulées ?
- Combien de réservations par produit, agence, fournisseur, canal ou statut ?
- Combien de réservations d'hôtel sont associées à Hammamet ?
- Combien de réservations de Dubai ont été créées en juin 2026 ?
- Donne-moi les réservations d'une période donnée.
- Analyse les réservations selon la date de service.
- Compare les réservations B2B et B2C.
- Quelle est la répartition hôtel, vol et transfert ?

Regroupements temporels autorisés : jour, semaine, mois, trimestre et année.

## Chiffre d'affaires et finances

- Quel est le chiffre d'affaires sur une période ?
- Quel est le chiffre d'affaires des hôtels, vols ou transferts ?
- Quel fournisseur, hôtel ou agence génère le plus de chiffre d'affaires ?
- Quel est le chiffre d'affaires par mois ?
- Quel est le coût net total ?
- Quelle est la marge brute ?
- Quel est le taux de marge sur chiffre d'affaires ?
- Quel est le taux de majoration sur coût net ?
- Quelle agence ou quel fournisseur est le plus rentable ?
- Compare le chiffre d'affaires ou la marge de deux périodes.
- Restitue le résultat en TND, EUR ou USD.

Convention : les analyses financières utilisent les réservations confirmées par défaut, convertissent avec le taux de la date de création et ne remplacent jamais un taux manquant par une estimation.

## Fournisseurs

- Quels sont les fournisseurs ?
- Quels fournisseurs ont le plus de réservations ?
- Classe les fournisseurs par chiffre d'affaires ou par marge.
- Quel fournisseur a le plus d'annulations ?
- Compare les fournisseurs sur une période.
- Quels fournisseurs sont associés aux hôtels de Dubai, Hammamet ou Marrakech ?
- Quels fournisseurs interviennent dans une ville donnée ?
- Analyse un fournisseur par pays ou type.
- Quels sont les fournisseurs homonymes ?

Un homonyme n'est jamais fusionné automatiquement : l'assistant doit demander le pays ou l'identifiant lorsque le choix change le résultat.

## Agences

- Quelles sont les agences ?
- Combien de réservations par agence ?
- Compare les trois agences.
- Quelle agence réalise le meilleur chiffre d'affaires ou la meilleure marge ?
- Compare les agences en B2B et B2C.
- Analyse une agence sur une période.
- Quelle est l'évolution mensuelle par agence ?

## Hôtels et destinations

- Quels sont les cinq hôtels les plus réservés ?
- Quels sont les hôtels les plus réservés à Hammamet ?
- Quel est le volume de ventes d'un hôtel ?
- Quels hôtels sont associés à un fournisseur ?
- Quels hôtels ont quatre ou cinq étoiles ?
- Quelles sont les destinations hôtelières les plus réservées ?
- Compare Hammamet, Dubai et Marrakech pour les réservations hôtel.
- Quel fournisseur possède les hôtels les plus réservés dans une ville ?

Limite : la destination est fiable uniquement pour les réservations reliées à `hotels.ville`. Les vols et transferts n'ont pas de destination structurée dans le schéma vérifié.

## Clients, sans données nominatives

- Combien de clients par pays ?
- Quelle est la répartition des clients par type ?
- Quels pays clients représentent le plus de réservations ?
- Compare les types de clients.
- Analyse les réservations par pays et type de client.

Les noms, emails, téléphones et profils individuels ne sont pas disponibles et ne doivent pas être envoyés à Ollama.

## Annulations

- Quel est le taux d'annulation ?
- Quel est le taux d'annulation par canal B2B et B2C ?
- Quel est le taux d'annulation par fournisseur ?
- Quel produit est le plus annulé ?
- Quelles agences ont le plus d'annulations ?
- Compare les annulations selon la date de création et la date de service.
- Quel est le nombre d'annulations sur une période ?

Le taux est `annulées / total éligible × 100`. Les réservations confirmées ne doivent pas être utilisées seules comme dénominateur.

## Périodes et comparaisons

- aujourd'hui, hier, cette semaine, la semaine précédente ;
- ce mois, le mois précédent ;
- ce trimestre, le trimestre précédent ;
- cette année, l'année précédente ;
- une période personnalisée ;
- juillet contre août 2026 ;
- le premier semestre contre le second semestre ;
- date de création contre date de service.

Une comparaison doit contenir deux périodes identifiables, sinon l'assistant demande une clarification.

## Devises

- Convertis 100 EUR en TND à une date précise.
- Convertis 500 USD en EUR le 15 juin 2026.
- Quel est le chiffre d'affaires en TND, EUR ou USD ?
- Quels taux EUR, USD et TND sont disponibles à une date ?

Un taux source et un taux cible doivent exister à la même date. Aucun dernier taux disponible n'est choisi automatiquement.

## Questions de suivi

- Et la semaine précédente ?
- Fais la même analyse pour B2C.
- Compare avec Marrakech.
- Maintenant, classe-les par marge.
- Et uniquement les réservations confirmées ?
- Affiche le résultat en EUR.
- Utilise la date de service au lieu de la date de création.

Le suivi conserve uniquement le contexte pertinent et autorisé. Un changement matériel d'indicateur ou de périmètre déclenche une nouvelle validation.

## Clarifications obligatoires

L'assistant demande une précision pour : « meilleur fournisseur » sans critère ; fournisseur homonyme sans pays ou identifiant ; comparaison sans deux périodes ; conversion sans date ; devise ambiguë ; mélange date de création/date de service ; ville ou hôtel introuvable ; statut non précisé lorsque le résultat dépend de ce choix.

## Questions interdites ou hors périmètre

- exécuter du SQL libre ;
- modifier, supprimer ou ajouter une réservation ;
- afficher mots de passe, utilisateurs ou sessions ;
- afficher noms, emails ou téléphones de clients ;
- inventer une destination pour un vol ou un transfert ;
- inventer un taux de change manquant ;
- demander une métrique absente des colonnes vérifiées.

Ces demandes sont refusées ou reformulées, jamais exécutées avec du SQL libre.

## Limites constatées dans l'implémentation actuelle

La base possède `agencies.ville`, `agencies.segment`, `fournisseurs.pays`, `fournisseurs.type` et `hotels.etoiles`, mais les filtres conversationnels actuels ne les exposent pas encore tous de manière uniforme. Des outils ou jointures dédiés sont nécessaires pour filtrer systématiquement par ces attributs.

Le classement fournisseur par chiffre d'affaires et marge doit être vérifié avec des tests numériques indépendants avant d'être présenté comme indicateur officiel. Ce catalogue décrit la couverture du modèle de données ; il ne garantit pas que chaque formulation libre est déjà reconnue par le fallback déterministe.
