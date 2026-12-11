# Cas échoués du benchmark Ollama

Strict verdict: 6/50 cas en échec.

## Q002 — comparison

- Question : Compare le chiffre d'affaires avec la semaine précédente.
- Attendu : `success`
- Obtenu : `clarification_required`
- Type : `intent_or_parser_clarification`
- Latence : 22.19 ms
- Réponse : (aucune)

## Q016 — destination

- Question : Quelles sont les destinations les plus réservées pour les hôtels ?
- Attendu : `success`
- Obtenu : `service_unavailable`
- Type : `backend_or_service_unavailable`
- Latence : 103.83 ms
- Réponse : (aucune)

## Q024 — comparison

- Question : Compare les réservations créées et servies en août 2026.
- Attendu : `success`
- Obtenu : `clarification_required`
- Type : `intent_or_parser_clarification`
- Latence : 20.27 ms
- Réponse : (aucune)

## Q041 — ranking

- Question : Quel fournisseur a le plus de réservations ?
- Attendu : `success`
- Obtenu : `success`
- Type : `reasoning_leakage`
- Latence : 73040.09 ms
- Réponse : Okay, let's tackle this problem step by step. So, the user is asking: "Quel fournisseur a le plus de réservations ?" which translates to "Which supplier has the most reservations?" 

First, I need to check the inputs provided. The intention validated is {"intent": "supplier_ranking", "parameters": {"filters": {"date_reference": "date_creation", "hotel_city": "le plus de reservations", "produit": "hotel"}, "criterion": "count"}}. So they want the supplier with the highest count of reservations for hotels, using date_creation as the reference.

The parameters used are the same as the intention: filters with date_reference "date_creation", hotel_city "le plus de reservations", produit "hotel", and criterion "count".

The results from the tools are {"rank_suppliers": {"value": [], "metadata": {"indicator": "Classement fournisseurs", "criterion

## Q043 — destination

- Question : Quelles destinations hôtelières sont présentes dans les réservations ?
- Attendu : `success`
- Obtenu : `service_unavailable`
- Type : `backend_or_service_unavailable`
- Latence : 46.15 ms
- Réponse : (aucune)

## Q049 — ranking

- Question : Quelle fournisseure a le plus de réservations à Dubai ?
- Attendu : `success`
- Obtenu : `success`
- Type : `reasoning_leakage`
- Latence : 52599.31 ms
- Réponse : Okay, let's tackle this problem step by step. So, the user is asking which supplier has the most reservations in Dubai. I need to interpret the results and generate a commercial response based on the provided data.

First, I'll check the input data. The question is in French: "Quelle fournisseure a le plus de réservations à Dubai ?" which translates to "Which supplier has the most reservations in Dubai?"

The validated intent is {"intent": "supplier_ranking", "parameters": {"filters": {"date_reference": "date_creation", "hotel_city": "dubai", "produit": "hotel"}, "criterion": "count"}}. So they want a supplier ranking based on reservation count for hotels in Dubai, using the date of creation as the reference.

The parameters used are: date_reference is "date_creation", hotel_city is "dubai", produit is "hotel". The criterion is "count".

## Limite de l'analyse

Les résultats numériques sont contrôlés automatiquement par présence des scalaires dans la structure JSON, avec une tolérance de 0,01. Une validation métier complète champ par champ nécessite un schéma de résultat contractuel par outil.