# Modèle de données Power BI

## Sources

- `analytics.v_bookings_enriched` : une ligne par réservation avec dimensions associées.
- `analytics.v_bookings_financial` : une ligne par réservation et montants TND lorsque le taux de `date_creation` existe.
- `analytics.v_agencies`, `v_suppliers`, `v_hotels_destinations`, `v_exchange_rates` : dimensions et référentiel.
- `analytics.v_calendar` : calendrier borné par les dates de création et de service.

Les jointures des vues sont faites sur les identifiants. Les fournisseurs homonymes conservent leur identifiant. La destination est `NULL` car aucune colonne destination n'a été vérifiée dans le schéma disponible ; elle ne doit pas être déduite pour les vols ou transferts.

## Cohérence

Les mesures utilisent les mêmes définitions que Laravel : réservations confirmées par défaut pour la finance, conversion par taux à `date_creation`, taux manquant = montant financier indisponible. Les mesures DAX futures ne doivent pas recréer une règle concurrente.
