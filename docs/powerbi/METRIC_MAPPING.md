# Correspondance des métriques

| Indicateur | Source commune | Définition |
|---|---|---|
| Chiffre d'affaires | `v_bookings_financial.prix_vente_tnd` | Somme des ventes converties en TND |
| Coût net | `v_bookings_financial.prix_net_tnd` | Somme des coûts convertis en TND |
| Marge brute | `marge_tnd` | Chiffre d'affaires moins coût net |
| Taux de marge | mesures futures | Marge / chiffre d'affaires × 100 |
| Taux de majoration | mesures futures | Marge / coût net × 100 |

Le filtre par défaut est `statut = confirmée`. Les ratios dont le dénominateur est nul doivent rester `BLANK()` dans DAX, comme `null` dans Laravel.
