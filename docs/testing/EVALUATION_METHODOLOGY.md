# Méthodologie d'évaluation IA

Le benchmark contient 30 cas dans `evaluation/questions.json`, dont 20 questions métier et des cas de clarification, sécurité, suivi, période et hors périmètre. La date de référence est fixée au 15 août 2026 pour rendre les formulations relatives reproductibles.

`generate_ground_truth.py` lit directement les CSV et calcule les valeurs avec `Decimal`; il n'importe aucun service Laravel. `ground_truth.sql` fournit les requêtes de référence à exécuter sur une base d'évaluation isolée. Les montants sont comparés avec une tolérance de 0,01, correspondant à l'arrondi final à deux décimales après conversion.

`evaluate.py` compare ultérieurement un fichier de prédictions JSON. Aucun score IA n'est annoncé sans prédictions réelles. Les dimensions prévues sont le statut, le périmètre, la période, la devise, le résultat numérique, les classements, les clarifications, le refus approprié, la latence et le Tool Calling. Groq et Ollama pourront fournir le même format de prédictions.

Power BI n'est pas connecté : les mêmes filtres, statuts, dates et conventions TND sont documentés, mais aucune comparaison Laravel/Power BI réelle n'est déclarée.
