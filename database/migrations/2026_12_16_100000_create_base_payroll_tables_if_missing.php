<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ensure base payroll tables exist on fresh or test databases.
     * Existing tenant databases already have these tables and are skipped safely.
     */
    public function up(): void
    {
        if (!Schema::hasTable('salary_components_list')) {
            Schema::create('salary_components_list', function (Blueprint $table) {
                $table->id();
                $table->string('component_name', 255);
                $table->string('type', 30)->default('earning');
                $table->string('calculation_type', 30)->default('fixed');
                $table->string('percentage_of', 50)->nullable();
                $table->integer('display_order')->nullable()->default(1);
                $table->boolean('is_taxable')->default(true);
                $table->boolean('is_pf_applicable')->default(false);
                $table->boolean('is_esi_applicable')->default(false);
                $table->boolean('active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('salary_structures')) {
            Schema::create('salary_structures', function (Blueprint $table) {
                $table->id();
                $table->string('structure_name', 100);
                $table->string('description', 255)->nullable();
                $table->boolean('is_active')->nullable()->default(true);
                $table->unsignedBigInteger('created_by')->default(0);
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('salary_structure_components')) {
            Schema::create('salary_structure_components', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('salary_structure_id')->index();
                $table->unsignedBigInteger('component_id')->default(0);
                $table->decimal('amount', 12, 2)->nullable()->default(0.00);
                $table->integer('display_order')->nullable()->default(1);
                $table->boolean('is_active')->nullable()->default(true);
                $table->unsignedBigInteger('created_by')->default(0);
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('employee_salary')) {
            Schema::create('employee_salary', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id')->index();
                $table->unsignedBigInteger('salary_structure_id')->nullable()->index();
                $table->date('effective_from');
                $table->decimal('ctc_monthly', 12, 2);
                $table->decimal('ctc_annual', 12, 2);
                $table->decimal('gross_salary', 12, 2)->default(0.00);
                $table->string('component_name', 100)->nullable();
                $table->decimal('amount', 12, 2)->nullable();
                $table->boolean('pf_applicable')->nullable()->default(true);
                $table->boolean('esi_applicable')->nullable()->default(false);
                $table->boolean('pt_applicable')->nullable()->default(false);
                $table->boolean('tds_applicable')->nullable()->default(false);
                $table->string('status', 20)->nullable()->default('active');
                $table->unsignedBigInteger('created_by')->default(0);
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('employee_salary_components')) {
            Schema::create('employee_salary_components', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id')->index();
                $table->string('component_name', 255);
                $table->decimal('component_amount', 12, 2)->default(0.00);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payroll_periods')) {
            Schema::create('payroll_periods', function (Blueprint $table) {
                $table->id();
                $table->tinyInteger('payroll_month');
                $table->smallInteger('payroll_year');
                $table->date('period_start');
                $table->date('period_end');
                $table->string('status', 20)->nullable()->default('draft');
                $table->unsignedBigInteger('created_by')->default(0);
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payroll_runs')) {
            Schema::create('payroll_runs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('payroll_period_id')->index();
                $table->unsignedBigInteger('employee_id')->index();
                $table->decimal('working_days', 5, 2)->nullable()->default(0.00);
                $table->decimal('present_days', 5, 2)->nullable()->default(0.00);
                $table->decimal('paid_days', 5, 2)->nullable()->default(0.00);
                $table->decimal('lop_days', 5, 2)->nullable()->default(0.00);
                $table->decimal('gross_earnings', 12, 2)->nullable()->default(0.00);
                $table->decimal('total_deductions', 12, 2)->nullable()->default(0.00);
                $table->decimal('net_salary', 12, 2)->nullable()->default(0.00);
                $table->decimal('payable_salary', 12, 2)->nullable()->default(0.00);
                $table->string('status', 20)->nullable()->default('draft');
                $table->longText('remarks')->nullable();
                $table->unsignedBigInteger('created_by')->default(0);
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payroll_run_components')) {
            Schema::create('payroll_run_components', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('payroll_run_id')->index();
                $table->unsignedBigInteger('component_id')->index();
                $table->decimal('amount', 12, 2)->nullable()->default(0.00);
                $table->string('formula_remark', 255)->nullable();
                $table->unsignedBigInteger('created_by')->default(0);
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payroll_payments')) {
            Schema::create('payroll_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('payroll_run_id')->index();
                $table->date('payment_date')->nullable();
                $table->string('payment_mode', 30)->nullable()->default('bank_transfer');
                $table->string('utr_number', 100)->nullable();
                $table->decimal('amount_paid', 12, 2)->nullable();
                $table->string('payment_status', 20)->nullable()->default('pending');
                $table->unsignedBigInteger('created_by')->default(0);
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('salary_slip_templates')) {
            Schema::create('salary_slip_templates', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->longText('html_content');
                $table->boolean('is_default')->default(false);
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Base tables are preserved on rollback to prevent accidental data loss.
    }
};
