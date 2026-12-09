# Préparation Power BI

La couche Power BI cible les vues `analytics.v_*` PostgreSQL. Aucun rapport, jeton, identifiant de workspace ou connexion réelle n'est inclus dans le dépôt.

Le connecteur recommandé est **PostgreSQL database**. Le mode Import convient aux snapshots planifiés ; DirectQuery convient aux données quasi temps réel mais dépend fortement des index, des timeouts et de la disponibilité du serveur. Si PostgreSQL reste local, une passerelle On-premises est nécessaire pour le service Power BI.

Le modèle utilise `v_calendar` comme dimension de dates. Les relations vers les faits sont en principe 1 vers plusieurs, à sens unique depuis les dimensions. Les deux dates de réservation doivent rester distinctes : `date_creation` pour les analyses commerciales et financières validées, `date_service` pour les analyses opérationnelles.

L'intégration Embedded et Microsoft Entra ID reste préparée uniquement côté service Laravel. Elle attend la confirmation des licences, du tenant et des autorisations.
