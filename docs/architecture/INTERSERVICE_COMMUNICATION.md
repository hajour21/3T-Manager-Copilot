# Communication interservices

Laravel reste l'autorité pour l'authentification, les agences accessibles, les calculs financiers et les outils métier. FastAPI orchestre l'IA et choisit uniquement parmi les outils présentés par Laravel.

Le flux prévu est : navigateur → Laravel → FastAPI → Laravel Tool Registry → repositories/services métier. FastAPI ne reçoit ni accès PostgreSQL ni privilèges d'écriture.

La communication interne utilise HTTPS/réseau privé en production, un bearer token stocké hors dépôt, un `X-Request-Id` de corrélation et un contexte de périmètre signé HMAC. Les requêtes conversationnelles ne sont pas automatiquement rejouées.

La passerelle Laravel est implémentée et testée avec HTTP fake. Le microservice FastAPI réel n'a pas été développé ni contacté dans cette phase.
