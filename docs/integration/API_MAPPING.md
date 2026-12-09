# Matrice frontend / API

| Écran | Appel réel | État |
|---|---|---|
| Connexion | `POST /api/v1/auth/login`, `GET /auth/me` | Intégré |
| Dashboard | `GET /api/v1/analytics/dashboard` | Intégré côté code, PostgreSQL non vérifié |
| Nouvelle conversation | `POST /api/v1/chat` | Intégré ; retourne `service_unavailable` sans IA |
| Conversation | `GET /api/v1/conversations/{id}/messages`, `POST /api/v1/chat` | Intégré |
| Administration | `/api/v1/admin/users`, `/admin/agencies` | Intégré ADMIN uniquement |
| Power BI | `/api/v1/bi/status`, `/reports`, `/embed-config` | État `not_configured` attendu |

Les anciennes cartes de démonstration ne sont plus utilisées par le dashboard principal.
