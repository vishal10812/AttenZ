<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->upgradeSalaryComponentsList();
        $this->upgradeSalaryStructureComponents();
        $this->upgradeEmployeeSalary();
        $this->upgradeEmployeeSalaryComponents();
        $this->upgradePayrollPeriods();
        $this->upgradePayrollRuns();
        $this->upgradePayrollRunComponents();
        $this->createTdsTaxSlabsTable();
        $this->createProfessionalTaxSlabsTable();
        $this->createEmployeeTaxDeclarationsTable();
        $this->createPayrollAuditLogsTable();
        $this->backfillExistingData();
    }

    private function upgradeSalaryComponentsList(): void
    {
        if (!Schema::hasTable('salary_components_list')) {
            return;
        }

        // Allow 'employer_contribution' and 'balancing' / 'statutory' on MySQL enums safely.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `salary_components_list` MODIFY `type` VARCHAR(40) NOT NULL DEFAULT 'earning'");
            DB::statement("ALTER TABLE `salary_components_list` MODIFY `calculation_type` VARCHAR(40) NOT NULL DEFAULT 'fixed'");
        }

        Schema::table('salary_components_list', function (Blueprint $table) {
            if (!Schema::hasColumn('salary_components_list', 'contribution_type')) {
                $table->string('contribution_type', 40)
                    ->default('earning')
                    ->after('type');
            }
            if (!Schema::hasColumn('salary_components_list', 'included_in_ctc')) {
                $table->boolean('included_in_ctc')
                    ->default(true)
                    ->after('contribution_type');
            }
            if (!Schema::hasColumn('salary_components_list', 'deduct_from_net_salary')) {
                $table->boolean('deduct_from_net_salary')
                    ->default(false)
                    ->after('included_in_ctc');
            }
            if (!Schema::hasColumn('salary_components_list', 'calculation_basis')) {
                $table->string('calculation_basis', 50)
                    ->nullable()
                    ->after('calculation_type');
            }
            if (!Schema::hasColumn('salary_components_list', 'default_value')) {
                $table->decimal('default_value', 12, 4)
                    ->default(0)
                    ->after('percentage_of');
            }
        });
    }

    private function upgradeSalaryStructureComponents(): void
    {
        if (!Schema::hasTable('salary_structure_components')) {
            return;
        }

        Schema::table('salary_structure_components', function (Blueprint $table) {
            if (!Schema::hasColumn('salary_structure_components', 'calculation_type')) {
                $table->string('calculation_type', 40)
                    ->default('fixed')
                    ->after('component_id');
            }
            if (!Schema::hasColumn('salary_structure_components', 'percentage_of')) {
                $table->string('percentage_of', 50)
                    ->nullable()
                    ->after('calculation_type');
            }
            if (!Schema::hasColumn('salary_structure_components', 'percentage_value')) {
                $table->decimal('percentage_value', 10, 4)
                    ->nullable()
                    ->after('percentage_of');
            }
        });
    }

    private function upgradeEmployeeSalary(): void
    {
        if (!Schema::hasTable('employee_salary')) {
            return;
        }

        Schema::table('employee_salary', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_salary', 'employer_epf')) {
                $table->decimal('employer_epf', 12, 2)->default(0)->after('gross_salary');
            }
            if (!Schema::hasColumn('employee_salary', 'employer_esi')) {
                $table->decimal('employer_esi', 12, 2)->default(0)->after('employer_epf');
            }
            if (!Schema::hasColumn('employee_salary', 'employer_contributions_total')) {
                $table->decimal('employer_contributions_total', 12, 2)->default(0)->after('employer_esi');
            }
            if (!Schema::hasColumn('employee_salary', 'total_deductions')) {
                $table->decimal('total_deductions', 12, 2)->default(0)->after('employer_contributions_total');
            }
            if (!Schema::hasColumn('employee_salary', 'net_take_home')) {
                $table->decimal('net_take_home', 12, 2)->default(0)->after('total_deductions');
            }
            if (!Schema::hasColumn('employee_salary', 'tax_regime')) {
                $table->string('tax_regime', 20)->default('new')->after('tds_applicable');
            }
            if (!Schema::hasColumn('employee_salary', 'pt_state')) {
                $table->string('pt_state', 100)->nullable()->after('pt_applicable');
            }
            if (!Schema::hasColumn('employee_salary', 'ctc_reconciled')) {
                $table->boolean('ctc_reconciled')->default(true)->after('status');
            }
        });
    }

    private function upgradeEmployeeSalaryComponents(): void
    {
        if (!Schema::hasTable('employee_salary_components')) {
            return;
        }

        Schema::table('employee_salary_components', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_salary_components', 'employee_salary_id')) {
                $table->unsignedBigInteger('employee_salary_id')->nullable()->after('id')->index();
            }
            if (!Schema::hasColumn('employee_salary_components', 'component_id')) {
                $table->unsignedBigInteger('component_id')->nullable()->after('employee_id')->index();
            }
            if (!Schema::hasColumn('employee_salary_components', 'component_type')) {
                $table->string('component_type', 40)->default('earning')->after('component_name');
            }
            if (!Schema::hasColumn('employee_salary_components', 'formula_remark')) {
                $table->string('formula_remark', 255)->nullable()->after('component_amount');
            }
        });
    }

    private function upgradePayrollPeriods(): void
    {
        if (!Schema::hasTable('payroll_periods')) {
            return;
        }

        Schema::table('payroll_periods', function (Blueprint $table) {
            if (!Schema::hasColumn('payroll_periods', 'processed_by')) {
                $table->unsignedBigInteger('processed_by')->nullable()->after('status');
            }
            if (!Schema::hasColumn('payroll_periods', 'processed_at')) {
                $table->timestamp('processed_at')->nullable()->after('processed_by');
            }
            if (!Schema::hasColumn('payroll_periods', 'payroll_days_policy')) {
                $table->string('payroll_days_policy', 40)->default('calendar_days')->after('processed_at');
            }
        });
    }

    private function upgradePayrollRuns(): void
    {
        if (!Schema::hasTable('payroll_runs')) {
            return;
        }

        Schema::table('payroll_runs', function (Blueprint $table) {
            if (!Schema::hasColumn('payroll_runs', 'employee_salary_id')) {
                $table->unsignedBigInteger('employee_salary_id')->nullable()->after('employee_id')->index();
            }
            if (!Schema::hasColumn('payroll_runs', 'paid_leave_days')) {
                $table->decimal('paid_leave_days', 5, 2)->default(0)->after('present_days');
            }
            if (!Schema::hasColumn('payroll_runs', 'unpaid_leave_days')) {
                $table->decimal('unpaid_leave_days', 5, 2)->default(0)->after('paid_leave_days');
            }
            if (!Schema::hasColumn('payroll_runs', 'weekly_off_days')) {
                $table->decimal('weekly_off_days', 5, 2)->default(0)->after('unpaid_leave_days');
            }
            if (!Schema::hasColumn('payroll_runs', 'holiday_days')) {
                $table->decimal('holiday_days', 5, 2)->default(0)->after('weekly_off_days');
            }
            if (!Schema::hasColumn('payroll_runs', 'ctc_monthly')) {
                $table->decimal('ctc_monthly', 12, 2)->default(0)->after('lop_days');
            }
            if (!Schema::hasColumn('payroll_runs', 'employer_epf')) {
                $table->decimal('employer_epf', 12, 2)->default(0)->after('gross_earnings');
            }
            if (!Schema::hasColumn('payroll_runs', 'employer_esi')) {
                $table->decimal('employer_esi', 12, 2)->default(0)->after('employer_epf');
            }
            if (!Schema::hasColumn('payroll_runs', 'employer_contributions_total')) {
                $table->decimal('employer_contributions_total', 12, 2)->default(0)->after('employer_esi');
            }
            if (!Schema::hasColumn('payroll_runs', 'ctc_reconciled')) {
                $table->boolean('ctc_reconciled')->default(true)->after('payable_salary');
            }
            if (!Schema::hasColumn('payroll_runs', 'calculation_snapshot')) {
                $table->longText('calculation_snapshot')->nullable()->after('remarks');
            }
        });
    }

    private function upgradePayrollRunComponents(): void
    {
        if (!Schema::hasTable('payroll_run_components')) {
            return;
        }

        Schema::table('payroll_run_components', function (Blueprint $table) {
            if (!Schema::hasColumn('payroll_run_components', 'component_type')) {
                $table->string('component_type', 40)->default('earning')->after('component_id');
            }
            if (!Schema::hasColumn('payroll_run_components', 'monthly_amount')) {
                $table->decimal('monthly_amount', 12, 2)->default(0)->after('component_type');
            }
        });
    }

    private function createTdsTaxSlabsTable(): void
    {
        if (Schema::hasTable('tds_tax_slabs')) {
            return;
        }

        Schema::create('tds_tax_slabs', function (Blueprint $table) {
            $table->id();
            $table->string('financial_year', 20)->index();
            $table->string('tax_regime', 20)->default('new')->index();
            $table->decimal('standard_deduction', 12, 2)->default(75000.00);
            $table->decimal('min_income', 14, 2)->default(0.00);
            $table->decimal('max_income', 14, 2)->nullable();
            $table->decimal('tax_rate', 6, 2)->default(0.00);
            $table->decimal('cess_percent', 5, 2)->default(4.00);
            $table->integer('display_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    private function createProfessionalTaxSlabsTable(): void
    {
        if (Schema::hasTable('professional_tax_slabs')) {
            return;
        }

        Schema::create('professional_tax_slabs', function (Blueprint $table) {
            $table->id();
            $table->string('state', 100)->index();
            $table->decimal('min_salary', 12, 2)->default(0.00);
            $table->decimal('max_salary', 12, 2)->nullable();
            $table->decimal('tax_amount', 10, 2)->default(0.00);
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    private function createEmployeeTaxDeclarationsTable(): void
    {
        if (Schema::hasTable('employee_tax_declarations')) {
            return;
        }

        Schema::create('employee_tax_declarations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->index();
            $table->string('financial_year', 20)->index();
            $table->string('tax_regime', 20)->default('new');
            $table->decimal('previous_employer_income', 14, 2)->default(0.00);
            $table->decimal('previous_tds_deducted', 12, 2)->default(0.00);
            $table->decimal('declared_investments', 14, 2)->default(0.00);
            $table->decimal('approved_investments', 14, 2)->default(0.00);
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    private function createPayrollAuditLogsTable(): void
    {
        if (Schema::hasTable('payroll_audit_logs')) {
            return;
        }

        Schema::create('payroll_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type', 60)->index();
            $table->unsignedBigInteger('entity_id')->index();
            $table->string('action', 60);
            $table->longText('old_values')->nullable();
            $table->longText('new_values')->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('performed_by')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    private function backfillExistingData(): void
    {
        if (Schema::hasTable('salary_components_list')) {
            $components = DB::table('salary_components_list')->get();
            foreach ($components as $component) {
                $name = strtolower(trim((string) $component->component_name));
                $type = strtolower((string) $component->type);

                $contributionType = match (true) {
                    $type === 'employer_contribution' || str_contains($name, 'employer') => 'employer_contribution',
                    $type === 'deduction' => 'employee_deduction',
                    default => 'earning',
                };

                $includedInCtc = $contributionType !== 'employee_deduction';
                $deductFromNet = $contributionType === 'employee_deduction';

                DB::table('salary_components_list')
                    ->where('id', $component->id)
                    ->update([
                        'contribution_type' => $contributionType,
                        'included_in_ctc' => $includedInCtc ? 1 : 0,
                        'deduct_from_net_salary' => $deductFromNet ? 1 : 0,
                    ]);
            }
        }

        if (Schema::hasTable('employee_salary_components') && Schema::hasTable('employee_salary')) {
            $rows = DB::table('employee_salary_components')->get();
            $masterMap = Schema::hasTable('salary_components_list')
                ? DB::table('salary_components_list')->get()->keyBy(function ($item) {
                    return strtolower(trim((string) $item->component_name));
                })
                : collect();

            foreach ($rows as $row) {
                $updates = [];

                if (empty($row->employee_salary_id)) {
                    $latestSalaryId = DB::table('employee_salary')
                        ->where('employee_id', $row->employee_id)
                        ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
                        ->orderByDesc('effective_from')
                        ->orderByDesc('id')
                        ->value('id');

                    if ($latestSalaryId) {
                        $updates['employee_salary_id'] = $latestSalaryId;
                    }
                }

                if (empty($row->component_id)) {
                    $matched = $masterMap->get(strtolower(trim((string) $row->component_name)));
                    if ($matched) {
                        $updates['component_id'] = $matched->id;
                        $updates['component_type'] = $matched->contribution_type ?? ($matched->type === 'deduction' ? 'employee_deduction' : 'earning');
                    }
                }

                if (!empty($updates)) {
                    DB::table('employee_salary_components')
                        ->where('id', $row->id)
                        ->update($updates);
                }
            }
        }

        if (Schema::hasTable('payroll_run_components') && Schema::hasTable('salary_components_list')) {
            $runComponents = DB::table('payroll_run_components')->get();
            $masterById = DB::table('salary_components_list')->get()->keyBy('id');

            foreach ($runComponents as $row) {
                $master = $masterById->get($row->component_id);
                if (!$master) {
                    continue;
                }

                $updates = [];
                if (empty($row->component_type) || $row->component_type === 'earning') {
                    $updates['component_type'] = $master->contribution_type
                        ?? ($master->type === 'deduction' ? 'employee_deduction' : 'earning');
                }
                if ((float) $row->monthly_amount === 0.0 && (float) $row->amount > 0) {
                    $updates['monthly_amount'] = $row->amount;
                }

                if (!empty($updates)) {
                    DB::table('payroll_run_components')
                        ->where('id', $row->id)
                        ->update($updates);
                }
            }
        }
    }

    public function down(): void
    {
        // Non-destructive upgrade: existing tenant columns and data are preserved.
    }
};
