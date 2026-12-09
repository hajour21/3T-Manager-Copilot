# Intégration frontend/backend

La base Axios est `VITE_API_BASE_URL`, avec `withCredentials`, timeout et CSRF Sanctum. Les erreurs d’authentification et de service IA sont affichées en français. Les réponses métier ne sont pas calculées dans React.

Le dashboard demande ses indicateurs à Laravel et affiche un état d’absence de données si l’API ou PostgreSQL est indisponible. La messagerie conserve les messages via Laravel et affiche clairement `service_unavailable` sans réponse fictive.
