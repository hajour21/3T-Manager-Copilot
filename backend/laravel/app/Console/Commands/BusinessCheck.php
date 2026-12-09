<?php

namespace App\Console\Commands;

use App\Services\Business\BusinessDatabaseInspector;
use Illuminate\Console\Command;

final class BusinessCheck extends Command
{
    protected $signature = 'business:check';

    protected $description = 'Vérifie la connexion business et les volumes attendus en lecture seule';

    public function handle(BusinessDatabaseInspector $inspector): int
    {
        $status = $inspector->connectionStatus();
        if (! $status['ok']) {
            $this->error('Connexion business indisponible : '.$status['error']);

            return self::FAILURE;
        }

        $this->info('Connexion business OK : '.$status['database'].' ('.$status['server_version'].')');
        $this->table(['Contrôle', 'Résultat'], [
            ['tables publiques', (string) count($inspector->tables())],
            ['colonnes publiques', (string) count($inspector->columns())],
        ]);

        $schemaIssues = $inspector->schemaIssues();
        if ($schemaIssues !== []) {
            $this->error('Schéma inattendu : '.implode('; ', $schemaIssues));

            return self::FAILURE;
        }

        $expectedCounts = [
            'agencies' => 3,
            'clients' => 250,
            'fournisseurs' => 10,
            'hotels' => 30,
            'exchange_rates' => 1095,
            'bookings' => 1000,
        ];
        $rows = [];
        $failed = false;
        foreach ($expectedCounts as $table => $expected) {
            $observed = (int) $inspector->connection()->selectOne("SELECT COUNT(*) AS count FROM {$table}")->count;
            $failed = $failed || $observed !== $expected;
            $rows[] = [$table, $observed, $expected];
        }
        $this->table(['Table', 'Observé', 'Attendu'], $rows);

        if ($failed) {
            $this->error('Au moins un volume attendu est incorrect.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
