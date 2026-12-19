<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PayrollTenantSchemaService
{
    private static array $checkedDatabases = [];

    public function __construct(protected PayrollDefaultsSeeder $seeder)
    {
    }

    /**
     * Ensure the active database connection has all upgraded payroll tables and seed defaults.
     */
    public function ensureUpgraded(bool $force = false, bool $seed = true): void
    {
        $connection = DB::getDefaultConnection();
        $database = (string) DB::connection($connection)->getDatabaseName();
        $cacheKey = 'payroll_schema_upgraded_v1_' . md5($connection . ':' . $database);

        if (!$force) {
            if (isset(self::$checkedDatabases[$cacheKey])) {
                return;
            }

            if (Cache::get($cacheKey) && Schema::hasTable('tds_tax_slabs') && Schema::hasColumn('payroll_runs', 'ctc_monthly')) {
                self::$checkedDatabases[$cacheKey] = true;
                return;
            }
        }

        if (
            $force
            || !Schema::hasTable('tds_tax_slabs')
            || !Schema::hasTable('professional_tax_slabs')
            || !Schema::hasColumn('payroll_runs', 'ctc_monthly')
            || !Schema::hasColumn('employee_salary', 'employer_epf')
            || !Schema::hasColumn('salary_components_list', 'contribution_type')
        ) {
            $migrationPaths = [
                database_path('migrations/2026_12_16_100000_create_base_payroll_tables_if_missing.php'),
                database_path('migrations/2026_12_16_100100_upgrade_payroll_module_tables.php'),
            ];

            foreach ($migrationPaths as $path) {
                $migration = require $path;
                $migration->up();
            }

            if ($seed) {
                $this->seeder->seed();
            }
        }

        self::$checkedDatabases[$cacheKey] = true;
        Cache::put($cacheKey, true, now()->addHours(12));
    }
}
