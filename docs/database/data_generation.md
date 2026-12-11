# Données et génération

Le dépôt contient un script d'import dans `docker/postgres/business-init/002_import.sh` et des fichiers d'initialisation SQL. Les données sont chargées dans le volume `business_db_data` au premier démarrage de PostgreSQL. Le schéma fixe les produits, canaux, devises et contraintes référentielles ; il ne faut pas réimporter automatiquement un CSV dans une base déjà initialisée sans décision explicite.

Les statistiques réellement observées dans la base active sont documentées dans `DATABASE_SCHEMA.md`. Aucune distribution supplémentaire n'est affirmée sans interrogation SQL.
