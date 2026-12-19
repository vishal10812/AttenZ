<?php

namespace App\Console\Commands;

use App\Services\PayrollTenantSchemaService;
use App\Services\TenantService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class MigratePayrollTenants extends Command
{
    protected $signature = 'payroll:migrate-tenants
        {--database=* : Specific tenant database name(s) on the default MySQL host}
        {--client= : Tenant client code resolved via TenantService}
        {--seed : Seed default payroll components, TDS slabs, PT slabs, and settings}';

    protected $description = 'Run payroll schema upgrades safely against one or more tenant databases';

    public function handle(TenantService $tenantService, PayrollTenantSchemaService $schemaService): int
    {
        $databases = $this->option('database');
        $clientCode = $this->option('client');
        $shouldSeed = (bool) $this->option('seed');

        if ($clientCode) {
            $tenantService->setTenant($clientCode);
            $schemaService->ensureUpgraded(true, $shouldSeed);
            $this->info("Payroll schema upgraded for tenant client [{$clientCode}].");
            return self::SUCCESS;
        }

        if (empty($databases)) {
            $this->error('Provide --database=<db_name> or --client=<client_code>.');
            return self::FAILURE;
        }

        $baseMysql = config('database.connections.mysql');

        foreach ($databases as $dbName) {
            Config::set('database.connections.tenant', array_merge($baseMysql, [
                'database' => $dbName,
            ]));
            DB::purge('tenant');
            DB::reconnect('tenant');
            DB::setDefaultConnection('tenant');

            $schemaService->ensureUpgraded(true, $shouldSeed);
            $this->info("Payroll schema upgraded for database [{$dbName}].");
        }

        return self::SUCCESS;
    }
}
