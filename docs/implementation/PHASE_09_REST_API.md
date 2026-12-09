# Phase 09 — API REST Laravel

## Réalisé

- Standardisation des réponses et erreurs API avec `request_id`.
- Ajout du Form Request de conversion monétaire.
- Ajout des contrôleurs Power BI et conversion.
- Routes versionnées `/api/v1` et ordre statique conservé.
- Validation des paramètres de conversion et absence de route SQL arbitraire.
- Documentation du contrat API.

## Tests

Commandes exécutées :

```text
vendor/bin/pint --test
php artisan test
```

Résultats obtenus le 08/12/2026 : Pint réussi ; 39 tests réussis, 139 assertions.

## Limites

Les endpoints bookings, fournisseurs, agences, hôtels, clients et finance ne sont pas activés artificiellement : leur activation complète nécessite le raccordement des services aux données PostgreSQL réelles, encore indisponibles. L'intégration OpenAPI générée automatiquement et la collection Postman restent à compléter après stabilisation du catalogue d'endpoints.
