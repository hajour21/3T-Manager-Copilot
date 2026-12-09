# Phase 07 — Moteur financier et conversion monétaire

## Réalisé

- Ajout de `CurrencyService` et du DTO `MoneyConversion`.
- Ajout de l'interface `ExchangeRateReader` pour tester et substituer l'accès aux taux.
- Conversion EUR/USD/TND avec taux de la même date et absence de taux explicitement signalée.
- Refonte de `FinancialService` : chiffre d'affaires, coût net, marge brute, taux de marge et taux de majoration.
- Convention par défaut : réservations confirmées uniquement, affichée dans les métadonnées.
- Calculs BCMath à 12 décimales intermédiaires, restitution à 2 décimales.

## Vérification

L'extension PHP `bcmath` a été vérifiée comme disponible. Les tests utilisent des taux contrôlés et ne modifient pas PostgreSQL.

Les validations sur les volumes réels, les agrégations SQL PostgreSQL et les plans `EXPLAIN` restent à effectuer lorsque la connexion métier sera disponible.
