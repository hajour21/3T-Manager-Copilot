# Besoins non fonctionnels reconstruits

| ID | Exigence | Statut réel | Preuve / limite |
|---|---|---|---|
| BNF-001 | Lecture seule de la base métier | Vérifié | rôle `copilot_readonly`, transaction read-only |
| BNF-002 | Validation des entrées et outils | Vérifié | Pydantic, allow-lists, validators |
| BNF-003 | Confidentialité des informations nominatives | Partiel vérifié | sanitisation PII, mais couverture dépend des motifs détectés |
| BNF-004 | Isolation des comptes et rôles | Vérifié | Sanctum, `active`, `role`, scope agence |
| BNF-005 | Gestion des erreurs dépendances | Vérifié | health services, exceptions, statuts `service_unavailable` |
| BNF-006 | Maintenabilité par séparation des services | Vérifié | React/Laravel/FastAPI/PostgreSQL séparés |
| BNF-007 | Portabilité locale | Vérifié | Docker Compose et variables d'environnement |
| BNF-008 | Performance bornée | Partiel | timeout 30 s SQL, 60 s Ollama ; aucune SLA mesurée |
| BNF-009 | Traçabilité | Vérifié | request id, trace de pipeline, logs |
| BNF-010 | Exactitude numérique | Partiel | calculs déterministes ; benchmark complet non mesuré dans cet audit |
| BNF-011 | Haute disponibilité | Non vérifié | `restart: unless-stopped`, mais pas de cluster ni SLA |
