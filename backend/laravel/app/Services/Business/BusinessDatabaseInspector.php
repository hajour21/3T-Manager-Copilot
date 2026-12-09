<?php

namespace App\Services\Business;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Throwable;

final class BusinessDatabaseInspector
{
    public function connection(): Connection
    {
        return DB::connection('business');
    }

    /** @return array{ok: bool, database: string|null, server_version: string|null, error: string|null} */
    public function connectionStatus(): array
    {
        try {
            $connection = $this->connection();
            $connection->getPdo();
            $row = $connection->selectOne('SELECT current_database() AS database_name, version() AS server_version');

            return [
                'ok' => true,
                'database' => $row->database_name,
                'server_version' => strtok((string) $row->server_version, ' '),
                'error' => null,
            ];
        } catch (Throwable $exception) {
            return [
                'ok' => false,
                'database' => null,
                'server_version' => null,
                'error' => $exception::class,
            ];
        }
    }

    /** @return list<object> */
    public function tables(): array
    {
        return $this->connection()->select(<<<'SQL'
            SELECT table_name
            FROM information_schema.tables
            WHERE table_schema = 'public' AND table_type = 'BASE TABLE'
            ORDER BY table_name
            SQL);
    }

    /** @return list<object> */
    public function columns(): array
    {
        return $this->connection()->select(<<<'SQL'
            SELECT table_name, ordinal_position, column_name, data_type,
                   udt_name, is_nullable, character_maximum_length,
                   numeric_precision, numeric_scale
            FROM information_schema.columns
            WHERE table_schema = 'public'
            ORDER BY table_name, ordinal_position
            SQL);
    }

    /** @return list<object> */
    public function constraints(): array
    {
        return $this->connection()->select(<<<'SQL'
            SELECT tc.table_name, tc.constraint_name, tc.constraint_type,
                   kcu.column_name, kcu.ordinal_position,
                   ccu.table_name AS referenced_table,
                   ccu.column_name AS referenced_column
            FROM information_schema.table_constraints tc
            LEFT JOIN information_schema.key_column_usage kcu
              ON kcu.constraint_schema = tc.constraint_schema
             AND kcu.constraint_name = tc.constraint_name
             AND kcu.table_name = tc.table_name
            LEFT JOIN information_schema.constraint_column_usage ccu
              ON ccu.constraint_schema = tc.constraint_schema
             AND ccu.constraint_name = tc.constraint_name
            WHERE tc.table_schema = 'public'
            ORDER BY tc.table_name, tc.constraint_name, kcu.ordinal_position
            SQL);
    }

    /** @return list<object> */
    public function indexes(): array
    {
        return $this->connection()->select(<<<'SQL'
            SELECT tablename AS table_name, indexname AS index_name, indexdef
            FROM pg_catalog.pg_indexes
            WHERE schemaname = 'public'
            ORDER BY tablename, indexname
        SQL);
    }

    /** @return list<string> */
    public function schemaIssues(): array
    {
        $expectedTables = ['agencies', 'bookings', 'clients', 'exchange_rates', 'fournisseurs', 'hotels'];
        $actualTables = array_map(fn (object $row): string => $row->table_name, $this->tables());
        $issues = [];

        foreach (array_diff($expectedTables, $actualTables) as $table) {
            $issues[] = "table manquante: {$table}";
        }
        foreach (array_diff($actualTables, $expectedTables) as $table) {
            $issues[] = "table inattendue: {$table}";
        }

        $expectedColumns = [
            'agencies' => ['id', 'nom', 'segment', 'ville'],
            'clients' => ['id', 'type', 'pays'],
            'fournisseurs' => ['id', 'nom', 'type', 'pays'],
            'hotels' => ['id', 'nom', 'ville', 'etoiles', 'fournisseur_id'],
            'exchange_rates' => ['date_taux', 'devise', 'taux_tnd'],
            'bookings' => ['id', 'date_creation', 'date_service', 'produit', 'statut', 'canal', 'agence_id', 'client_id', 'fournisseur_id', 'prix_net', 'prix_vente', 'devise', 'hotel_id'],
        ];
        $actualColumns = [];
        foreach ($this->columns() as $column) {
            $actualColumns[$column->table_name][] = $column->column_name;
        }

        foreach ($expectedColumns as $table => $columns) {
            $actual = $actualColumns[$table] ?? [];
            if ($table === 'hotels' && in_array('étoiles', $actual, true)) {
                $columns[array_search('etoiles', $columns, true)] = 'étoiles';
            }
            foreach (array_diff($columns, $actual) as $column) {
                $issues[] = "colonne manquante: {$table}.{$column}";
            }
            foreach (array_diff($actual, $columns) as $column) {
                $issues[] = "colonne inattendue: {$table}.{$column}";
            }
        }

        if (count($actualColumns['agencies'] ?? []) + count($actualColumns['clients'] ?? []) + count($actualColumns['fournisseurs'] ?? []) + count($actualColumns['hotels'] ?? []) + count($actualColumns['exchange_rates'] ?? []) + count($actualColumns['bookings'] ?? []) !== 32) {
            $issues[] = 'nombre total de colonnes différent de 32';
        }

        $constraints = $this->constraints();
        $compositeRateKey = collect($constraints)
            ->where('table_name', 'exchange_rates')
            ->whereIn('constraint_type', ['PRIMARY KEY', 'UNIQUE'])
            ->groupBy('constraint_name')
            ->contains(fn ($rows): bool => collect($rows)->pluck('column_name')->sort()->values()->all() === ['date_taux', 'devise']);
        if (! $compositeRateKey) {
            $issues[] = 'clé composite absente: exchange_rates(date_taux, devise)';
        }

        $hotelSupplierKey = collect($constraints)->contains(fn (object $row): bool => $row->table_name === 'hotels'
            && $row->column_name === 'fournisseur_id'
            && $row->constraint_type === 'FOREIGN KEY'
            && $row->referenced_table === 'fournisseurs'
            && $row->referenced_column === 'id'
        );
        if (! $hotelSupplierKey) {
            $issues[] = 'clé étrangère absente: hotels.fournisseur_id -> fournisseurs.id';
        }

        $bookingRateColumns = collect($constraints)
            ->where('table_name', 'bookings')
            ->where('constraint_type', 'FOREIGN KEY')
            ->groupBy('constraint_name')
            ->map(fn ($rows): array => collect($rows)->pluck('column_name')->sort()->values()->all());
        if (! $bookingRateColumns->contains(fn (array $columns): bool => $columns === ['date_creation', 'devise'])) {
            $issues[] = 'clé étrangère absente: bookings(date_creation, devise) -> exchange_rates';
        }

        return $issues;
    }
}
