<?php

namespace App\Security;

use Closure;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;

final class BusinessReadOnlyTransaction
{
    public function run(Closure $operation): mixed
    {
        return DB::connection('business')->transaction(function (Connection $connection) use ($operation): mixed {
            $connection->statement('SET TRANSACTION READ ONLY');
            $connection->statement(sprintf(
                'SET LOCAL statement_timeout = %d',
                max(1, (int) config('3t.sql_statement_timeout_ms')),
            ));
            $connection->statement(sprintf(
                'SET LOCAL lock_timeout = %d',
                max(1, (int) config('3t.sql_lock_timeout_ms')),
            ));

            return $operation($connection);
        });
    }
}
