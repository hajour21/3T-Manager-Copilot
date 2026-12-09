# Contrat de visualisation

## Tableau

```json
{
  "title": "Chiffre d'affaires mensuel",
  "columns": [{"key": "month", "label": "Mois", "type": "string"}, {"key": "revenue", "label": "CA", "type": "decimal"}],
  "rows": [{"month": "2026-01", "revenue": "1234.50"}],
  "unit": "TND",
  "currency": "TND",
  "pagination": {"page": 1, "per_page": 25, "total": 1, "last_page": 1},
  "sort": {"by": null, "order": "asc"},
  "totals": null,
  "metadata": {}
}
```

Les décimales restent des chaînes. Les valeurs inconnues restent `null` et ne sont jamais transformées silencieusement en zéro.

## Graphique Recharts

Le contrat contient `type`, `title`, `subtitle`, `x_key`, `series`, `data`, `unit`, `currency`, `period`, `scope`, `display_options` et `warnings`. Les types autorisés sont `bar`, `horizontal_bar`, `line`, `area`, `pie` et `donut`.

La politique est déterministe : tendance = line, comparaison = bar, classement = horizontal_bar, répartition = donut. Les données vides sont conservées comme données vides et accompagnées d'un avertissement par le service appelant.

Le registre `generate_visualization` accepte uniquement des structures JSON contrôlées. Aucun JavaScript, HTML exécutable ou code fourni par le LLM n'est accepté. Les graphiques dynamiques du chatbot ne sont pas des rapports Power BI Embedded.
