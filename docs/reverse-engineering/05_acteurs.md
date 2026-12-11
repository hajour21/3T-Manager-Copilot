# Acteurs

## Acteurs humains

| Acteur | Preuve | Capacités |
|---|---|---|
| Utilisateur authentifié actif | `User`, `auth:sanctum`, middleware `active` | conversations, questions, profil, analyses autorisées |
| ADMIN | enum `UserRole`, middleware `role:ADMIN` | capacités utilisateur + gestion utilisateurs/agences |

Le code ne permet pas d'affirmer un autre rôle métier nominal. Les libellés « manager » ou « administrateur » dans l'interface ne remplacent pas l'enum réel.

## Systèmes externes ou techniques

- navigateur React ;
- Laravel API ;
- FastAPI AI service ;
- Ollama local ;
- PostgreSQL application ;
- PostgreSQL métier ;
- Power BI, seulement si configuré.
