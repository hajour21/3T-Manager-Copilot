# Architecture backend — état d’audit et cible officielle

## Séparation des responsabilités

### Laravel — backend principal

Laravel sera le point d’entrée des API REST et la source unique des règles métier :

- utilisateurs, authentification optionnelle Sanctum et autorisations ;
- conversations et messages ;
- services métier et calculs financiers ;
- accès Eloquent aux données PostgreSQL ;
- validation, pagination, journalisation et contrats API ;
- endpoints internes sécurisés utilisés par FastAPI.

Les six tables métier héritées seront mappées en lecture seule. Elles ne doivent pas être recréées par les migrations Laravel. Les migrations Laravel applicatives seront séparées pour les utilisateurs, conversations et messages.

### FastAPI — microservice IA uniquement

FastAPI ne doit pas recalculer le CA, les marges, les conversions ou les indicateurs métier. Il sera limité à :

- orchestration de l’agent ;
- prompt engineering ;
- tool calling ;
- gestion des ambiguïtés ;
- sélection interchangeable Groq/Ollama ;
- formatage de la réponse IA et de ses traces techniques.

Les tools IA appelleront des API Laravel internes authentifiées. FastAPI n’aura pas de connexion métier directe non contrôlée à PostgreSQL.

### PostgreSQL et Power BI

PostgreSQL 17 reste la source de vérité. Les vues analytiques Power BI seront conçues après inspection du schéma réel, avec permissions en lecture seule. Elles devront réutiliser les conventions de calcul validées par Laravel et ne pas créer une seconde définition des indicateurs.

## Flux cible

```text
Manager
  -> React/TypeScript
  -> API REST Laravel
      -> auth + autorisations
      -> services métier / Eloquent en lecture
      -> conversations et messages
      -> API interne IA si une interprétation est nécessaire
          -> FastAPI
              -> Groq ou Ollama
              -> tool calling Laravel
  -> réponse structurée : texte, chiffres, tableaux, graphiques, trace
```

## État vérifié au 8 décembre 2026

- Aucun fichier Laravel n’existe encore.
- Aucun fichier React/Vite/Tailwind n’existe encore.
- Le squelette FastAPI existe sous `backend/`, mais aucun fournisseur LLM n’est implémenté.
- Aucun `docker-compose.yml` ou `compose.yml` n’existe.
- Aucun modèle Eloquent, migration, route REST métier ou vue PostgreSQL n’existe.
- Les six domaines de tables sont représentés par des fichiers CSV locaux, pas par un schéma vérifié.

## Principes non négociables

1. Les calculs de référence sont centralisés côté Laravel.
2. Les tables métier existantes sont protégées contre toute écriture applicative.
3. Les migrations applicatives ne contiennent aucune table métier héritée.
4. Les secrets restent dans l’environnement d’exécution, jamais dans Git.
5. Toute réponse IA expose son périmètre, sa période, sa devise et sa source calculée.
6. Les réponses incertaines ou ambiguës demandent une clarification au lieu d’inventer une valeur.

