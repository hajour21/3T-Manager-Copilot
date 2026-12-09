# Contrat API REST v1

## Endpoints activés

- `GET /api/v1/health`
- `GET /api/v1/health/database`
- `GET /api/v1/capabilities`
- `GET /api/v1/bi/status`
- `GET /api/v1/bi/reports`
- `GET /api/v1/bi/embed-config`
- `GET /api/v1/exchange-rates/convert`

Les endpoints métier de consultation et d'agrégation restent désactivés tant qu'ils ne sont pas reliés à des services/repositories validés sur PostgreSQL réel. Aucun endpoint SQL arbitraire n'existe.

## Réponse

Chaque réponse utilise `status`, `data`, `metadata`, `pagination`, `warnings`, `error` et `request_id`. Le champ historique `meta.request_id` est conservé pour compatibilité. Les montants décimaux sont sérialisés en chaînes, par exemple `"1234.50"`.

Les erreurs de validation retournent HTTP 422 et `error.code = VALIDATION_ERROR`. Une indisponibilité de la base métier retourne HTTP 503 sans détail de connexion.

## Conversion

`GET /api/v1/exchange-rates/convert?date=YYYY-MM-DD&amount=10.00&source_currency=EUR&target_currency=TND` exige une date, un montant positif et l'une des devises EUR/USD/TND. Un taux manquant produit `available=false`, sans taux de remplacement.
