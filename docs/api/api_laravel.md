# API Laravel réelle

| Méthode | Route | Auth |
|---|---|---|
| GET | `/api/v1/health`, `/health/database`, `/health/dependencies`, `/capabilities` | publique |
| POST | `/api/v1/auth/login` | publique + CSRF |
| POST | `/api/v1/auth/logout` | Sanctum |
| GET | `/api/v1/auth/me` | Sanctum + active |
| PUT | `/api/v1/auth/profile`, `/auth/password` | Sanctum + active |
| POST/GET | `/api/v1/conversations` | Sanctum + active |
| GET/PATCH/DELETE | `/api/v1/conversations/{id}` | Sanctum + active |
| GET | `/api/v1/conversations/{id}/messages` | Sanctum + active |
| POST | `/api/v1/chat` | Sanctum + active + throttle |
| GET | `/api/v1/exchange-rates/convert` | Sanctum + active |
| GET | `/api/v1/bi/status`, `/bi/reports`, `/bi/embed-config` | Sanctum + active |
| GET/POST/PATCH | `/api/v1/admin/users`, `/admin/agencies`, `/admin/users/{id}` | ADMIN |

Endpoints internes : `GET /tools` et `POST /tools/{tool}/execute`, protégés par `internal.service` et throttle. FastAPI expose `/health`, `/internal/v1/tools` et `/internal/v1/chat`, protégés par token pour les deux derniers.
