"""Catalogue métier vérifié contre PostgreSQL.

Ce catalogue décrit uniquement les tables métier en lecture seule. Les tables
techniques Laravel de la même base ne sont jamais exposées à l'agent.
"""


def database_catalog() -> dict:
    return {
        "database": "3t_manager_copilot",
        "mode": "read_only",
        "business_tables": {
            "agencies": ["id", "nom", "segment", "ville"],
            "clients": ["id", "type", "pays"],
            "fournisseurs": ["id", "nom", "type", "pays"],
            "hotels": ["id", "nom", "ville", "etoiles", "fournisseur_id"],
            "exchange_rates": ["date_taux", "devise", "taux_tnd"],
            "bookings": [
                "id", "date_creation", "date_service", "produit", "statut",
                "canal", "agence_id", "client_id", "fournisseur_id",
                "prix_net", "prix_vente", "devise", "hotel_id",
            ],
        },
        "relationships": [
            "bookings.agence_id -> agencies.id",
            "bookings.client_id -> clients.id",
            "bookings.fournisseur_id -> fournisseurs.id",
            "bookings.hotel_id -> hotels.id",
            "hotels.fournisseur_id -> fournisseurs.id",
            "exchange_rates(date_taux, devise) -> bookings(date_creation, devise)",
        ],
        "supported_question_families": [
            "reservations, produits, statuts et canaux",
            "comparaison de périodes et tendances temporelles",
            "chiffre d'affaires, coûts, marges et ratios",
            "classements et comparaisons fournisseurs, agences et hôtels",
            "clients agrégés par pays et type, sans données nominatives",
            "destinations hôtelières issues de hotels.ville",
            "annulations par canal ou fournisseur",
            "conversion EUR/USD/TND avec date et taux du même jour",
            "questions de suivi utilisant le contexte de conversation",
        ],
        "unsupported_or_restricted": [
            "écriture, suppression ou modification des données métier",
            "SQL libre ou accès aux tables techniques d'authentification",
            "données nominatives client absentes du schéma métier",
            "destinations déduites pour les vols et transferts",
        ],
    }
