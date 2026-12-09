<?php

namespace App\Console\Commands;

use App\Services\Business\BusinessDatabaseInspector;
use App\Services\Business\BusinessDataValidator;
use Illuminate\Console\Command;

final class BusinessValidate extends Command
{
    protected $signature = 'business:validate';

    protected $description = 'Exécute les contrôles de qualité business sans modifier les données';

    public function handle(BusinessDatabaseInspector $inspector, BusinessDataValidator $validator): int
    {
        $status = $inspector->connectionStatus();
        if (! $status['ok']) {
            $this->error('Connexion business indisponible : '.$status['error']);

            return self::FAILURE;
        }

        $results = $validator->run();
        $this->table(['Contrôle', 'Violations', 'Critique', 'Détail'], array_map(
            fn (array $result): array => [$result['name'], $result['violations'], $result['critical'] ? 'oui' : 'non', $result['detail']],
            $results,
        ));

        $criticalFailures = array_filter($results, fn (array $result): bool => $result['critical'] && $result['violations'] > 0);
        if ($criticalFailures !== []) {
            $this->error(count($criticalFailures).' contrôle(s) critique(s) en échec.');

            return self::FAILURE;
        }

        $this->info('Contrôles critiques réussis.');

        return self::SUCCESS;
    }
}
