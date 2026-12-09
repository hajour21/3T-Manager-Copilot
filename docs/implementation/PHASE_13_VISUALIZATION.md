# Phase 13 — Service de visualisation et restitution

## Réalisé

- `TableBuilder` avec colonnes typées, lignes, pagination, tri, unités, devise, totaux et métadonnées.
- `ChartBuilder` avec les six types autorisés et politique de sélection par finalité.
- `VisualizationService` comme façade pour les restitutions.
- DTOs `VisualizationTable` et `VisualizationChart`.
- Enregistrement effectif de `generate_visualization` dans `ToolRegistryService`.
- Rejet du markup exécutable et conservation des valeurs décimales sous forme de chaînes.

## Limites

Le builder reçoit uniquement des résultats structurés provenant des services appelants ; il ne recalcule aucune métrique métier. Le registre n'accepte pas de JavaScript ou HTML. Les rapports Power BI restent séparés de ces configurations React/Recharts.

## Vérification

Les tests vérifient les contrats, les politiques de graphique, la pagination, les décimales, les valeurs nulles et les types interdits. Aucun template frontend n'a été modifié.
