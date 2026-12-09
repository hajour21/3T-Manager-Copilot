<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'application';

    public function up(): void
    {
        $schema = Schema::connection($this->connection);
        if (! $schema->hasColumn('users', 'agency_id')) {
            $schema->table('users', function (Blueprint $table): void {
                // agencies is on the read-only business connection; PostgreSQL cannot create a cross-database FK.
                $table->unsignedBigInteger('agency_id')->nullable()->after('role');
            });
        }
        if (! $schema->hasColumn('users', 'is_active')) {
            $schema->table('users', function (Blueprint $table): void {
                $table->boolean('is_active')->default(true)->after('agency_id');
            });
        }

        $constraintExists = DB::connection($this->connection)->selectOne(
            "SELECT 1 FROM pg_constraint WHERE conname = 'users_role_check' AND conrelid = 'users'::regclass"
        );
        if ($constraintExists === null) {
            DB::connection($this->connection)->statement(
                "ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('ADMIN', 'MANAGER'))"
            );
        }
    }

    public function down(): void
    {
        DB::connection($this->connection)->statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
        $schema = Schema::connection($this->connection);
        foreach (['agency_id', 'is_active'] as $column) {
            if ($schema->hasColumn('users', $column)) {
                $schema->table('users', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
