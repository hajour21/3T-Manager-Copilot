# Guide de connexion

1. Créer le schéma et les vues avec `database/analytics_views.sql` dans un environnement isolé.
2. Appliquer `database/powerbi_roles.sql` avec un administrateur PostgreSQL.
3. Créer un compte de connexion séparé et secret-managed pour Power BI ; aucun mot de passe ne doit être versionné.
4. Dans Power BI Desktop, choisir **Obtenir les données > PostgreSQL database**, puis sélectionner Import ou DirectQuery.
5. Accorder uniquement le rôle `powerbi_reader` et vérifier qu'aucune table métier n'est exposée en écriture.

Les identifiants locaux nécessitent une passerelle pour le service Power BI. La planification d'actualisation et les licences restent à confirmer.
