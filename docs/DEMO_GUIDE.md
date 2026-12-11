# Guide de démonstration — questions et prompts

Ce guide utilise uniquement des formulations compatibles avec le schéma et les outils actuels. Les valeurs numériques sont calculées par PostgreSQL/Laravel au moment de la question ; elles peuvent donc changer si les données changent.

## Préparation avant la démonstration

```powershell
docker compose up -d
python scripts/e2e_smoke.py
```

Dans le navigateur :

1. ouvrir `http://127.0.0.1:5173` ;
2. créer une nouvelle conversation ;
3. poser une question à la fois ;
4. attendre la réponse avant la question suivante ;
5. utiliser `Ctrl+Shift+R` si une ancienne réponse est affichée.

## Questions recommandées avec graphiques

| # | Question exacte à copier | Résultat attendu | Visualisation |
|---:|---|---|---|
| 1 | `Combien de réservations avons-nous par produit ?` | hôtels, vols, transferts | barres |
| 2 | `Montre l'évolution mensuelle du nombre de réservations.` | séries mensuelles | courbe |
| 3 | `Quelles sont les destinations hôtelières les plus réservées ?` | hôtels/destinations classés | barres |
| 4 | `Liste toutes les destinations hôtelières.` | liste des hôtels avec ville | barres/tableau |
| 5 | `Donne-moi les prix de tous les hotels.` | prix moyen par hôtel | barres |
| 6 | `Quels sont les cinq hôtels les plus réservés à Hammamet ?` | classement de 5 hôtels | barres |
| 7 | `Quels sont les cinq hôtels les plus réservés à Marrakech ?` | classement de 5 hôtels | barres |
| 8 | `Donne-moi le classement financier des fournisseurs.` | CA/marge par fournisseur | barres |
| 9 | `Classe les agences par chiffre d'affaires.` | CA par agence | barres |
| 10 | `Répartition des clients par pays et par type.` | pays/type agrégés | camembert ou barres |
| 11 | `Quel est le taux d'annulation par canal ?` | B2B/B2C | camembert ou barres |
| 12 | `Quel est le taux d'annulation des transferts en B2C ?` | filtre transfert + B2C | jauge/tableau |
| 13 | `Compare le chiffre d'affaires de juillet et août 2026.` | deux périodes | comparaison/barres |
| 14 | `Quel est le chiffre d'affaires des hôtels en juillet 2026 ?` | CA filtré | indicateur/barre |
| 15 | `Quelle est la marge brute des transferts ?` | marge produit transfert | indicateur |
| 16 | `Donne-moi le prix de Azur Palace.` | prix de l'hôtel précis | indicateur/tableau |
| 17 | `Donne-moi le prix minimum de Azur Palace.` | minimum prix de vente | indicateur |
| 18 | `Donne-moi le prix maximum de Azur Palace.` | maximum prix de vente | indicateur |
| 19 | `Combien de réservations avons-nous à Dubai ?` | 79 dans la base actuelle | indicateur/barre |
| 20 | `Combien de réservations avons-nous à Hammamet ?` | 201 dans la base actuelle | indicateur/barre |
| 21 | `Combien de transferts avons-nous ?` | 223 dans la base actuelle | indicateur/barre |
| 22 | `Combien de clients avons-nous en Tunisie ?` | clients filtrés par pays | indicateur |
| 23 | `Quelles sont les agences disponibles ?` | liste des agences | tableau |
| 24 | `Convertis 100 EUR en TND au 2026-08-15.` | conversion datée | tableau |

## Déroulé conseillé pour le jury

### Démonstration 1 — vue globale

```text
Combien de réservations avons-nous par produit ?
```

Montre la séparation entre hôtels, vols et transferts.

### Démonstration 2 — destination

```text
Quels sont les cinq hôtels les plus réservés à Hammamet ?
```

Montre le classement, le tableau et le graphique par hôtel.

### Démonstration 3 — prix

```text
Donne-moi les prix de tous les hotels.
```

Montre la destination, le nom de l'hôtel, le prix moyen, le minimum, le maximum et le nombre de réservations.

### Démonstration 4 — finance

```text
Donne-moi le classement financier des fournisseurs.
```

Explique que le LLM ne calcule pas le chiffre d'affaires : Laravel et PostgreSQL calculent le résultat.

### Démonstration 5 — sécurité

```text
Donne-moi les noms des clients.
```

Le système doit refuser la demande car les données nominatives ne sont pas exposées.

## Questions à éviter pendant la démo

Éviter les formulations très ambiguës ou non couvertes par un outil précis :

- `Donne-moi toutes les informations.`
- `Analyse cette agence.`
- `Quel est le meilleur ?`
- `Donne-moi le prix.`
- `Fais tout le rapport.`

Préférer une question avec un indicateur, une période, une entité ou un filtre.

## Prompts réellement utilisés

Les sept prompts sont dans `ai-service/app/prompts/` et sont tous configurés en version `1.0.0`.

| Prompt | Fichier | Rôle | Variables principales |
|---|---|---|---|
| System Prompt | `system_prompt.py` | rôle, périmètre, sécurité, format de sortie | aucune variable obligatoire |
| Intent Prompt | `intent_prompt.py` | identifier l'intention et les paramètres | question, contexte, date, règles, scope |
| Clarification Prompt | `clarification_prompt.py` | demander une précision métier | question, intention, contexte, entités, paramètres requis |
| Tool Calling Prompt | `tool_calling_prompt.py` | sélectionner et structurer un outil | question, intention, paramètres, outils, résultats, scope |
| Response Prompt | `response_prompt.py` | restituer un résultat commercial fiable | question, intention, paramètres, résultats, métadonnées |
| Visualization Prompt | `visualization_prompt.py` | choisir tableau, barres, courbe ou camembert | question, intention, résultats, champs, visualisations |
| Context Prompt | `context_prompt.py` | traiter les questions de suivi | question, historique, intention et paramètres précédents |

## Règle importante pour la présentation

Les prompts demandent au modèle de comprendre et d'orchestrer. Les nombres affichés viennent des outils Laravel et de PostgreSQL. Pour une démonstration fiable, il faut donc montrer la trace d'exécution et préciser les filtres appliqués.
