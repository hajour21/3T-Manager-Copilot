# Tool calling

Le Tool Calling natif Ollama est activé pour `qwen3:4b`. L'adaptateur transmet les définitions JSON des outils, récupère `message.tool_calls`, puis vérifie le nom et les arguments avant tout appel Laravel.

Un repli par plan JSON reste disponible lorsque le fournisseur ne retourne pas d'appel natif. Dans tous les cas, `LaravelClient` appelle uniquement les routes internes authentifiées et signe le périmètre par HMAC.

Le modèle ne se connecte jamais à PostgreSQL, n'exécute jamais de SQL et ne calcule pas les indicateurs métier. Laravel reste l'autorité pour les permissions, les filtres, les calculs et les données.

La vérification native a été exécutée localement avec Ollama `qwen3:4b` : la réponse a effectivement contenu `message.tool_calls` pour `count_bookings`. La validation de six questions métier avec les données PostgreSQL nécessite toutefois que Laravel et la base soient démarrés avec une connexion disponible.
