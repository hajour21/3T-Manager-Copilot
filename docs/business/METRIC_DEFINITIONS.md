# Définitions des indicateurs financiers

- **Chiffre d'affaires** : somme des `prix_vente` convertis dans la devise de restitution.
- **Coût net** : somme des `prix_net` convertis dans la même devise.
- **Marge brute** : chiffre d'affaires moins coût net.
- **Taux de marge** : marge brute / chiffre d'affaires × 100.
- **Taux de majoration** : marge brute / coût net × 100.

Par défaut, les analyses financières utilisent les réservations `confirmée`. Cette convention est explicite dans les métadonnées et peut être désactivée par le service. Un dénominateur nul produit `null` pour le ratio, afin de distinguer un ratio indéterminé d'un taux égal à zéro.

Les agrégations multidevises sont interdites avant conversion. Les montants sont calculés avec BCMath à 12 décimales intermédiaires et arrondis à 2 décimales uniquement à la restitution.
