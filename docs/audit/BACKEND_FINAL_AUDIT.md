# Audit final du backend Laravel

Date de l'audit : 9 décembre 2026  
Périmètre : `backend/laravel`, scripts PostgreSQL, Docker Compose, évaluation et documentation.  
Décision : **READY WITH LIMITATIONS**

## Résumé exécutif

Le backend Laravel constitue une fondation modulaire cohérente : Laravel 13.45, PHP 8.4, Sanctum, connexions `application` et `business`, modèles métier en lecture seule, services financiers décimaux, gateway FastAPI, registre d'outils, conversations et visualisations. La suite PHPUnit et Pint passent réellement.

La décision n'est pas `READY FOR AI INTEGRATION` sans réserve : la base PostgreSQL métier n'est pas accessible dans l'environnement audité, le build et le démarrage Docker n'ont pas pu être exécutés car le daemon Docker Windows est indisponible, et aucun service Groq/Ollama/FastAPI réel n'est connecté. L'intégration IA peut être préparée sur contrat, mais pas déclarée opérationnelle.

## Éléments réellement vérifiés

- PHP 8.4.19 et extensions `pdo_pgsql`, `pgsql`, `mbstring`, `bcmath` disponibles.
- Laravel 13.45.0, Sanctum 4.5.0, PHPUnit 12.5.48 et Pint 1.32.3.
- `composer validate --no-check-publish` : réussi.
- `php artisan route:list` : 21 routes réelles, dont santé, auth, conversations, chat, conversion, Power BI et outils internes.
- `php artisan test --stop-on-failure` : **62 tests, 275 assertions, succès**.
- `vendor/bin/pint --test` : succès.
- Ground truth : 30 cas générés pour la date de référence 2026-08-15.
- `docker compose config --quiet` : succès avec variables de test.
- Aucun secret réel trouvé dans les fichiers inspectés.

## Architecture réelle

La séparation contrôleurs / Form Requests / Resources / services / repositories est présente. Les repositories métier utilisent la connexion `business`; les migrations techniques indiquent la connexion `application`. Les modèles métier n'ont pas de timestamps artificiels et refusent les écritures applicatives.

Les calculs financiers passent par BCMath et des valeurs décimales sous forme de chaînes. Les taux composites utilisent date et devise. Le registre d'outils est en liste blanche et aucun endpoint SQL arbitraire n'est exposé.

La dette de maintenabilité restante est faible à moyenne : certains outils sont déclarés mais non exécutables (`get_revenue`, `get_margin`, classements, tendances), et une ancienne méthode de contrôle d'agence reste inutilisée dans `ToolRegistryService`. Cela ne permet pas de présenter toutes les capacités déclarées comme opérationnelles.

## PostgreSQL et données métier

Les CSV disponibles dans le workspace indiquent les volumes attendus : 3 agences, 250 clients, 10 fournisseurs, 30 hôtels, 1095 taux et 1000 réservations, soit 2388 lignes. Les scripts de validation, rôles, vues analytiques et l'initialisation Docker sont présents.

La vérification du schéma réel, des contraintes, des privilèges effectifs, des 32 colonnes, des clés étrangères et de la correspondance CSV n'a pas pu être exécutée sur PostgreSQL : `php artisan business:check` retourne une `PDOException` car le rôle local attendu n'est pas disponible. Les 2388 lignes sont donc une attente documentaire/dataset, pas une mesure de la base connectée.

Le script Docker autonome crée une nouvelle base et importe les CSV montés en lecture seule. Il ne modifie pas la base PostgreSQL Windows. Les fichiers `bookings_postgresql.csv` et `exchange_rates_postgresql.csv` corrigés ne sont pas présents dans le workspace inspecté ; l'import Docker utilise donc les CSV disponibles et échoue explicitement si un fichier requis manque.

## Sécurité

Points positifs vérifiés dans le code et les tests :

- séparation des connexions techniques et métier ;
- rôle PostgreSQL read-only préparé sans mot de passe versionné ;
- timeouts SQL, limites de lignes, paramètres et regroupements ;
- listes blanches pour colonnes, tris et regroupements ;
- requêtes préparées et bindings ;
- protection des routes internes par token et signature de périmètre ;
- CORS explicite, request ID, limite de payload et rate limiting ;
- secrets masqués des réponses et logs ;
- contrôles Sanctum, rôles ADMIN/MANAGER et isolation des conversations ;
- accès inter-agences corrigé : un outil ne peut plus compter toutes les agences lorsqu'un périmètre manager est fourni sans filtre explicite ;
- aucun endpoint public d'exécution SQL.

Limitation : les permissions PostgreSQL effectives et les tentatives INSERT/UPDATE/DELETE/DROP n'ont pas pu être testées sur un compte isolé réel. Le script de rôles doit être appliqué et vérifié par un administrateur.

## Métier et finance

