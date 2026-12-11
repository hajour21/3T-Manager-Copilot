"""Business conventions are owned by Laravel and PostgreSQL; no duplicate calculations live here."""

from app.database_catalog import database_catalog


def declared_rules() -> dict[str, str]:
    return {
        "owner": "laravel",
        "financial_calculation": "laravel_postgresql",
        "status": "reference_only",
        "database_catalog": database_catalog(),
        "scope_rule": "Toute question portant sur le catalogue métier doit être traitée ou clarifiée; les écritures et le SQL libre sont interdits.",
    }
