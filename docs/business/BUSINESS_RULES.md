# Règles métier déterministes

## Périodes

`DateRangeService` utilise le fuseau `Africa/Tunis`, une horloge injectable et des bornes inclusives exprimées en dates. Les semaines commencent le lundi et se terminent le dimanche. Les références `date_creation` et `date_service` sont conservées séparément.

Une période personnalisée exige deux dates ordonnées. Le service ne déplace pas une période hors de la couverture du dataset : la couverture devra être contrôlée par le service de validation et signalée dans les métadonnées.

## Résultats

Les résultats sont encapsulés dans `BusinessResult` et portent leur indicateur, unité, source, filtres, avertissements et couverture. Une période vide est différente d'une couverture absente ; aucune de ces situations ne doit être transformée silencieusement en zéro métier.

## Résolution d'entités

La normalisation retire les espaces périphériques, uniformise la casse et les accents pour la recherche. Elle ne modifie pas l'identité stockée. Des fournisseurs homonymes restent des candidats distincts et sont retournés ensemble lorsqu'ils correspondent.

## Réservations et annulations

Les distributions sont calculées sur la dimension explicitement autorisée. Le taux d'annulation est `annulées / total éligible × 100`, sans filtrer préalablement les réservations confirmées. Avec un dénominateur nul, le résultat est zéro accompagné d'un avertissement.

## Finance

Les synthèses financières utilisent des chaînes décimales converties en centimes entiers ; aucun `float` n'est utilisé pour les montants. Les montants de devises différentes ne doivent pas être agrégés avant conversion par date et taux disponibles.

## Destinations

La colonne `destination` ne figure pas dans le schéma vérifié disponible. Le service refuse donc l'analyse plutôt que d'inventer une destination, en particulier pour les vols et transferts.
