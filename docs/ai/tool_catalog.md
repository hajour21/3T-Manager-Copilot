# Catalogue des outils

Les outils déclarés par Laravel couvrent :

`count_bookings`, `aggregate_bookings`, `compare_periods`, `get_revenue`, `get_margin`, `rank_suppliers`, `rank_hotels`, `compare_agencies`, `list_agencies`, `count_agencies`, `get_cancellation_rate`, `get_booking_trends`, `resolve_entity`, `convert_currency`, `generate_visualization`, `financial_ranking`, `count_clients`, `count_suppliers`, `count_hotels`, `customer_breakdown`, `hotel_destinations`, `financial_trends`, `cancellation_breakdown`, `price_analysis`.

Le catalogue FastAPI expose une liste proche mais pas strictement identique. Les outils finissent par `ToolRegistryService::execute`, qui applique les validations, le scope et les services métier. Les données sources sont PostgreSQL métier, sauf auth/conversations qui utilisent PostgreSQL application.
