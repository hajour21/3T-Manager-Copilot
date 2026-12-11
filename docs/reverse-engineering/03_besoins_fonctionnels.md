# Besoins fonctionnels reconstruits

| ID | Besoin | Acteur | Statut | Référence |
|---|---|---|---|---|
| BF-001 | Se connecter par session Sanctum | Utilisateur | Vérifié | `AuthController`, `/auth/login` |
| BF-002 | Consulter son profil et modifier ses informations | Utilisateur | Vérifié | `/auth/me`, `/auth/profile` |
| BF-003 | Créer et gérer une conversation | Utilisateur | Vérifié | `ConversationController` |
| BF-004 | Envoyer une question métier | Utilisateur | Vérifié | `ChatController`, `/chat` |
| BF-005 | Compter et filtrer les réservations | Utilisateur | Vérifié | `BookingRepository`, `count_bookings` |
| BF-006 | Calculer CA et marge | Utilisateur | Vérifié | `FinancialService`, `get_revenue`, `get_margin` |
| BF-007 | Comparer deux périodes | Utilisateur | Vérifié | `comparePeriods`, `compare_periods` |
| BF-008 | Classer fournisseurs, hôtels et agences | Utilisateur | Vérifié | `AdvancedAnalyticsService`, registre outils |
| BF-009 | Analyser clients par pays et type sans données nominatives | Utilisateur | Vérifié | `customerBreakdown`, PII sanitizer |
| BF-010 | Analyser destinations, produits et prix | Utilisateur | Vérifié | `hotelDestinations`, `priceAnalysis` |
| BF-011 | Analyser annulations et tendances | Utilisateur | Vérifié | `CancellationService`, `financialTrends` |
| BF-012 | Convertir une devise à une date | Utilisateur | Vérifié | `CurrencyService`, `convert_currency` |
| BF-013 | Générer tableau et graphique | Utilisateur | Partiel | `VisualizationService`, frontend Recharts |
| BF-014 | Clarifier une demande insuffisamment précise | Utilisateur | Vérifié | `ClarificationService`, orchestrateur |
| BF-015 | Refuser les demandes SQL, nominatives ou hors périmètre | Utilisateur | Vérifié | fallback, validators, `QueryRejectedException` |
| BF-016 | Administrer les utilisateurs | ADMIN | Vérifié | `AdminUserController`, middleware `role:ADMIN` |
| BF-017 | Consulter la santé des dépendances | Système/ADMIN | Vérifié | endpoints health |
| BF-018 | Tracer les états d'exécution | Système | Vérifié | `include_trace`, logs, métadonnées |
