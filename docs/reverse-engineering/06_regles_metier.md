# Règles métier reconstruites

- Les réservations sont filtrables par `date_creation` ou `date_service`.
- Les produits autorisés par le schéma sont `hotel`, `vol`, `transfert`.
- Les canaux autorisés sont `B2B` et `B2C`.
- Les devises métier sont `EUR`, `USD`, `TND`.
- `prix_net >= 0` et `prix_vente >= prix_net`.
- `date_creation <= date_service`.
- Un hôtel appartient à un fournisseur ; une réservation peut référencer un hôtel.
- Les conversions utilisent un taux daté de `exchange_rates`.
- Les calculs financiers sont effectués par les services Laravel, jamais par le LLM.
- Les données clients sont agrégées par pays/type ; les noms ou informations nominatives sont refusés.
- Une question ambiguë doit être clarifiée plutôt que complétée par une hypothèse silencieuse.