Les services couvrent réservations, agences, fournisseurs homonymes, hôtels, clients agrégés, annulations, périodes, conversion et métriques financières. La marge brute et le taux de majoration sont distingués. Les taux manquants ne sont pas inventés.

La destination reste explicitement limitée : le schéma vérifié ne garantissant pas une colonne destination dans `bookings`, le service refuse l'analyse plutôt que d'inventer une destination pour les vols/transferts.

Les résultats financiers réels sur les 1000 réservations n'ont pas été recalculés contre PostgreSQL faute de connexion. Les tests unitaires utilisent des doubles contrôlés et ne remplacent pas cette validation d'intégration.

## API, messagerie et IA

Les endpoints effectivement disponibles sont listés par `route:list`. Les contrats santé, auth, chat, conversations, conversion, Power BI et outils internes ont des tests Feature. Les conversations sont isolées par utilisateur ou session, avec pagination des messages et réponses `service_unavailable` explicites lorsque l'IA est absente.

Le contrat `AiGatewayContract`, `FastApiGateway`, les headers de corrélation, les timeouts, la validation JSON et le registre d'outils sont présents. Les appels HTTP réels FastAPI, Groq et Ollama n'ont pas été exécutés. Aucun agent IA fonctionnel ne doit être annoncé.

Limitation API importante : les endpoints complets réservations, agences, fournisseurs, hôtels, clients et finance prévus dans les missions REST ne sont pas tous enregistrés. Les capacités non implémentées ne sont pas activées, ce qui est préférable à une API fictive mais doit être traité avant intégration frontend complète.

## Power BI

Les vues analytiques, scripts de rôles, service Laravel et guides de modèle sont préparés. Les vues principales utilisent des jointures contrôlées et conservent les identifiants fournisseurs.

Aucune connexion Power BI, permission effective, actualisation, rapport Embedded ou comparaison Laravel/DAX n'a été exécutée. L'état correct est `not_configured`, pas `connected`.

## Docker et reproductibilité

Le Dockerfile cible PHP 8.4, installe PostgreSQL/BCMath/mbstring, utilise Composer et un utilisateur non-root. Compose sépare PostgreSQL technique et métier, avec profils optionnels FastAPI/Ollama et sans faux service Power BI. La configuration Compose est syntaxiquement valide.

Le build, le démarrage, les health checks, les volumes, les migrations techniques et l'import PostgreSQL n'ont pas été vérifiés : le daemon `docker_engine` n'était pas accessible. La reproductibilité Docker reste donc préparée, non démontrée.

## Anomalies classées

### Corrigée - HIGH

- Périmètre multi-agences incomplet dans `count_bookings` : absence de filtre agence pouvait compter toutes les agences d'un manager. Correction : ajout de `agence_ids` contrôlé côté repository et application systématique du périmètre.

### HIGH - à traiter avant production

- PostgreSQL métier non vérifié avec un compte read-only réel.
- Les outils déclarés mais non exécutables doivent être soit implémentés, soit retirés des capacités exposées.
- Les routes métier REST prévues ne sont pas toutes activées.

### MEDIUM

- Aucun test d'intégration PostgreSQL isolé exécuté.
- Aucun build/démarrage Docker réel exécuté.
- Documentation OpenAPI statique partielle par rapport aux contrats de toutes les routes.
- Vue analytique Docker autonome minimale différente de la vue analytique complète versionnée dans `database/analytics_views.sql`; unifier avant usage Power BI.

### LOW

- Encodage de plusieurs textes français affiché en mojibake dans certains fichiers existants ; les tests passent, mais une normalisation UTF-8 est recommandée.
- PHPStan n'est pas configuré, donc aucune analyse PHPStan n'est déclarée.

## Limites et blocages

- Base PostgreSQL locale inaccessible avec les identifiants/rôles disponibles.
- Docker Desktop/daemon indisponible.
- Pas de service FastAPI, Groq ou Ollama connecté.
- Pas de rapport Power BI connecté.
- Pas de fichiers `*_postgresql.csv` corrigés disponibles dans l'espace inspecté.

## Prochaines étapes recommandées

1. Créer une base PostgreSQL d'intégration isolée et appliquer uniquement les scripts validés, puis exécuter `business:schema`, `business:validate` et les tests d'intégration.
2. Démarrer Docker Desktop et exécuter build, Compose, health checks et import sur des volumes autonomes.
3. Implémenter ou retirer les outils non actifs et compléter les routes REST nécessaires.
4. Lancer un audit des privilèges effectifs avec `copilot_readonly` et les tests de refus d'écriture.
5. Ensuite seulement, connecter FastAPI via le contrat interne et mesurer Groq/Ollama avec le benchmark existant.

## Décision

**READY WITH LIMITATIONS** : la base Laravel est testée et suffisamment structurée pour poursuivre la préparation contractuelle de l'intégration IA, mais les validations PostgreSQL, Docker et services externes restent indispensables avant une intégration déclarée opérationnelle ou un déploiement de production.
