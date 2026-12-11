# 3T Manager Copilot — dossier de rétro-ingénierie

Cette documentation est reconstruite à partir du dépôt au 10 décembre 2026. Elle décrit l'existant observé dans le code et la configuration ; elle ne constitue pas un historique de conception antérieur au développement.

## Lecture recommandée

1. [Rapport complet](RAPPORT_CONCEPTION_COMPLET.md)
2. [Audit de l'existant](reverse-engineering/01_audit_existant.md)
3. [Architecture globale](architecture/architecture_globale.md)
4. [Architecture IA](architecture/architecture_IA.md)
5. [Schéma de données](database/DATABASE_SCHEMA.md)
6. [API Laravel](api/api_laravel.md)
7. [Évaluation](evaluation/evaluation_results.md)
8. [Installation](deployment/installation.md)
9. [Note technique 3T](NOTE_TECHNIQUE_3T.md)

## Statuts utilisés

- **Vérifié** : constaté dans le code, la configuration ou une exécution.
- **Implémenté non mesuré** : code présent, preuve d'exécution absente dans l'audit.
- **Partiel** : une partie du flux existe, mais la couverture n'est pas complète.
- **Non couvert** : non trouvé dans le dépôt.
- **Proposition** : évolution future, non présentée comme existante.
