<?php

namespace Tests\Feature;

use App\Exports\PayrollRegisterExport;
use App\Http\Controllers\Api\SalarySlipApiController;
use App\Models\Branch;
use App\Models\EmployeeSalary;
use App\Models\EmployeeTaxDeclaration;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\PayrollAuditLog;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunComponent;
use App\Models\SalaryComponentsList;
use App\Models\SalarySlipTemplate;
use App\Models\SalaryStructure;
use App\Models\SalaryStructureComponent;
use App\Models\User;
use App\Models\WorkingDayMinHour;
use App\Services\PayrollCalculationService;
use App\Services\PayrollDefaultsSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PayrollCalculationTest extends TestCase
{
    protected PayrollCalculationService $calculator;
    protected User $admin;
    protected User $employee;

    protected function setUp(): void
    {
        parent::setUp();

        $mysqlConfig = config('database.connections.mysql');
        $testDb = 'attenz_payroll_test';

        $pdo = new \PDO(
            "mysql:host={$mysqlConfig['host']};port={$mysqlConfig['port']}",
            $mysqlConfig['username'],
            $mysqlConfig['password']
        );
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$testDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        Config::set('database.default', 'mysql');
        Config::set('database.connections.mysql.database', $testDb);
        DB::purge('mysql');
        DB::reconnect('mysql');

        $this->dropPayrollTestTables();
        $this->createSupportingTables();

        (require database_path('migrations/2026_12_16_100000_create_base_payroll_tables_if_missing.php'))->up();
        (require database_path('migrations/2026_12_16_100100_upgrade_payroll_module_tables.php'))->up();
        app(PayrollDefaultsSeeder::class)->seed();

        $this->calculator = app(PayrollCalculationService::class);

        $branch = Branch::create([
            'branch_name' => 'Mumbai HQ',
            'state' => 'Maharashtra',
            'country' => 'India',
            'status' => 'Active',
        ]);

        $this->admin = User::create([
            'name' => 'HR Admin',
            'email' => 'admin@attenz.test',
            'personal_mobile' => '9999999991',
            'offical_mobile' => '9999999991',
            'roles' => ['admin'],
            'status' => 'active',
            'manager_id' => 0,
            'branch_id' => $branch->id,
            'password' => bcrypt('password'),
        ]);

        $this->employee = User::create([
            'name' => 'Test Employee',
            'email' => 'emp@attenz.test',
            'personal_mobile' => '9999999992',
            'offical_mobile' => '9999999992',
            'roles' => ['employee'],
            'status' => 'active',
            'manager_id' => $this->admin->id,
            'branch_id' => $branch->id,
            'password' => bcrypt('password'),
        ]);

        foreach ([
            'Monday' => 9,
            'Tuesday' => 9,
            'Wednesday' => 9,
            'Thursday' => 9,
            'Friday' => 9,
            'Saturday' => 8,
            'Sunday' => 0,
        ] as $day => $hours) {
            WorkingDayMinHour::create([
                'day' => $day,
                'minimum_hours' => $hours,
            ]);
        }
    }

    public function test_01_and_02_monthly_ctc_50000_and_annual_ctc_600000_reconciliation(): void
    {
        $result = $this->calculator->calculateFromMonthlyCtc([
            'monthly_ctc' => 50000,
            'employee_id' => $this->employee->id,
            'pf_applicable' => true,
            'esi_applicable' => false,
            'pt_applicable' => true,
            'tds_applicable' => false,
        ]);

        $this->assertTrue($result['ctc_reconciled']);
        $this->assertEquals(50000.00, $result['monthly_ctc']);
        $this->assertEquals(600000.00, $result['annual_ctc']);
        $this->assertEquals(20000.00, $result['basic_salary']); // 40% of 50,000
        $this->assertEquals(8000.00, $result['hra']);           // 40% of 20,000
        $this->assertEquals(1800.00, $result['employer_epf']);  // 12% of capped 15,000
        $this->assertEquals(48200.00, $result['gross_earnings']);
        $this->assertEquals(20200.00, $result['special_allowance']); // 48,200 - 20,000 - 8,000
        $this->assertEquals(
            50000.00,
            round($result['gross_earnings'] + $result['employer_contributions_total'], 2)
        );
        // Employee deductions: 1800 EPF + 200 PT (Maharashtra)
        $this->assertEquals(2000.00, $result['total_deductions']);
        $this->assertEquals(46200.00, $result['net_take_home']);
    }

    public function test_03_and_04_pf_applicable_vs_not_applicable(): void
    {
        $withPf = $this->calculator->calculateFromMonthlyCtc([
            'monthly_ctc' => 50000,
            'pf_applicable' => true,
            'esi_applicable' => false,
            'pt_applicable' => false,
            'tds_applicable' => false,
        ]);
        $this->assertEquals(1800.00, $withPf['employee_epf']);
        $this->assertEquals(1800.00, $withPf['employer_epf']);
        $this->assertEquals(48200.00, $withPf['gross_earnings']);
        $this->assertEquals(46400.00, $withPf['net_take_home']);

        $withoutPf = $this->calculator->calculateFromMonthlyCtc([
            'monthly_ctc' => 50000,
            'pf_applicable' => false,
            'esi_applicable' => false,
            'pt_applicable' => false,
            'tds_applicable' => false,
        ]);
        $this->assertEquals(0.00, $withoutPf['employee_epf']);
        $this->assertEquals(0.00, $withoutPf['employer_epf']);
        $this->assertEquals(50000.00, $withoutPf['gross_earnings']);
        $this->assertEquals(50000.00, $withoutPf['net_take_home']);
    }

    public function test_05_and_06_esi_eligible_vs_not_eligible(): void
    {
        // Monthly CTC = 20,000 -> Gross <= 21,000 -> ESI eligible
        $eligible = $this->calculator->calculateFromMonthlyCtc([
            'monthly_ctc' => 20000,
            'pf_applicable' => true,
            'esi_applicable' => true,
            'pt_applicable' => false,
            'tds_applicable' => false,
        ]);
        $this->assertTrue($eligible['esi_eligible']);
        $this->assertTrue($eligible['ctc_reconciled']);
        // Basic = 40% of 20k = 8,000 -> Employer EPF = 960
        // Available = 19,040; Gross = 19040 / 1.0325 = 18440.68; Employer ESI = 599.32
        $this->assertEquals(960.00, $eligible['employer_epf']);
        $this->assertEquals(18440.68, $eligible['gross_earnings']);
        $this->assertEquals(599.32, $eligible['employer_esi']);
        $this->assertEquals(138.31, $eligible['employee_esi']); // 0.75% of 18440.68
        $this->assertEquals(20000.00, round($eligible['gross_earnings'] + $eligible['employer_contributions_total'], 2));

        // Monthly CTC = 50,000 -> Gross > 21,000 -> ESI not eligible
        $ineligible = $this->calculator->calculateFromMonthlyCtc([
            'monthly_ctc' => 50000,
            'pf_applicable' => true,
            'esi_applicable' => true,
            'pt_applicable' => false,
            'tds_applicable' => false,
        ]);
        $this->assertFalse($ineligible['esi_eligible']);
        $this->assertEquals(0.00, $ineligible['employee_esi']);
        $this->assertEquals(0.00, $ineligible['employer_esi']);
    }

    public function test_07_and_08_tds_applicable_progressive_slabs_vs_not_applicable(): void
    {
        // Annual gross = 12,75,000 -> std deduction 75,000 -> taxable = 12,00,000
        // Progressive New Regime tax on 12,00,000:
        // 0-4L: 0; 4-8L: 20,000 (5%); 8-12L: 40,000 (10%) => Base = 60,000
        // Cess 4% = 2,400 => Annual tax = 62,400 => Monthly TDS = 5,200
        $tdsDetails = $this->calculator->calculateTds([
            'financial_year' => '2026-27',
            'tax_regime' => 'new',
            'annual_taxable_income' => 1275000,
            'remaining_months' => 12,
        ]);
        $this->assertEquals(1200000.00, $tdsDetails['taxable_income']);
        $this->assertEquals(62400.00, $tdsDetails['annual_estimated_tax']);
        $this->assertEquals(5200.00, $tdsDetails['monthly_tds']);

        $withoutTds = $this->calculator->calculateFromMonthlyCtc([
            'monthly_ctc' => 120000,
            'pf_applicable' => false,
            'esi_applicable' => false,
            'pt_applicable' => false,
            'tds_applicable' => false,
        ]);
        $this->assertEquals(0.00, $withoutTds['tds']);
    }

    public function test_09_and_10_attendance_lop_and_paid_leave_integration(): void
    {
        $period = PayrollPeriod::create([
            'payroll_month' => 4,
            'payroll_year' => 2026,
            'period_start' => '2026-04-01',
            'period_end' => '2026-04-30', // 30 calendar days
            'status' => 'draft',
            'created_by' => $this->admin->id,
        ]);

        $salary = EmployeeSalary::create([
            'employee_id' => $this->employee->id,
            'effective_from' => '2026-04-01',
            'ctc_monthly' => 30000,
            'ctc_annual' => 360000,
            'gross_salary' => 30000,
            'pf_applicable' => false,
            'esi_applicable' => false,
            'pt_applicable' => false,
            'tds_applicable' => false,
            'status' => 'active',
            'created_by' => $this->admin->id,
        ]);

        $paidLeaveType = LeaveType::create(['leave_name' => 'Earned Leave', 'paid' => 1, 'status' => 'active']);
        $lwpType = LeaveType::create(['leave_name' => 'Leave Without Pay', 'paid' => 0, 'status' => 'active']);

        // Paid leave only (2 days) -> 0 LOP, full 30 paid days
        $paidLeave = LeaveRequest::create([
            'leave_type_id' => $paidLeaveType->id,
            'duration' => 'Full Day',
            'start_date' => '2026-04-06',
            'end_date' => '2026-04-07',
            'leave_days' => 2,
            'paid_days' => 2,
            'lwp_days' => 0,
            'status' => 'approved',
            'created_by' => $this->employee->id,
        ]);

        $fullRun = $this->calculator->calculatePayrollRun($salary, $period);
        $this->assertEquals(2.00, $fullRun['attendance']['paid_leave_days']);
        $this->assertEquals(0.00, $fullRun['attendance']['lop_days']);
        $this->assertEquals(30.00, $fullRun['attendance']['paid_days']);
        $this->assertEquals(30000.00, $fullRun['gross_earnings']);

        // Add 3 days Unpaid Leave (LWP) -> 27 paid days out of 30 => 27,000 gross
        LeaveRequest::create([
            'leave_type_id' => $lwpType->id,
            'duration' => 'Full Day',
            'start_date' => '2026-04-13',
            'end_date' => '2026-04-15',
            'leave_days' => 3,
            'paid_days' => 0,
            'lwp_days' => 3,
            'status' => 'approved',
            'created_by' => $this->employee->id,
        ]);

        $lopRun = $this->calculator->calculatePayrollRun($salary, $period);
        $this->assertEquals(3.00, $lopRun['attendance']['lop_days']);
        $this->assertEquals(27.00, $lopRun['attendance']['paid_days']);
        $this->assertEquals(27000.00, $lopRun['gross_earnings']);
        $this->assertEquals(27000.00, $lopRun['net_salary']);
    }

    public function test_11_and_12_zero_deductions_and_employer_contributions_separation(): void
    {
        // Zero deductions
        $zeroDed = $this->calculator->calculateFromMonthlyCtc([
            'monthly_ctc' => 40000,
            'pf_applicable' => false,
            'esi_applicable' => false,
            'pt_applicable' => false,
            'tds_applicable' => false,
        ]);
        $this->assertEquals(0.00, $zeroDed['total_deductions']);
        $this->assertEquals(0.00, $zeroDed['employer_contributions_total']);
        $this->assertEquals(40000.00, $zeroDed['gross_earnings']);
        $this->assertEquals(40000.00, $zeroDed['net_take_home']);

        // Employer contributions separated from employee deductions
        $withEmployer = $this->calculator->calculateFromMonthlyCtc([
            'monthly_ctc' => 50000,
            'pf_applicable' => true,
            'esi_applicable' => false,
            'pt_applicable' => false,
            'tds_applicable' => false,
        ]);
        $this->assertEquals(1800.00, $withEmployer['employer_epf']);
        $this->assertEquals(1800.00, $withEmployer['employer_contributions_total']);
        $this->assertEquals(1800.00, $withEmployer['total_deductions']); // only employee EPF
        $this->assertEquals(48200.00, $withEmployer['gross_earnings']);
        $this->assertEquals(46400.00, $withEmployer['net_take_home']);
    }

    public function test_13_ctc_reconciliation_failure_blocks_invalid_structure(): void
    {
        $basic = SalaryComponentsList::whereRaw('LOWER(component_name) = ?', ['basic'])->first();
        $hra = SalaryComponentsList::whereRaw('LOWER(component_name) = ?', ['hra'])->first();

        // Fixed structure exceeding Monthly CTC (40,000 + 20,000 > 50,000) without balancing allowance
        $structure = SalaryStructure::create([
            'structure_name' => 'Broken Over-CTC Structure',
            'is_active' => true,
            'created_by' => $this->admin->id,
        ]);

        SalaryStructureComponent::create([
            'salary_structure_id' => $structure->id,
            'component_id' => $basic->id,
            'calculation_type' => 'fixed',
            'amount' => 40000,
            'display_order' => 1,
            'is_active' => true,
            'created_by' => $this->admin->id,
        ]);

        SalaryStructureComponent::create([
            'salary_structure_id' => $structure->id,
            'component_id' => $hra->id,
            'calculation_type' => 'fixed',
            'amount' => 20000,
            'display_order' => 2,
            'is_active' => true,
            'created_by' => $this->admin->id,
        ]);

        $failed = $this->calculator->calculateFromMonthlyCtc([
            'monthly_ctc' => 50000,
            'salary_structure_id' => $structure->id,
            'pf_applicable' => true,
        ]);

        $this->assertFalse($failed['ctc_reconciled']);
        $this->assertNotEmpty($failed['reconciliation_errors']);
    }

    public function test_14_and_15_payroll_rerun_prevention_and_approved_paid_protection(): void
    {
        $this->withoutMiddleware([
            \App\Http\Middleware\SetTenant::class,
            \App\Http\Middleware\SessionTimeoutMiddleware::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
        ]);
        $this->actingAs($this->admin);

        // Save employee salary via controller (HR enters only Monthly CTC)
        $response = $this->post(route('employee-salaries.store'), [
            'employee_id' => $this->employee->id,
            'effective_from' => '2026-05-01',
            'ctc_monthly' => 50000,
            'pf_applicable' => 1,
            'esi_applicable' => 0,
            'pt_applicable' => 1,
            'pt_state' => 'Maharashtra',
            'tds_applicable' => 0,
            'tax_regime' => 'new',
            'status' => 'active',
        ]);
        $response->assertRedirect(route('employee-salaries.index'));

        $employeeSalary = EmployeeSalary::where('employee_id', $this->employee->id)->first();
        $this->assertNotNull($employeeSalary);
        $this->assertEquals(600000.00, (float) $employeeSalary->ctc_annual);
        $this->assertEquals(48200.00, (float) $employeeSalary->gross_salary);
        $this->assertEquals(1800.00, (float) $employeeSalary->employer_epf);

        $period = PayrollPeriod::create([
            'payroll_month' => 5,
            'payroll_year' => 2026,
            'period_start' => '2026-05-01',
            'period_end' => '2026-05-31',
            'status' => 'draft',
            'created_by' => $this->admin->id,
        ]);

        // First Run Payroll
        $this->post(route('payroll-periods.run-payroll.run', $period), [
            'employee_ids' => [$this->employee->id],
        ])->assertRedirect(route('payroll-periods.run-payroll.create', $period));

        $this->assertEquals(1, PayrollRun::where('payroll_period_id', $period->id)->count());

        // Second Run Payroll (duplicate protection)
        $this->post(route('payroll-periods.run-payroll.run', $period), [
            'employee_ids' => [$this->employee->id],
        ])->assertSessionHas('error');

        $this->assertEquals(1, PayrollRun::where('payroll_period_id', $period->id)->count());

        $payrollRun = PayrollRun::first();
        $this->assertEquals('draft', $payrollRun->status);
        $this->assertEquals(1800.00, (float) $payrollRun->employer_epf);
        $this->assertEquals(48200.00, (float) $payrollRun->gross_earnings);

        // Approve the payroll run
        $payrollRun->update(['status' => 'approved']);

        // Approved run cannot be deleted
        $this->delete(route('payroll-runs.destroy', $payrollRun))
            ->assertSessionHas('error');
        $this->assertNotNull($payrollRun->fresh());

        // Approved run cannot be directly edited to change amounts while keeping approved
        $this->put(route('payroll-runs.update', $payrollRun), [
            'payroll_period_id' => $period->id,
            'employee_id' => $this->employee->id,
            'status' => 'approved',
        ])->assertSessionHas('error');

        // Authorized reversal to draft works and logs audit
        $this->post(route('payroll-runs.reverse', $payrollRun), [
            'reason' => 'Reopen for correction',
        ])->assertRedirect(route('payroll-runs.edit', $payrollRun));
        $this->assertEquals('draft', $payrollRun->fresh()->status);
        $this->assertTrue(PayrollAuditLog::where('entity_id', $payrollRun->id)->where('action', 'reversed_to_draft')->exists());

        // Paid run cannot be modified or reversed or deleted
        $payrollRun->update(['status' => 'paid']);
        $this->put(route('payroll-runs.update', $payrollRun), [
            'payroll_period_id' => $period->id,
            'employee_id' => $this->employee->id,
            'status' => 'draft',
        ])->assertSessionHas('error');
        $this->post(route('payroll-runs.reverse', $payrollRun))
            ->assertSessionHas('error');
        $this->delete(route('payroll-runs.destroy', $payrollRun))
            ->assertSessionHas('error');
    }

    public function test_16_state_wise_pt_and_salary_slip_api_separation(): void
    {
        $mh = $this->calculator->calculateProfessionalTax(48200, 'Maharashtra', '2026-05-01');
        $dl = $this->calculator->calculateProfessionalTax(48200, 'Delhi', '2026-05-01');
        $wb = $this->calculator->calculateProfessionalTax(20000, 'West Bengal', '2026-05-01');

        $this->assertEquals(200.00, $mh['amount']);
        $this->assertEquals(0.00, $dl['amount']);
        $this->assertEquals(130.00, $wb['amount']);

        // Verify SalarySlipApiController reads component relation & separates employer contributions
        if (class_exists(\finfo::class)) {
            Storage::fake('public');
        } else {
            $fakeDisk = \Mockery::mock();
            $fakeDisk->shouldReceive('put')->once()->andReturn(true);
            $fakeDisk->shouldReceive('url')->once()->andReturn('/storage/clients/test-client/salary-slips/salary-slip.pdf');
            Storage::shouldReceive('disk')->with('public')->andReturn($fakeDisk);
        }
        SalarySlipTemplate::create([
            'name' => 'Default Test Template',
            'html_content' => '<div>{{employee_name}}|{{gross_salary}}|{{employer_epf}}|{{net_salary}}</div>',
            'is_default' => true,
            'is_active' => true,
        ]);

        $period = PayrollPeriod::create([
            'payroll_month' => 6,
            'payroll_year' => 2026,
            'period_start' => '2026-06-01',
            'period_end' => '2026-06-30',
            'status' => 'processed',
            'created_by' => $this->admin->id,
        ]);

        $salary = EmployeeSalary::create([
            'employee_id' => $this->employee->id,
            'effective_from' => '2026-06-01',
            'ctc_monthly' => 50000,
            'ctc_annual' => 600000,
            'gross_salary' => 48200,
            'pf_applicable' => true,
            'esi_applicable' => false,
            'pt_applicable' => true,
            'pt_state' => 'Maharashtra',
            'tds_applicable' => false,
            'status' => 'active',
            'created_by' => $this->admin->id,
        ]);

        $calc = $this->calculator->calculatePayrollRun($salary, $period);
        $run = PayrollRun::create([
            'payroll_period_id' => $period->id,
            'employee_id' => $this->employee->id,
            'employee_salary_id' => $salary->id,
            'working_days' => 26,
            'present_days' => 26,
            'paid_days' => 30,
            'lop_days' => 0,
            'ctc_monthly' => $calc['ctc_monthly'],
            'gross_earnings' => $calc['gross_earnings'],
            'employer_epf' => $calc['employer_epf'],
            'employer_esi' => $calc['employer_esi'],
            'employer_contributions_total' => $calc['employer_contributions_total'],
            'total_deductions' => $calc['total_deductions'],
            'net_salary' => $calc['net_salary'],
            'payable_salary' => $calc['payable_salary'],
            'status' => 'approved',
            'created_by' => $this->admin->id,
        ]);

        foreach ($calc['component_rows'] as $row) {
            PayrollRunComponent::create([
                'payroll_run_id' => $run->id,
                'component_id' => $row['component_id'],
                'component_type' => $row['component_type'],
                'monthly_amount' => $row['monthly_amount'],
                'amount' => $row['amount'],
                'formula_remark' => $row['formula_remark'],
                'created_by' => $this->admin->id,
            ]);
        }

        $this->actingAs($this->employee);
        $apiRequest = Request::create('/api/v1/salary-slip', 'POST', [
            'month' => 6,
            'year' => 2026,
        ]);
        $apiRequest->attributes->set('client_id', 'test-client');

        $json = app(SalarySlipApiController::class)->show($apiRequest)->getData(true);

        $this->assertTrue($json['success']);
        $this->assertEquals(48200, $json['data']['summary']['gross_earnings']);
        $this->assertEquals(1800, $json['data']['summary']['employer_epf']);
        $this->assertEquals(2000, $json['data']['summary']['total_deductions']);
        $this->assertEquals(46200, $json['data']['summary']['net_salary']);
        $this->assertNotEmpty($json['data']['earnings']);
        $this->assertNotEmpty($json['data']['deductions']);
        $this->assertNotEmpty($json['data']['employer_contributions']);
    }

    public function test_17_settings_tax_declarations_bulk_workflow_and_register_export(): void
    {
        $this->withoutMiddleware([
            \App\Http\Middleware\SetTenant::class,
            \App\Http\Middleware\SessionTimeoutMiddleware::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
        ]);
        $this->actingAs($this->admin);

        // 1. Update Payroll Settings via UI endpoint
        $this->post(route('payroll-settings.update'), [
            'PAYROLL_BASIC_PERCENT_OF_CTC' => 50,
            'PAYROLL_HRA_PERCENT_OF_BASIC' => 40,
            'PAYROLL_EPF_EMPLOYEE_PERCENT' => 12,
            'PAYROLL_EPF_EMPLOYER_PERCENT' => 12,
            'PAYROLL_EPF_WAGE_CEILING' => 15000,
            'PAYROLL_EPF_APPLY_WAGE_CEILING' => 1,
            'PAYROLL_ESI_EMPLOYEE_PERCENT' => 0.75,
            'PAYROLL_ESI_EMPLOYER_PERCENT' => 3.25,
            'PAYROLL_ESI_WAGE_LIMIT' => 21000,
            'PAYROLL_DEFAULT_TAX_REGIME' => 'old',
            'PAYROLL_DEFAULT_PT_STATE' => 'Maharashtra',
            'PAYROLL_DAYS_BASIS' => 'calendar_days',
            'PAYROLL_TDS_CESS_PERCENT' => 4,
            'PAYROLL_COMPANY_NAME' => 'AttenZ Corp',
            'PAYROLL_COMPANY_SUBTITLE' => 'HR & Payroll',
            'PAYROLL_SLIP_FOOTER_NOTE' => 'System generated payslip.',
        ])->assertRedirect(route('payroll-settings.index'));

        $this->assertEquals(50.0, $this->calculator->numberSetting('PAYROLL_BASIC_PERCENT_OF_CTC', 40));
        $this->assertEquals('AttenZ Corp', $this->calculator->stringSetting('PAYROLL_COMPANY_NAME', 'UNIBS'));
        $this->assertEquals('Rupees Forty Six Thousand Two Hundred Only', $this->calculator->amountInWordsIndian(46200));

        // 2. Save Employee Tax Declaration (Old regime + 1.5L 80C investment)
        $this->post(route('employee-tax-declarations.store'), [
            'employee_id' => $this->employee->id,
            'financial_year' => '2026-27',
            'tax_regime' => 'old',
            'previous_employer_income' => 0,
            'previous_tds_deducted' => 0,
            'declared_investments' => 150000,
            'approved_investments' => 150000,
        ])->assertRedirect(route('employee-tax-declarations.index'));

        $this->assertTrue(EmployeeTaxDeclaration::where('employee_id', $this->employee->id)->where('approved_investments', 150000)->exists());

        // 3. Create Employee Salary & Run Payroll -> Recalculate -> Bulk Approve -> Bulk Mark Paid -> Export
        $salary = EmployeeSalary::create([
            'employee_id' => $this->employee->id,
            'effective_from' => '2026-07-01',
            'ctc_monthly' => 50000,
            'ctc_annual' => 600000,
            'gross_salary' => 48200,
            'pf_applicable' => true,
            'esi_applicable' => false,
            'pt_applicable' => true,
            'pt_state' => 'Maharashtra',
            'tds_applicable' => false,
            'tax_regime' => 'old',
            'status' => 'active',
            'created_by' => $this->admin->id,
        ]);

        $period = PayrollPeriod::create([
            'payroll_month' => 7,
            'payroll_year' => 2026,
            'period_start' => '2026-07-01',
            'period_end' => '2026-07-31',
            'status' => 'draft',
            'created_by' => $this->admin->id,
        ]);

        $this->post(route('payroll-periods.run-payroll.run', $period), [
            'employee_ids' => [$this->employee->id],
        ])->assertRedirect(route('payroll-periods.run-payroll.create', $period));

        $run = PayrollRun::where('payroll_period_id', $period->id)->first();
        $this->assertNotNull($run);
        $this->assertEquals('draft', $run->status);

        // Recalculate draft run
        $this->post(route('payroll-runs.recalculate', $run))->assertSessionHas('success');

        // Bulk approve
        $this->post(route('payroll-runs.bulk-approve'), [
            'run_ids' => [$run->id],
        ])->assertSessionHas('success');
        $this->assertEquals('approved', $run->fresh()->status);

        // Bulk mark paid
        $this->post(route('payroll-runs.bulk-mark-paid'), [
            'run_ids' => [$run->id],
            'payment_date' => '2026-07-31',
            'payment_mode' => 'bank_transfer',
            'utr_number' => 'UTR20260731001',
        ])->assertSessionHas('success');

        $run->refresh();
        $this->assertEquals('paid', $run->status);
        $this->assertEquals('UTR20260731001', $run->payments()->first()->utr_number);

        // Export collection check
        $export = new PayrollRegisterExport(PayrollRun::with(['payrollPeriod', 'employee', 'payments'])->get());
        $rows = $export->collection();
        $this->assertCount(1, $rows);
        $this->assertEquals('UTR20260731001', $rows->first()['UTR / Reference']);

        // Mark period processed & locked
        $this->post(route('payroll-periods.mark-processed', $period))->assertSessionHas('success');
        $this->assertEquals('processed', $period->fresh()->status);
        $this->assertNotNull($period->fresh()->processed_at);

        $this->post(route('payroll-periods.lock', $period))->assertSessionHas('success');
        $this->assertEquals('locked', $period->fresh()->status);
    }

    private function dropPayrollTestTables(): void
    {
        $tables = [
            'payroll_audit_logs',
            'employee_tax_declarations',
            'professional_tax_slabs',
            'tds_tax_slabs',
            'payroll_payments',
            'payroll_run_components',
            'payroll_runs',
            'payroll_periods',
            'employee_salary_components',
            'employee_salary',
            'salary_structure_components',
            'salary_structures',
            'salary_components_list',
            'salary_slip_templates',
            'on_duty',
            'work_from_home',
            'attendances',
            'attendance_metrics',
            'leave_requests',
            'leave_types',
            'holidays',
            'working_day_min_hours',
            'settings',
            'users',
            'branches',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function createSupportingTables(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('branch_name');
            $table->string('state')->nullable();
            $table->string('country')->default('India');
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('personal_mobile')->default('');
            $table->string('offical_mobile')->default('');
            $table->text('roles')->nullable();
            $table->string('status')->default('active');
            $table->unsignedBigInteger('manager_id')->default(0);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('param_name', 100)->unique();
            $table->string('param_value', 500);
            $table->string('description', 500)->nullable();
            $table->timestamp('updated_on')->useCurrent();
            $table->string('updated_by', 100)->nullable();
        });

        Schema::create('working_day_min_hours', function (Blueprint $table) {
            $table->id();
            $table->string('day');
            $table->decimal('minimum_hours', 5, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->integer('holiday_year');
            $table->date('holiday_date');
            $table->string('description')->nullable();
            $table->string('holiday_type')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('leave_name');
            $table->boolean('paid')->default(true);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('leave_type_id');
            $table->string('duration')->default('Full Day');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('leave_days', 5, 2)->default(1);
            $table->decimal('paid_days', 5, 2)->default(0);
            $table->decimal('lwp_days', 5, 2)->default(0);
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('attendance_metrics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('date');
            $table->decimal('avg_hours', 10, 2)->default(0);
            $table->decimal('shortage_hours', 10, 2)->default(0);
            $table->decimal('punch_hours', 10, 2)->default(0);
            $table->decimal('on_duty_hours', 10, 2)->default(0);
            $table->string('wfh')->default('No');
            $table->string('comp_off')->default('No');
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('attendance_date');
            $table->string('status')->default('approved');
            $table->timestamps();
        });

        Schema::create('work_from_home', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('date');
            $table->string('status')->default('approved');
            $table->timestamps();
        });

        Schema::create('on_duty', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('date');
            $table->string('status')->default('approved');
            $table->timestamps();
        });
    }
}
