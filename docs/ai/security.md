# Sécurité IA et limites

Présent : token interservice, Pydantic, allow-list d'outils et filtres, requêtes paramétrées, rôle PostgreSQL read-only, limites SQL, sanitisation PII, refus SQL/écritures, scope agence, middleware Sanctum et rôles.

Limites : la sanitisation dépend de motifs connus ; les logs applicatifs doivent être audités ; un modèle local peut mal classer une formulation ; la présence d'un prompt de sécurité ne constitue pas une garantie absolue ; le contrôle numérique repose sur les services métier et non sur une certification formelle du LLM.
