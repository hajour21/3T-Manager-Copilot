<?php

namespace App\Console\Commands;

use App\Services\Business\BusinessDatabaseInspector;
use Illuminate\Console\Command;

final class BusinessSchema extends Command
{
    protected $signature = 'business:schema';

    protected $description = 'Inspecte le schéma business via information_schema et pg_catalog';

    public function handle(BusinessDatabaseInspector $inspector): int
    {
        $status = $inspector->connectionStatus();
        if (! $status['ok']) {
            $this->error('Connexion business indisponible : '.$status['error']);

            return self::FAILURE;
        }

        $this->info('Tables');
        $this->table(['table_name'], array_map(fn (object $row): array => [$row->table_name], $inspector->tables()));
        $this->info('Colonnes');
        $this->table(
            ['table', 'position', 'colonne', 'type', 'nullable', 'precision', 'scale'],
            array_map(fn (object $row): array => [
                $row->table_name, $row->ordinal_position, $row->column_name,
                $row->data_type.'/'.$row->udt_name, $row->is_nullable,
                $row->numeric_precision, $row->numeric_scale,
            ], $inspector->columns()),
        );
        $this->info('Contraintes');
        $this->table(['table', 'nom', 'type', 'colonne'], array_map(fn (object $row): array => [
            $row->table_name, $row->constraint_name, $row->constraint_type, $row->column_name,
        ], $inspector->constraints()));
        $this->info('Index');
        $this->table(['table', 'nom', 'définition'], array_map(fn (object $row): array => [
            $row->table_name, $row->index_name, $row->indexdef,
        ], $inspector->indexes()));

        return self::SUCCESS;
    }
}
