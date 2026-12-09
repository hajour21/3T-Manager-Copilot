# Conversion monétaire

`taux_tnd` signifie le nombre de TND pour une unité de devise.

- Vers TND : `montant × taux_source_tnd`.
- Vers une autre devise : `montant × taux_source_tnd / taux_cible_tnd`.

`CurrencyService` exige un taux source et un taux cible correspondant à la même date, issue de `date_creation`. Les devises prises en charge sont EUR, USD et TND. Si un taux manque, le résultat est marqué indisponible ; aucun dernier taux connu ou taux inventé n'est utilisé.

BCMath est utilisé avec 12 décimales intermédiaires et 2 décimales à la restitution. L'extension `bcmath` est disponible dans l'environnement vérifié. Aucun `float` n'est utilisé pour les montants.
