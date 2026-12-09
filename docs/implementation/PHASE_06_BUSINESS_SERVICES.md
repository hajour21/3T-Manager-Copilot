# Phase 06 — Services métier

## Livrables réalisés

- `DateRangeService` avec horloge injectable, périodes calendaires et références de date explicites.
- `EntityResolutionService` avec normalisation contrôlée et retour de candidats, sans fusion des homonymes.
- `BookingService` pour les distributions et comparaisons déterministes.
- `CancellationService` avec gestion du dénominateur nul.
- `FinancialService` sans conversion monétaire en `float`.
- `SupplierService`, `AgencyService`, `HotelService` et `CustomerService` pour les agrégations de base.
- `DestinationService` qui signale explicitement l'absence de colonne destination vérifiée.
- DTOs `DateRange`, `BusinessResult` et `EntityCandidate`.

## Vérification

Commandes exécutées le 08/12/2026 :

```text
vendor/bin/pint --test
php artisan test
```

Résultat : Pint réussi ; 30 tests réussis, 110 assertions.

Les tests sont unitaires et utilisent des données contrôlées. La validation sur PostgreSQL réel, les performances, les plans `EXPLAIN` et la couverture effective des dates restent dépendants de la disponibilité de la base métier.

Le LLM et le frontend n'ont pas été modifiés.
