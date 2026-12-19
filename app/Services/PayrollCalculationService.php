<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AttendanceMetric;
use App\Models\EmployeeSalary;
use App\Models\EmployeeTaxDeclaration;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\OnDuty;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\ProfessionalTaxSlab;
use App\Models\SalaryComponentsList;
use App\Models\SalaryStructure;
use App\Models\TdsTaxSlab;
use App\Models\User;
use App\Models\WorkFromHome;
use App\Models\WorkingDayMinHour;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PayrollCalculationService
{
    /**
     * Calculate complete automatic CTC breakdown, statutory deductions,
     * employer contributions, and CTC reconciliation from Monthly CTC.
     */
    public function calculateFromMonthlyCtc(array $input): array
    {
        $monthlyCtc = round((float) ($input['monthly_ctc'] ?? 0), 2);
        $annualCtc = round($monthlyCtc * 12, 2);
        $salaryStructureId = !empty($input['salary_structure_id']) ? (int) $input['salary_structure_id'] : null;
        $employeeId = !empty($input['employee_id']) ? (int) $input['employee_id'] : null;

        $pfApplicable = (bool) ($input['pf_applicable'] ?? false);
        $esiApplicable = (bool) ($input['esi_applicable'] ?? false);
        $ptApplicable = (bool) ($input['pt_applicable'] ?? false);
        $tdsApplicable = (bool) ($input['tds_applicable'] ?? false);

        $taxRegime = strtolower((string) ($input['tax_regime'] ?? $this->stringSetting('PAYROLL_DEFAULT_TAX_REGIME', 'new')));
        if (!in_array($taxRegime, ['new', 'old'], true)) {
            $taxRegime = 'new';
        }

        $asOfDate = !empty($input['as_of_date'])
            ? Carbon::parse($input['as_of_date'])->toDateString()
            : now()->toDateString();

        $financialYear = !empty($input['financial_year'])
            ? (string) $input['financial_year']
            : $this->resolveFinancialYear(Carbon::parse($asOfDate));

        $remainingMonths = max(1, (int) ($input['remaining_months'] ?? 12));
        $excludePayrollRunId = !empty($input['exclude_payroll_run_id']) ? (int) $input['exclude_payroll_run_id'] : null;

        $ptState = $this->resolveEmployeePtState($employeeId, $input['pt_state'] ?? null);

        $epfEmployeePercent = $this->numberSetting('PAYROLL_EPF_EMPLOYEE_PERCENT', 12.0);
        $epfEmployerPercent = $this->numberSetting('PAYROLL_EPF_EMPLOYER_PERCENT', 12.0);
        $epfWageCeiling = $this->numberSetting('PAYROLL_EPF_WAGE_CEILING', 15000.0);
        $applyPfCeiling = $this->booleanSetting('PAYROLL_EPF_APPLY_WAGE_CEILING', true);

        $esiEmployeePercent = $this->numberSetting('PAYROLL_ESI_EMPLOYEE_PERCENT', 0.75);
        $esiEmployerPercent = $this->numberSetting('PAYROLL_ESI_EMPLOYER_PERCENT', 3.25);
        $esiWageLimit = $this->numberSetting('PAYROLL_ESI_WAGE_LIMIT', 21000.0);

        $masterComponents = $this->getMasterComponents();
        $plan = $this->buildEarningAndEmployerPlan($salaryStructureId, $masterComponents);

        $earningResults = [];
        $basicAmount = 0.0;
        $fixedOtherEmployerTotal = 0.0;
        $otherEmployerResults = [];

        $hasCustomBasic = array_key_exists('custom_basic_monthly', $input)
            && $input['custom_basic_monthly'] !== null
            && $input['custom_basic_monthly'] !== '';

        $hasCustomHra = array_key_exists('custom_hra_monthly', $input)
            && $input['custom_hra_monthly'] !== null
            && $input['custom_hra_monthly'] !== '';

        // Pass 1: Fixed & CTC-percentage earnings (Basic first)
        foreach ($plan['earnings'] as $item) {
            if ($item['calculation_type'] === 'balancing') {
                continue;
            }
            if ($item['calculation_type'] === 'percentage' && in_array($item['percentage_of'], ['basic', 'gross'], true)) {
                continue;
            }

            $isBasic = $this->isBasicComponent($item['component']);
            $isHra = $this->isHraComponent($item['component']);

            if ($isBasic && $hasCustomBasic) {
                $amount = round((float) $input['custom_basic_monthly'], 2);
                $remark = 'Custom Basic Salary (Employee Override)';
            } elseif ($isHra && $hasCustomHra) {
                $amount = round((float) $input['custom_hra_monthly'], 2);
                $remark = 'Custom HRA (Employee Override)';
            } else {
                $amount = $item['calculation_type'] === 'percentage'
                    ? round($monthlyCtc * $item['value'] / 100, 2)
                    : round($item['amount'], 2);
                $remark = $item['calculation_type'] === 'percentage'
                    ? "{$item['value']}% of Monthly CTC"
                    : 'Fixed earning component';
            }

            if ($isBasic) {
                $basicAmount = $amount;
            }

            $earningResults[$item['component']->id] = [
                'component' => $item['component'],
                'amount' => $amount,
                'rule' => $item,
                'remark' => $remark,
            ];
        }

        // Pass 2: Basic-percentage earnings (e.g. HRA)
        foreach ($plan['earnings'] as $item) {
            if ($item['calculation_type'] === 'percentage' && $item['percentage_of'] === 'basic') {
                $isHra = $this->isHraComponent($item['component']);
                if ($isHra && $hasCustomHra) {
                    $amount = round((float) $input['custom_hra_monthly'], 2);
                    $remark = 'Custom HRA (Employee Override)';
                } else {
                    $amount = round($basicAmount * $item['value'] / 100, 2);
                    $remark = "{$item['value']}% of Basic";
                }
                $earningResults[$item['component']->id] = [
                    'component' => $item['component'],
                    'amount' => $amount,
                    'rule' => $item,
                    'remark' => $remark,
                ];
            }
        }

        // Pass 3: Custom non-statutory employer contributions (if configured on structure)
        foreach ($plan['employer_contributions'] as $item) {
            $name = strtolower(trim((string) $item['component']->component_name));
            if (str_contains($name, 'epf') || str_contains($name, 'pf') || str_contains($name, 'esi')) {
                continue;
            }

            $amount = match (true) {
                $item['calculation_type'] === 'percentage' && $item['percentage_of'] === 'basic'
                    => round($basicAmount * $item['value'] / 100, 2),
                $item['calculation_type'] === 'percentage'
                    => round($monthlyCtc * $item['value'] / 100, 2),
                default => round($item['amount'], 2),
            };

            $fixedOtherEmployerTotal += $amount;
            $otherEmployerResults[] = [
                'component' => $item['component'],
                'amount' => $amount,
                'remark' => 'Configured employer contribution',
            ];
        }

        // Pass 4: PF Wage & Employer EPF
        $pfWage = 0.0;
        foreach ($earningResults as $row) {
            if ($row['component']->is_pf_applicable) {
                $pfWage += $row['amount'];
            }
        }
        // Fallback if no earning row was flagged PF-applicable but Basic exists
        if ($pfWage <= 0 && $basicAmount > 0) {
            $pfWage = $basicAmount;
        }

        $epfBase = $pfApplicable
            ? ($applyPfCeiling ? min($pfWage, $epfWageCeiling) : $pfWage)
            : 0.0;
        $employerEpf = $pfApplicable ? round($epfBase * $epfEmployerPercent / 100, 2) : 0.0;
        $employeeEpf = $pfApplicable ? round($epfBase * $epfEmployeePercent / 100, 2) : 0.0;

        // Pass 5: Solve Gross Earnings and Employer ESI cleanly so Gross + Employer Cost = CTC
        $availableAfterEpf = round($monthlyCtc - $employerEpf - $fixedOtherEmployerTotal, 2);

        $esiEligible = $esiApplicable && $availableAfterEpf > 0 && $availableAfterEpf <= $esiWageLimit;
        if ($esiEligible) {
            $grossEarnings = round($availableAfterEpf / (1 + ($esiEmployerPercent / 100)), 2);
            $employerEsi = round($availableAfterEpf - $grossEarnings, 2);
        } else {
            $grossEarnings = $availableAfterEpf;
            $employerEsi = 0.0;
        }

        // Pass 6: Gross-percentage earnings
        foreach ($plan['earnings'] as $item) {
            if ($item['calculation_type'] === 'percentage' && $item['percentage_of'] === 'gross') {
                $amount = round($grossEarnings * $item['value'] / 100, 2);
                $earningResults[$item['component']->id] = [
                    'component' => $item['component'],
                    'amount' => $amount,
                    'rule' => $item,
                    'remark' => "{$item['value']}% of Gross",
                ];
            }
        }

        // Pass 7: Balancing component (Special Allowance)
        $nonBalancingSum = 0.0;
        foreach ($earningResults as $row) {
            $nonBalancingSum += $row['amount'];
        }
        $nonBalancingSum = round($nonBalancingSum, 2);

        $balancingItem = collect($plan['earnings'])->first(function ($item) {
            return $item['calculation_type'] === 'balancing';
        });

        $reconciliationErrors = [];

        if ($balancingItem) {
            $balancingAmount = round($grossEarnings - $nonBalancingSum, 2);
            if ($balancingAmount < 0) {
                $reconciliationErrors[] = sprintf(
                    'Configured earnings (₹%s) and employer contributions (₹%s) exceed Monthly CTC (₹%s) by ₹%s.',
                    number_format($nonBalancingSum, 2),
                    number_format($employerEpf + $employerEsi + $fixedOtherEmployerTotal, 2),
                    number_format($monthlyCtc, 2),
                    number_format(abs($balancingAmount), 2)
                );
                $balancingAmount = 0.0;
            }

            $earningResults[$balancingItem['component']->id] = [
                'component' => $balancingItem['component'],
                'amount' => $balancingAmount,
                'rule' => $balancingItem,
                'remark' => 'Balancing allowance to reconcile Gross Earnings with CTC',
            ];
        } else {
            $diff = round($grossEarnings - $nonBalancingSum, 2);
            if (abs($diff) > 0.05) {
                $reconciliationErrors[] = sprintf(
                    'Structure components (₹%s) plus employer contributions (₹%s) do not reconcile with Monthly CTC (₹%s). Difference: ₹%s.',
                    number_format($nonBalancingSum, 2),
                    number_format($employerEpf + $employerEsi + $fixedOtherEmployerTotal, 2),
                    number_format($monthlyCtc, 2),
                    number_format($diff, 2)
                );
            }
        }

        // Order earnings according to plan order
        $orderedEarnings = [];
        foreach ($plan['earnings'] as $item) {
            if (isset($earningResults[$item['component']->id])) {
                $orderedEarnings[] = $earningResults[$item['component']->id];
            }
        }

        $actualGross = round(collect($orderedEarnings)->sum('amount'), 2);

        // ESI Employee Contribution (on ESI-eligible earnings or gross)
        $esiWage = 0.0;
        foreach ($orderedEarnings as $row) {
            if ($row['component']->is_esi_applicable) {
                $esiWage += $row['amount'];
            }
        }
        if ($esiWage <= 0) {
            $esiWage = $actualGross;
        }
        $employeeEsi = ($esiEligible && $actualGross <= $esiWageLimit)
            ? round($esiWage * $esiEmployeePercent / 100, 2)
            : 0.0;

        // Professional Tax
        $ptDetails = $ptApplicable
            ? $this->calculateProfessionalTax($actualGross, $ptState, $asOfDate)
            : ['state' => $ptState, 'amount' => 0.0, 'slab' => null];
        $professionalTax = $ptDetails['amount'];

        // TDS (Taxable earnings annualized)
        $monthlyTaxableEarnings = 0.0;
        foreach ($orderedEarnings as $row) {
            if ($row['component']->is_taxable) {
                $monthlyTaxableEarnings += $row['amount'];
            }
        }
        if ($monthlyTaxableEarnings <= 0) {
            $monthlyTaxableEarnings = $actualGross;
        }

        $tdsDetails = $tdsApplicable
            ? $this->calculateTds([
                'employee_id' => $employeeId,
                'financial_year' => $financialYear,
                'tax_regime' => $taxRegime,
                'annual_taxable_income' => round($monthlyTaxableEarnings * 12, 2),
                'remaining_months' => $remainingMonths,
                'exclude_payroll_run_id' => $excludePayrollRunId,
            ])
            : $this->emptyTdsDetails($financialYear, $taxRegime);
        $tds = $tdsDetails['monthly_tds'];

        // Other configured non-statutory deductions from structure
        $otherDeductions = [];
        $otherDeductionsTotal = 0.0;
        foreach ($plan['employee_deductions'] as $item) {
            $name = strtolower(trim((string) $item['component']->component_name));
            if ($this->isStatutoryDeductionName($name)) {
                continue;
            }
            $amount = match (true) {
                $item['calculation_type'] === 'percentage' && $item['percentage_of'] === 'basic'
                    => round($basicAmount * $item['value'] / 100, 2),
                $item['calculation_type'] === 'percentage' && $item['percentage_of'] === 'gross'
                    => round($actualGross * $item['value'] / 100, 2),
                $item['calculation_type'] === 'percentage'
                    => round($monthlyCtc * $item['value'] / 100, 2),
                default => round($item['amount'], 2),
            };
            $otherDeductionsTotal += $amount;
            $otherDeductions[] = [
                'component' => $item['component'],
                'amount' => $amount,
                'remark' => 'Configured deduction component',
            ];
        }

        $employerContributionsTotal = round($employerEpf + $employerEsi + $fixedOtherEmployerTotal, 2);
        $totalDeductions = round($employeeEpf + $employeeEsi + $professionalTax + $tds + $otherDeductionsTotal, 2);
        $netTakeHome = round($actualGross - $totalDeductions, 2);

        $reconciledCtc = round($actualGross + $employerContributionsTotal, 2);
        $reconciliationDiff = round($monthlyCtc - $reconciledCtc, 2);
        $isReconciled = empty($reconciliationErrors) && abs($reconciliationDiff) <= 0.05;

        // Build component rows ready for persistence and UI preview
        $earningsList = collect($orderedEarnings)->map(fn ($row) => [
            'component_id' => $row['component']->id,
            'component_name' => $row['component']->component_name,
            'component_type' => 'earning',
            'amount' => round($row['amount'], 2),
            'is_pf_applicable' => (bool) $row['component']->is_pf_applicable,
            'is_esi_applicable' => (bool) $row['component']->is_esi_applicable,
            'is_taxable' => (bool) $row['component']->is_taxable,
            'formula_remark' => $row['remark'],
        ])->values()->all();

        $employerRows = [];
        if ($employerEpf > 0) {
            if ($comp = $this->findComponentByAliases($masterComponents, ['employer epf', 'employer pf'])) {
                $employerRows[] = [
                    'component_id' => $comp->id,
                    'component_name' => $comp->component_name,
                    'component_type' => 'employer_contribution',
                    'amount' => $employerEpf,
                    'formula_remark' => "Employer EPF ({$epfEmployerPercent}% on ₹" . number_format($epfBase, 2) . ')',
                ];
            }
        }
        if ($employerEsi > 0) {
            if ($comp = $this->findComponentByAliases($masterComponents, ['employer esi'])) {
                $employerRows[] = [
                    'component_id' => $comp->id,
                    'component_name' => $comp->component_name,
                    'component_type' => 'employer_contribution',
                    'amount' => $employerEsi,
                    'formula_remark' => "Employer ESI ({$esiEmployerPercent}% on ₹" . number_format($actualGross, 2) . ')',
                ];
            }
        }
        foreach ($otherEmployerResults as $row) {
            if ($row['amount'] > 0) {
                $employerRows[] = [
                    'component_id' => $row['component']->id,
                    'component_name' => $row['component']->component_name,
                    'component_type' => 'employer_contribution',
                    'amount' => $row['amount'],
                    'formula_remark' => $row['remark'],
                ];
            }
        }

        $deductionRows = [];
        if ($employeeEpf > 0) {
            if ($comp = $this->findComponentByAliases($masterComponents, ['epf', 'pf', 'employee epf', 'employee pf'])) {
                $deductionRows[] = [
                    'component_id' => $comp->id,
                    'component_name' => $comp->component_name,
                    'component_type' => 'employee_deduction',
                    'amount' => $employeeEpf,
                    'formula_remark' => "Employee EPF ({$epfEmployeePercent}% on ₹" . number_format($epfBase, 2) . ')',
                ];
            }
        }
        if ($employeeEsi > 0) {
            if ($comp = $this->findComponentByAliases($masterComponents, ['esi', 'esi employee', 'employee esi'])) {
                $deductionRows[] = [
                    'component_id' => $comp->id,
                    'component_name' => $comp->component_name,
                    'component_type' => 'employee_deduction',
                    'amount' => $employeeEsi,
                    'formula_remark' => "Employee ESI ({$esiEmployeePercent}% on ₹" . number_format($esiWage, 2) . ')',
                ];
            }
        }
        if ($professionalTax > 0) {
            if ($comp = $this->findComponentByAliases($masterComponents, ['professional tax', 'pt'])) {
                $deductionRows[] = [
                    'component_id' => $comp->id,
                    'component_name' => $comp->component_name,
                    'component_type' => 'employee_deduction',
                    'amount' => $professionalTax,
                    'formula_remark' => "Professional Tax ({$ptState})",
                ];
            }
        }
        if ($tds > 0) {
            if ($comp = $this->findComponentByAliases($masterComponents, ['tds'])) {
                $deductionRows[] = [
                    'component_id' => $comp->id,
                    'component_name' => $comp->component_name,
                    'component_type' => 'employee_deduction',
                    'amount' => $tds,
                    'formula_remark' => "Monthly TDS ({$financialYear}, " . strtoupper($taxRegime) . ' regime)',
                ];
            }
        }
        foreach ($otherDeductions as $row) {
            if ($row['amount'] > 0) {
                $deductionRows[] = [
                    'component_id' => $row['component']->id,
                    'component_name' => $row['component']->component_name,
                    'component_type' => 'employee_deduction',
                    'amount' => $row['amount'],
                    'formula_remark' => $row['remark'],
                ];
            }
        }

        return [
            'monthly_ctc' => $monthlyCtc,
            'annual_ctc' => $annualCtc,
            'gross_earnings' => $actualGross,
            'basic_salary' => $this->extractNamedAmount($earningsList, ['basic', 'basic salary']),
            'hra' => $this->extractNamedAmount($earningsList, ['hra', 'house rent allowance']),
            'special_allowance' => $this->extractNamedAmount($earningsList, ['special allowance']),
            'other_earnings' => $this->extractOtherEarnings($earningsList),
            'earnings' => $earningsList,
            'employer_contributions' => $employerRows,
            'employer_epf' => $employerEpf,
            'employer_esi' => $employerEsi,
            'other_employer_costs' => round($fixedOtherEmployerTotal, 2),
            'employer_contributions_total' => $employerContributionsTotal,
            'deductions' => $deductionRows,
            'employee_epf' => $employeeEpf,
            'employee_esi' => $employeeEsi,
            'professional_tax' => $professionalTax,
            'tds' => $tds,
            'other_deductions' => round($otherDeductionsTotal, 2),
            'total_deductions' => $totalDeductions,
            'net_take_home' => $netTakeHome,
            'pf_wage' => round($pfWage, 2),
            'epf_base' => round($epfBase, 2),
            'esi_eligible' => $esiEligible,
            'esi_wage' => round($esiEligible ? $esiWage : 0.0, 2),
            'pt_state' => $ptState,
            'tds_details' => $tdsDetails,
            'ctc_reconciled' => $isReconciled,
            'reconciliation_diff' => $reconciliationDiff,
            'reconciliation_errors' => $reconciliationErrors,
        ];
    }

    /**
     * Calculate attendance, leaves, weekly offs, holidays, paid days, and LOP days.
     */
    public function calculateAttendanceAndLop(
        int $employeeId,
        Carbon $periodStart,
        Carbon $periodEnd,
        ?string $policyOverride = null
    ): array {
        $policy = $policyOverride ?: $this->stringSetting('PAYROLL_DAYS_BASIS', 'calendar_days');
        $strictPunchRequired = $this->booleanSetting('PAYROLL_STRICT_PUNCH_REQUIRED', false);

        $periodStart = $periodStart->copy()->startOfDay();
        $periodEnd = $periodEnd->copy()->startOfDay();
        $calendarDays = (int) round($periodStart->diffInDays($periodEnd)) + 1;

        $holidays = Schema::hasTable('holidays')
            ? Holiday::query()
                ->whereBetween('holiday_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                ->get()
                ->keyBy(fn ($h) => Carbon::parse($h->holiday_date)->toDateString())
            : collect();

        $minHoursByDay = Schema::hasTable('working_day_min_hours')
            ? WorkingDayMinHour::query()->pluck('minimum_hours', 'day')->toArray()
            : [];

        $metricsByDate = Schema::hasTable('attendance_metrics')
            ? AttendanceMetric::query()
                ->where('user_id', $employeeId)
                ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                ->get()
                ->keyBy(fn ($m) => Carbon::parse($m->date)->toDateString())
            : collect();

        $approvedPunchesByDate = Schema::hasTable('attendances')
            ? Attendance::query()
                ->where('user_id', $employeeId)
                ->whereIn('status', ['approved', 'auto_approved'])
                ->whereBetween('attendance_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                ->get()
                ->groupBy(fn ($a) => Carbon::parse($a->attendance_date)->toDateString())
            : collect();

        $approvedWfhDates = Schema::hasTable((new WorkFromHome())->getTable())
            ? WorkFromHome::query()
                ->where('user_id', $employeeId)
                ->where('status', 'approved')
                ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                ->pluck('date')
                ->map(fn ($d) => Carbon::parse($d)->toDateString())
                ->flip()
            : collect();

        $approvedOnDutyDates = Schema::hasTable((new OnDuty())->getTable())
            ? OnDuty::query()
                ->where('user_id', $employeeId)
                ->where('status', 'approved')
                ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                ->pluck('date')
                ->map(fn ($d) => Carbon::parse($d)->toDateString())
                ->flip()
            : collect();

        $approvedLeaves = Schema::hasTable('leave_requests')
            ? LeaveRequest::query()
                ->with('leaveType')
                ->where('created_by', $employeeId)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $periodEnd->toDateString())
                ->whereDate('end_date', '>=', $periodStart->toDateString())
                ->get()
            : collect();

        $hasAttendanceActivity = $metricsByDate->isNotEmpty()
            || $approvedPunchesByDate->isNotEmpty()
            || $approvedWfhDates->isNotEmpty()
            || $approvedOnDutyDates->isNotEmpty();

        $workingDays = 0.0;
        $presentDays = 0.0;
        $paidLeaveDays = 0.0;
        $unpaidLeaveDays = 0.0;
        $weeklyOffDays = 0.0;
        $holidayDays = 0.0;

        foreach (CarbonPeriod::create($periodStart, $periodEnd) as $date) {
            $dateStr = $date->toDateString();
            $dayName = $date->format('l');

            $isWeeklyOff = isset($minHoursByDay[$dayName])
                ? ((float) $minHoursByDay[$dayName] <= 0.0)
                : ($dayName === 'Sunday');

            if ($holidays->has($dateStr)) {
                $holidayDays += 1.0;
                continue;
            }

            if ($isWeeklyOff) {
                $weeklyOffDays += 1.0;
                continue;
            }

            $workingDays += 1.0;

            $leaveForDate = $approvedLeaves->first(function ($leave) use ($dateStr) {
                return Carbon::parse($leave->start_date)->toDateString() <= $dateStr
                    && Carbon::parse($leave->end_date)->toDateString() >= $dateStr;
            });

            $isPresentOnDate = $this->isEmployeePresentOnDate(
                $dateStr,
                $metricsByDate,
                $approvedPunchesByDate,
                $approvedWfhDates,
                $approvedOnDutyDates
            );

            if ($leaveForDate) {
                $duration = strtolower(trim((string) ($leaveForDate->duration ?? 'full day')));
                $isHalfDay = in_array($duration, ['half day', 'first half', 'second half', '0.5'], true);
                $leavePortion = $isHalfDay ? 0.5 : 1.0;
                $isPaidLeave = $this->isLeavePaid($leaveForDate);

                if ($isPaidLeave) {
                    $paidLeaveDays += $leavePortion;
                } else {
                    $unpaidLeaveDays += $leavePortion;
                }

                if ($isHalfDay) {
                    if ($isPresentOnDate || (!$hasAttendanceActivity && !$strictPunchRequired)) {
                        $presentDays += 0.5;
                    } else {
                        $unpaidLeaveDays += 0.5;
                    }
                }
                continue;
            }

            if ($isPresentOnDate) {
                $presentDays += 1.0;
            } elseif (!$hasAttendanceActivity && !$strictPunchRequired) {
                $presentDays += 1.0;
            } else {
                $unpaidLeaveDays += 1.0;
            }
        }

        $lopDays = round($unpaidLeaveDays, 2);

        if ($policy === 'working_days') {
            $applicablePayrollDays = max(1.0, round($workingDays, 2));
            $paidDays = round(max(0.0, $presentDays + $paidLeaveDays), 2);
        } elseif ($policy === 'fixed_30') {
            $applicablePayrollDays = 30.0;
            $paidDays = round(max(0.0, 30.0 - $lopDays), 2);
        } else {
            // Default: calendar_days
            $applicablePayrollDays = (float) $calendarDays;
            $paidDays = round($presentDays + $paidLeaveDays + $holidayDays + $weeklyOffDays, 2);
        }

        $prorationFactor = $applicablePayrollDays > 0
            ? min(1.0, max(0.0, $paidDays / $applicablePayrollDays))
            : 0.0;

        return [
            'policy' => $policy,
            'calendar_days' => (float) $calendarDays,
            'working_days' => round($workingDays, 2),
            'present_days' => round($presentDays, 2),
            'paid_leave_days' => round($paidLeaveDays, 2),
            'unpaid_leave_days' => round($unpaidLeaveDays, 2),
            'weekly_off_days' => round($weeklyOffDays, 2),
            'holiday_days' => round($holidayDays, 2),
            'paid_days' => round($paidDays, 2),
            'lop_days' => $lopDays,
            'applicable_payroll_days' => round($applicablePayrollDays, 2),
            'proration_factor' => $prorationFactor,
        ];
    }

    /**
     * Calculate complete payroll run for an EmployeeSalary & PayrollPeriod.
     */
    public function calculatePayrollRun(
        EmployeeSalary $employeeSalary,
        PayrollPeriod $payrollPeriod,
        ?array $attendanceOverride = null,
        ?array $submittedComponents = null,
        ?int $excludePayrollRunId = null
    ): array {
        $periodStart = Carbon::parse($payrollPeriod->period_start)->startOfDay();
        $periodEnd = Carbon::parse($payrollPeriod->period_end)->startOfDay();

        $attendance = $attendanceOverride !== null
            ? $this->normalizeAttendanceOverride($attendanceOverride, $periodStart, $periodEnd, $payrollPeriod->payroll_days_policy)
            : $this->calculateAttendanceAndLop(
                (int) $employeeSalary->employee_id,
                $periodStart,
                $periodEnd,
                $payrollPeriod->payroll_days_policy
            );

        $financialYear = $this->resolveFinancialYear($periodStart);
        $remainingMonths = $this->resolveRemainingFyMonths((int) $payrollPeriod->payroll_month);

        $baseline = $this->calculateFromMonthlyCtc([
            'monthly_ctc' => (float) $employeeSalary->ctc_monthly,
            'salary_structure_id' => $employeeSalary->salary_structure_id,
            'employee_id' => (int) $employeeSalary->employee_id,
            'pf_applicable' => (bool) $employeeSalary->pf_applicable,
            'esi_applicable' => (bool) $employeeSalary->esi_applicable,
            'pt_applicable' => (bool) $employeeSalary->pt_applicable,
            'tds_applicable' => (bool) $employeeSalary->tds_applicable,
            'pt_state' => $employeeSalary->pt_state,
            'tax_regime' => $employeeSalary->tax_regime ?: null,
            'financial_year' => $financialYear,
            'as_of_date' => $periodEnd->toDateString(),
            'remaining_months' => $remainingMonths,
            'exclude_payroll_run_id' => $excludePayrollRunId,
        ]);

        $factor = (float) $attendance['proration_factor'];
        $masterComponents = $this->getMasterComponents();

        // Prorate earnings (if manual submitted components provided, respect non-statutory manual edits)
        $proratedEarnings = [];
        if (!empty($submittedComponents)) {
            foreach ($submittedComponents as $submitted) {
                $comp = $masterComponents->get((int) ($submitted['component_id'] ?? 0));
                if (!$comp) {
                    continue;
                }
                $contribType = $this->resolveContributionType($comp);
                if ($contribType !== 'earning') {
                    continue;
                }
                $amount = round((float) ($submitted['amount'] ?? 0), 2);
                $proratedEarnings[] = [
                    'component_id' => $comp->id,
                    'component_name' => $comp->component_name,
                    'component_type' => 'earning',
                    'monthly_amount' => $amount,
                    'amount' => $amount,
                    'is_pf_applicable' => (bool) $comp->is_pf_applicable,
                    'is_esi_applicable' => (bool) $comp->is_esi_applicable,
                    'is_taxable' => (bool) $comp->is_taxable,
                    'formula_remark' => $submitted['formula_remark'] ?? 'Manual payroll earning',
                ];
            }
        }

        if (empty($proratedEarnings)) {
            foreach ($baseline['earnings'] as $earning) {
                $monthly = (float) $earning['amount'];
                $payable = $factor === 1.0 ? $monthly : round($monthly * $factor, 2);
                $proratedEarnings[] = [
                    'component_id' => $earning['component_id'],
                    'component_name' => $earning['component_name'],
                    'component_type' => 'earning',
                    'monthly_amount' => $monthly,
                    'amount' => $payable,
                    'is_pf_applicable' => $earning['is_pf_applicable'],
                    'is_esi_applicable' => $earning['is_esi_applicable'],
                    'is_taxable' => $earning['is_taxable'],
                    'formula_remark' => $factor === 1.0
                        ? $earning['formula_remark']
                        : $earning['formula_remark'] . " (Prorated {$attendance['paid_days']}/{$attendance['applicable_payroll_days']} days)",
                ];
            }
        }

        $grossEarnings = round(collect($proratedEarnings)->sum('amount'), 2);

        // Statutory calculations on earned wages
        $epfEmployeePercent = $this->numberSetting('PAYROLL_EPF_EMPLOYEE_PERCENT', 12.0);
        $epfEmployerPercent = $this->numberSetting('PAYROLL_EPF_EMPLOYER_PERCENT', 12.0);
        $epfWageCeiling = $this->numberSetting('PAYROLL_EPF_WAGE_CEILING', 15000.0);
        $applyPfCeiling = $this->booleanSetting('PAYROLL_EPF_APPLY_WAGE_CEILING', true);

        $esiEmployeePercent = $this->numberSetting('PAYROLL_ESI_EMPLOYEE_PERCENT', 0.75);
        $esiEmployerPercent = $this->numberSetting('PAYROLL_ESI_EMPLOYER_PERCENT', 3.25);
        $esiWageLimit = $this->numberSetting('PAYROLL_ESI_WAGE_LIMIT', 21000.0);

        $earnedPfWage = collect($proratedEarnings)
            ->where('is_pf_applicable', true)
            ->sum('amount');
        if ($earnedPfWage <= 0) {
            $earnedPfWage = $this->extractNamedAmount($proratedEarnings, ['basic', 'basic salary']);
        }

        $pfApplicable = (bool) $employeeSalary->pf_applicable;
        $epfBase = $pfApplicable
            ? ($applyPfCeiling ? min($earnedPfWage, $epfWageCeiling) : $earnedPfWage)
            : 0.0;
        $employeeEpf = $pfApplicable ? round($epfBase * $epfEmployeePercent / 100, 2) : 0.0;
        $employerEpf = $pfApplicable ? round($epfBase * $epfEmployerPercent / 100, 2) : 0.0;

        // ESI eligibility is based on contractual/baseline gross <= wage limit; contribution is on earned ESI wage
        $esiEligible = (bool) $employeeSalary->esi_applicable
            && $baseline['gross_earnings'] > 0
            && $baseline['gross_earnings'] <= $esiWageLimit;
        $earnedEsiWage = collect($proratedEarnings)
            ->where('is_esi_applicable', true)
            ->sum('amount');
        if ($earnedEsiWage <= 0) {
            $earnedEsiWage = $grossEarnings;
        }
        $employeeEsi = $esiEligible ? round($earnedEsiWage * $esiEmployeePercent / 100, 2) : 0.0;
        $employerEsi = $esiEligible ? round($earnedEsiWage * $esiEmployerPercent / 100, 2) : 0.0;

        // Prorate any non-statutory employer contributions
        $otherEmployerRows = [];
        $otherEmployerTotal = 0.0;
        foreach ($baseline['employer_contributions'] as $empContrib) {
            $name = strtolower(trim((string) $empContrib['component_name']));
            if (str_contains($name, 'epf') || str_contains($name, 'pf') || str_contains($name, 'esi')) {
                continue;
            }
            $monthly = (float) $empContrib['amount'];
            $payable = $factor === 1.0 ? $monthly : round($monthly * $factor, 2);
            $otherEmployerTotal += $payable;
            $otherEmployerRows[] = [
                'component_id' => $empContrib['component_id'],
                'component_name' => $empContrib['component_name'],
                'component_type' => 'employer_contribution',
                'monthly_amount' => $monthly,
                'amount' => $payable,
                'formula_remark' => $empContrib['formula_remark'],
            ];
        }

        // Professional Tax on earned gross
        $ptDetails = $employeeSalary->pt_applicable
            ? $this->calculateProfessionalTax($grossEarnings, $baseline['pt_state'], $periodEnd->toDateString())
            : ['state' => $baseline['pt_state'], 'amount' => 0.0, 'slab' => null];
        $professionalTax = $ptDetails['amount'];

        // TDS projected for FY using current month's earned taxable income + remaining months baseline
        $earnedTaxable = collect($proratedEarnings)->where('is_taxable', true)->sum('amount');
        if ($earnedTaxable <= 0) {
            $earnedTaxable = $grossEarnings;
        }
        $ytdTaxableBeforeThisRun = $this->getYtdGrossEarningsInFy(
            (int) $employeeSalary->employee_id,
            $financialYear,
            $excludePayrollRunId
        );
        $projectedAnnualTaxable = round(
            $ytdTaxableBeforeThisRun
            + $earnedTaxable
            + ($baseline['gross_earnings'] * max(0, $remainingMonths - 1)),
            2
        );

        $tdsDetails = $employeeSalary->tds_applicable
            ? $this->calculateTds([
                'employee_id' => (int) $employeeSalary->employee_id,
                'financial_year' => $financialYear,
                'tax_regime' => $employeeSalary->tax_regime ?: $this->stringSetting('PAYROLL_DEFAULT_TAX_REGIME', 'new'),
                'annual_taxable_income' => $projectedAnnualTaxable,
                'remaining_months' => $remainingMonths,
                'exclude_payroll_run_id' => $excludePayrollRunId,
            ])
            : $this->emptyTdsDetails($financialYear, $employeeSalary->tax_regime ?: 'new');
        $tds = $tdsDetails['monthly_tds'];

        // Manual non-statutory deductions (if submitted via edit) or baseline other deductions
        $otherDeductionRows = [];
        $otherDeductionsTotal = 0.0;
        if (!empty($submittedComponents)) {
            foreach ($submittedComponents as $submitted) {
                $comp = $masterComponents->get((int) ($submitted['component_id'] ?? 0));
                if (!$comp) {
                    continue;
                }
                if ($this->resolveContributionType($comp) !== 'employee_deduction') {
                    continue;
                }
                if ($this->isStatutoryDeductionName(strtolower(trim((string) $comp->component_name)))) {
                    continue;
                }
                $amount = round((float) ($submitted['amount'] ?? 0), 2);
                $otherDeductionsTotal += $amount;
                $otherDeductionRows[] = [
                    'component_id' => $comp->id,
                    'component_name' => $comp->component_name,
                    'component_type' => 'employee_deduction',
                    'monthly_amount' => $amount,
                    'amount' => $amount,
                    'formula_remark' => $submitted['formula_remark'] ?? 'Manual payroll deduction',
                ];
            }
        } else {
            foreach ($baseline['deductions'] as $ded) {
                $name = strtolower(trim((string) $ded['component_name']));
                if ($this->isStatutoryDeductionName($name)) {
                    continue;
                }
                $monthly = (float) $ded['amount'];
                $payable = $factor === 1.0 ? $monthly : round($monthly * $factor, 2);
                $otherDeductionsTotal += $payable;
                $otherDeductionRows[] = [
                    'component_id' => $ded['component_id'],
                    'component_name' => $ded['component_name'],
                    'component_type' => 'employee_deduction',
                    'monthly_amount' => $monthly,
                    'amount' => $payable,
                    'formula_remark' => $ded['formula_remark'],
                ];
            }
        }

        // Assemble component rows for payroll_run_components
        $componentRows = [];
        foreach ($proratedEarnings as $row) {
            $componentRows[] = $row;
        }

        $employerRows = [];
        if ($employerEpf > 0 && ($comp = $this->findComponentByAliases($masterComponents, ['employer epf', 'employer pf']))) {
            $employerRows[] = [
                'component_id' => $comp->id,
                'component_name' => $comp->component_name,
                'component_type' => 'employer_contribution',
                'monthly_amount' => $baseline['employer_epf'],
                'amount' => $employerEpf,
                'formula_remark' => "Employer EPF ({$epfEmployerPercent}% on ₹" . number_format($epfBase, 2) . ')',
            ];
        }
        if ($employerEsi > 0 && ($comp = $this->findComponentByAliases($masterComponents, ['employer esi']))) {
            $employerRows[] = [
                'component_id' => $comp->id,
                'component_name' => $comp->component_name,
                'component_type' => 'employer_contribution',
                'monthly_amount' => $baseline['employer_esi'],
                'amount' => $employerEsi,
                'formula_remark' => "Employer ESI ({$esiEmployerPercent}% on ₹" . number_format($earnedEsiWage, 2) . ')',
            ];
        }
        foreach ($otherEmployerRows as $row) {
            $employerRows[] = $row;
        }

        $deductionRows = [];
        if ($employeeEpf > 0 && ($comp = $this->findComponentByAliases($masterComponents, ['epf', 'pf', 'employee epf', 'employee pf']))) {
            $deductionRows[] = [
                'component_id' => $comp->id,
                'component_name' => $comp->component_name,
                'component_type' => 'employee_deduction',
                'monthly_amount' => $baseline['employee_epf'],
                'amount' => $employeeEpf,
                'formula_remark' => "Employee EPF ({$epfEmployeePercent}% on ₹" . number_format($epfBase, 2) . ')',
            ];
        }
        if ($employeeEsi > 0 && ($comp = $this->findComponentByAliases($masterComponents, ['esi', 'esi employee', 'employee esi']))) {
            $deductionRows[] = [
                'component_id' => $comp->id,
                'component_name' => $comp->component_name,
                'component_type' => 'employee_deduction',
                'monthly_amount' => $baseline['employee_esi'],
                'amount' => $employeeEsi,
                'formula_remark' => "Employee ESI ({$esiEmployeePercent}% on ₹" . number_format($earnedEsiWage, 2) . ')',
            ];
        }
        if ($professionalTax > 0 && ($comp = $this->findComponentByAliases($masterComponents, ['professional tax', 'pt']))) {
            $deductionRows[] = [
                'component_id' => $comp->id,
                'component_name' => $comp->component_name,
                'component_type' => 'employee_deduction',
                'monthly_amount' => $baseline['professional_tax'],
                'amount' => $professionalTax,
                'formula_remark' => "Professional Tax ({$ptDetails['state']})",
            ];
        }
        if ($tds > 0 && ($comp = $this->findComponentByAliases($masterComponents, ['tds']))) {
            $deductionRows[] = [
                'component_id' => $comp->id,
                'component_name' => $comp->component_name,
                'component_type' => 'employee_deduction',
                'monthly_amount' => $baseline['tds'],
                'amount' => $tds,
                'formula_remark' => "Monthly TDS ({$financialYear}, " . strtoupper($tdsDetails['tax_regime']) . ' regime)',
            ];
        }
        foreach ($otherDeductionRows as $row) {
            $deductionRows[] = $row;
        }

        $allComponentRows = array_merge($componentRows, $employerRows, $deductionRows);

        $employerContributionsTotal = round($employerEpf + $employerEsi + $otherEmployerTotal, 2);
        $totalDeductions = round($employeeEpf + $employeeEsi + $professionalTax + $tds + $otherDeductionsTotal, 2);
        $netSalary = round($grossEarnings - $totalDeductions, 2);
        $payableSalary = $netSalary;

        $monthlyCtc = (float) $employeeSalary->ctc_monthly;

        $snapshot = [
            'baseline_monthly_ctc' => $monthlyCtc,
            'baseline_gross' => $baseline['gross_earnings'],
            'baseline_employer_cost' => $baseline['employer_contributions_total'],
            'attendance' => $attendance,
            'prorated_gross' => $grossEarnings,
            'employer_epf' => $employerEpf,
            'employer_esi' => $employerEsi,
            'employer_contributions_total' => $employerContributionsTotal,
            'employee_epf' => $employeeEpf,
            'employee_esi' => $employeeEsi,
            'professional_tax' => $professionalTax,
            'pt_state' => $ptDetails['state'],
            'tds' => $tds,
            'tds_details' => $tdsDetails,
            'total_deductions' => $totalDeductions,
            'net_salary' => $netSalary,
            'ctc_reconciled' => $baseline['ctc_reconciled'],
            'reconciliation_errors' => $baseline['reconciliation_errors'],
        ];

        return [
            'baseline' => $baseline,
            'attendance' => $attendance,
            'ctc_monthly' => $monthlyCtc,
            'gross_earnings' => $grossEarnings,
            'employer_epf' => $employerEpf,
            'employer_esi' => $employerEsi,
            'employer_contributions_total' => $employerContributionsTotal,
            'employee_epf' => $employeeEpf,
            'employee_esi' => $employeeEsi,
            'professional_tax' => $professionalTax,
            'tds' => $tds,
            'total_deductions' => $totalDeductions,
            'net_salary' => $netSalary,
            'payable_salary' => $payableSalary,
            'ctc_reconciled' => $baseline['ctc_reconciled'],
            'reconciliation_errors' => $baseline['reconciliation_errors'],
            'component_rows' => $allComponentRows,
            'calculation_snapshot' => $snapshot,
        ];
    }

    /**
     * Progressive slab-based TDS calculation using configured FY & Regime slabs.
     */
    public function calculateTds(array $context): array
    {
        $financialYear = (string) ($context['financial_year'] ?? $this->resolveFinancialYear(now()));
        $taxRegime = strtolower((string) ($context['tax_regime'] ?? 'new'));
        $annualGross = (float) ($context['annual_taxable_income'] ?? 0);
        $employeeId = !empty($context['employee_id']) ? (int) $context['employee_id'] : null;
        $remainingMonths = max(1, (int) ($context['remaining_months'] ?? 12));
        $excludePayrollRunId = !empty($context['exclude_payroll_run_id']) ? (int) $context['exclude_payroll_run_id'] : null;

        $declaration = ($employeeId && Schema::hasTable('employee_tax_declarations'))
            ? EmployeeTaxDeclaration::query()
                ->where('employee_id', $employeeId)
                ->where('financial_year', $financialYear)
                ->first()
            : null;

        $previousEmployerIncome = (float) ($declaration?->previous_employer_income ?? 0);
        $previousEmployerTds = (float) ($declaration?->previous_tds_deducted ?? 0);
        $investments = $taxRegime === 'old'
            ? (float) (($declaration?->approved_investments > 0) ? $declaration->approved_investments : ($declaration?->declared_investments ?? 0))
            : 0.0;

        $slabs = $this->getTdsSlabs($financialYear, $taxRegime);
        $standardDeduction = (float) ($slabs->first()?->standard_deduction ?? ($taxRegime === 'old' ? 50000 : 75000));
        $cessPercent = (float) ($slabs->first()?->cess_percent ?? $this->numberSetting('PAYROLL_TDS_CESS_PERCENT', 4.0));

        $totalAnnualIncome = max(0.0, $annualGross + $previousEmployerIncome);
        $taxableIncome = max(0.0, $totalAnnualIncome - $standardDeduction - $investments);

        $baseTax = 0.0;
        foreach ($slabs as $slab) {
            $min = (float) $slab->min_income;
            $max = $slab->max_income === null ? null : (float) $slab->max_income;
            $rate = (float) $slab->tax_rate;

            $taxableInSlab = $max === null
                ? max(0.0, $taxableIncome - $min)
                : max(0.0, min($taxableIncome, $max) - $min);

            $baseTax += $taxableInSlab * $rate / 100;
        }

        $cessAmount = round($baseTax * $cessPercent / 100, 2);
        $annualEstimatedTax = round($baseTax + $cessAmount, 2);

        $payrollTdsAlreadyDeducted = $employeeId
            ? $this->getYtdTdsDeductedInFy($employeeId, $financialYear, $excludePayrollRunId)
            : 0.0;
        $previousTdsDeducted = round($previousEmployerTds + $payrollTdsAlreadyDeducted, 2);

        $remainingTax = round(max(0.0, $annualEstimatedTax - $previousTdsDeducted), 2);
        $monthlyTds = round($remainingTax / $remainingMonths, 2);

        return [
            'financial_year' => $financialYear,
            'tax_regime' => $taxRegime,
            'standard_deduction' => round($standardDeduction, 2),
            'previous_employer_income' => round($previousEmployerIncome, 2),
            'eligible_investments' => round($investments, 2),
            'taxable_income' => round($taxableIncome, 2),
            'base_tax' => round($baseTax, 2),
            'cess_percent' => $cessPercent,
            'cess' => $cessAmount,
            'annual_estimated_tax' => $annualEstimatedTax,
            'previous_tds_deducted' => $previousTdsDeducted,
            'remaining_tax' => $remainingTax,
            'remaining_months' => $remainingMonths,
            'monthly_tds' => $monthlyTds,
        ];
    }

    /**
     * State-wise configurable Professional Tax calculation.
     */
    public function calculateProfessionalTax(float $monthlyGross, string $state, ?string $asOfDate = null): array
    {
        if (!Schema::hasTable('professional_tax_slabs') || $monthlyGross <= 0) {
            return ['state' => $state, 'amount' => 0.0, 'slab' => null];
        }

        $date = $asOfDate ?: now()->toDateString();

        $slab = ProfessionalTaxSlab::query()
            ->whereRaw('LOWER(state) = ?', [strtolower(trim($state))])
            ->where('is_active', true)
            ->where(function ($q) use ($date) {
                $q->whereNull('effective_from')->orWhereDate('effective_from', '<=', $date);
            })
            ->where(function ($q) use ($date) {
                $q->whereNull('effective_to')->orWhereDate('effective_to', '>=', $date);
            })
            ->where('min_salary', '<=', $monthlyGross)
            ->where(function ($q) use ($monthlyGross) {
                $q->whereNull('max_salary')->orWhere('max_salary', '>=', $monthlyGross);
            })
            ->orderByDesc('min_salary')
            ->first();

        return [
            'state' => $state,
            'amount' => $slab ? round((float) $slab->tax_amount, 2) : 0.0,
            'slab' => $slab?->toArray(),
        ];
    }

    private function buildEarningAndEmployerPlan(?int $salaryStructureId, Collection $masterComponents): array
    {
        $earnings = [];
        $employerContributions = [];
        $employeeDeductions = [];

        if ($salaryStructureId) {
            $structure = SalaryStructure::with(['components.component'])
                ->where('is_active', 1)
                ->find($salaryStructureId);

            if ($structure && $structure->components->where('is_active', 1)->isNotEmpty()) {
                foreach ($structure->components->where('is_active', 1)->sortBy('display_order') as $structComp) {
                    $comp = $structComp->component;
                    if (!$comp || !$comp->active) {
                        continue;
                    }

                    $calcType = $structComp->calculation_type ?: ($comp->calculation_type ?: 'fixed');
                    $pctOf = strtolower(trim((string) ($structComp->percentage_of ?? $comp->percentage_of ?? '')));
                    $pctValue = $structComp->percentage_value !== null
                        ? (float) $structComp->percentage_value
                        : (float) ($comp->default_value ?? 0);
                    $fixedAmount = (float) ($structComp->amount ?? 0);

                    // Compatibility: if old structure has amount=0 and master component uses percentage/balancing, honor master rule
                    if ($calcType === 'fixed' && $fixedAmount <= 0 && in_array($comp->calculation_type, ['percentage', 'balancing'], true)) {
                        $calcType = $comp->calculation_type;
                        $pctOf = strtolower(trim((string) ($comp->percentage_of ?? '')));
                        $pctValue = (float) ($comp->default_value ?? 0);
                    }

                    // Smart defaults when Salary Structure omits Percentage Of / Fixed Amount
                    $compNameLower = strtolower(trim((string) $comp->component_name));
                    if ($this->isBasicComponent($comp)) {
                        if ($calcType === 'fixed' && $fixedAmount <= 0) {
                            $calcType = 'percentage';
                        }
                        if ($calcType === 'percentage') {
                            $pctOf = $pctOf ?: 'ctc';
                            $pctValue = $this->numberSetting('PAYROLL_BASIC_PERCENT_OF_CTC', 40.0);
                        }
                    } elseif (str_contains($compNameLower, 'hra') || str_contains($compNameLower, 'house rent')) {
                        if ($calcType === 'fixed' && $fixedAmount <= 0) {
                            $calcType = 'percentage';
                        }
                        if ($calcType === 'percentage') {
                            $pctOf = $pctOf ?: 'basic';
                            $pctValue = $this->numberSetting('PAYROLL_HRA_PERCENT_OF_BASIC', 40.0);
                        }
                    } elseif (str_contains($compNameLower, 'special')) {
                        if ($calcType === 'fixed' && $fixedAmount <= 0) {
                            $calcType = 'balancing';
                        }
                    } elseif ($calcType === 'percentage' && $pctOf === '') {
                        $pctOf = 'ctc';
                    }

                    $entry = [
                        'component' => $comp,
                        'calculation_type' => $calcType,
                        'percentage_of' => $pctOf,
                        'value' => $pctValue,
                        'amount' => $fixedAmount,
                    ];

                    $contribType = $this->resolveContributionType($comp);
                    if ($contribType === 'employer_contribution') {
                        $employerContributions[] = $entry;
                    } elseif ($contribType === 'employee_deduction') {
                        $employeeDeductions[] = $entry;
                    } else {
                        $earnings[] = $entry;
                    }
                }
            }
        }

        // Default automatic CTC rules when no structure is selected or structure has no earning rows
        if (empty($earnings)) {
            $basicPercent = $this->numberSetting('PAYROLL_BASIC_PERCENT_OF_CTC', 40.0);
            $hraPercent = $this->numberSetting('PAYROLL_HRA_PERCENT_OF_BASIC', 40.0);

            if ($basic = $this->findComponentByAliases($masterComponents, ['basic', 'basic salary'])) {
                $earnings[] = [
                    'component' => $basic,
                    'calculation_type' => 'percentage',
                    'percentage_of' => 'ctc',
                    'value' => $basicPercent,
                    'amount' => 0.0,
                ];
            }

            if ($hra = $this->findComponentByAliases($masterComponents, ['hra', 'house rent allowance'])) {
                $earnings[] = [
                    'component' => $hra,
                    'calculation_type' => 'percentage',
                    'percentage_of' => 'basic',
                    'value' => $hraPercent,
                    'amount' => 0.0,
                ];
            }

            if ($special = $this->findComponentByAliases($masterComponents, ['special allowance'])) {
                $earnings[] = [
                    'component' => $special,
                    'calculation_type' => 'balancing',
                    'percentage_of' => 'ctc_remainder',
                    'value' => 0.0,
                    'amount' => 0.0,
                ];
            }
        }

        return [
            'earnings' => $earnings,
            'employer_contributions' => $employerContributions,
            'employee_deductions' => $employeeDeductions,
        ];
    }

    private function getMasterComponents(): Collection
    {
        if (!Schema::hasTable('salary_components_list')) {
            return collect();
        }

        return SalaryComponentsList::query()
            ->where('active', true)
            ->orderBy('display_order')
            ->orderBy('id')
            ->get()
            ->keyBy('id');
    }

    private function findComponentByAliases(Collection $masterComponents, array $aliases): ?SalaryComponentsList
    {
        $normalizedAliases = array_map('strtolower', $aliases);

        foreach ($normalizedAliases as $alias) {
            $match = $masterComponents->first(function ($item) use ($alias) {
                return strtolower(trim((string) $item->component_name)) === $alias;
            });
            if ($match) {
                return $match;
            }
        }

        return null;
    }

    private function resolveContributionType(SalaryComponentsList $component): string
    {
        if (!empty($component->contribution_type)) {
            return (string) $component->contribution_type;
        }

        $name = strtolower(trim((string) $component->component_name));
        if ($component->type === 'employer_contribution' || str_contains($name, 'employer')) {
            return 'employer_contribution';
        }

        return $component->type === 'deduction' ? 'employee_deduction' : 'earning';
    }

    private function isBasicComponent(SalaryComponentsList $component): bool
    {
        $name = strtolower(trim((string) $component->component_name));
        return in_array($name, ['basic', 'basic salary'], true);
    }

    private function isHraComponent(SalaryComponentsList $component): bool
    {
        $name = strtolower(trim((string) $component->component_name));
        return in_array($name, ['hra', 'house rent allowance'], true);
    }

    private function isStatutoryDeductionName(string $name): bool
    {
        return in_array($name, [
            'epf',
            'pf',
            'employee epf',
            'employee pf',
            'esi',
            'esi employee',
            'employee esi',
            'professional tax',
            'pt',
            'tds',
        ], true);
    }

    private function extractNamedAmount(array $rows, array $aliases): float
    {
        $normalized = array_map('strtolower', $aliases);
        foreach ($rows as $row) {
            if (in_array(strtolower(trim((string) $row['component_name'])), $normalized, true)) {
                return round((float) $row['amount'], 2);
            }
        }
        return 0.0;
    }

    private function extractOtherEarnings(array $rows): float
    {
        $excluded = ['basic', 'basic salary', 'hra', 'house rent allowance', 'special allowance'];
        $total = 0.0;
        foreach ($rows as $row) {
            if (!in_array(strtolower(trim((string) $row['component_name'])), $excluded, true)) {
                $total += (float) $row['amount'];
            }
        }
        return round($total, 2);
    }

    private function resolveEmployeePtState(?int $employeeId, ?string $explicitState): string
    {
        if (!empty(trim((string) $explicitState))) {
            return trim((string) $explicitState);
        }

        if ($employeeId && Schema::hasTable('users')) {
            if (Schema::hasColumn('users', 'branch_id') && Schema::hasTable('branches')) {
                $user = User::with('branch')->find($employeeId);
                if (!empty($user?->branch?->state)) {
                    return trim((string) $user->branch->state);
                }
            }
        }

        return $this->stringSetting('PAYROLL_DEFAULT_PT_STATE', 'Maharashtra');
    }

    private function getTdsSlabs(string $financialYear, string $taxRegime): Collection
    {
        if (Schema::hasTable('tds_tax_slabs')) {
            $slabs = TdsTaxSlab::query()
                ->where('financial_year', $financialYear)
                ->where('tax_regime', $taxRegime)
                ->where('is_active', true)
                ->orderBy('display_order')
                ->orderBy('min_income')
                ->get();

            if ($slabs->isNotEmpty()) {
                return $slabs;
            }

            // Fallback to latest active configured FY for this regime
            $fallbackFy = TdsTaxSlab::query()
                ->where('tax_regime', $taxRegime)
                ->where('is_active', true)
                ->orderByDesc('financial_year')
                ->value('financial_year');

            if ($fallbackFy) {
                return TdsTaxSlab::query()
                    ->where('financial_year', $fallbackFy)
                    ->where('tax_regime', $taxRegime)
                    ->where('is_active', true)
                    ->orderBy('display_order')
                    ->orderBy('min_income')
                    ->get();
            }
        }

        // Ultimate fallback if table is unseeded
        $defaultNew = [
            (object) ['standard_deduction' => 75000, 'min_income' => 0, 'max_income' => 400000, 'tax_rate' => 0, 'cess_percent' => 4],
            (object) ['standard_deduction' => 75000, 'min_income' => 400000, 'max_income' => 800000, 'tax_rate' => 5, 'cess_percent' => 4],
            (object) ['standard_deduction' => 75000, 'min_income' => 800000, 'max_income' => 1200000, 'tax_rate' => 10, 'cess_percent' => 4],
            (object) ['standard_deduction' => 75000, 'min_income' => 1200000, 'max_income' => 1600000, 'tax_rate' => 15, 'cess_percent' => 4],
            (object) ['standard_deduction' => 75000, 'min_income' => 1600000, 'max_income' => 2000000, 'tax_rate' => 20, 'cess_percent' => 4],
            (object) ['standard_deduction' => 75000, 'min_income' => 2000000, 'max_income' => 2400000, 'tax_rate' => 25, 'cess_percent' => 4],
            (object) ['standard_deduction' => 75000, 'min_income' => 2400000, 'max_income' => null, 'tax_rate' => 30, 'cess_percent' => 4],
        ];

        return collect($defaultNew);
    }

    private function emptyTdsDetails(string $financialYear, string $taxRegime): array
    {
        return [
            'financial_year' => $financialYear,
            'tax_regime' => $taxRegime,
            'standard_deduction' => 0.0,
            'previous_employer_income' => 0.0,
            'eligible_investments' => 0.0,
            'taxable_income' => 0.0,
            'base_tax' => 0.0,
            'cess_percent' => 0.0,
            'cess' => 0.0,
            'annual_estimated_tax' => 0.0,
            'previous_tds_deducted' => 0.0,
            'remaining_tax' => 0.0,
            'remaining_months' => 12,
            'monthly_tds' => 0.0,
        ];
    }

    private function getYtdTdsDeductedInFy(int $employeeId, string $financialYear, ?int $excludePayrollRunId = null): float
    {
        if (!Schema::hasTable('payroll_runs') || !Schema::hasTable('payroll_periods') || !Schema::hasTable('payroll_run_components')) {
            return 0.0;
        }

        [$startYear, $endYear] = $this->parseFyYears($financialYear);

        $runIds = PayrollRun::query()
            ->where('employee_id', $employeeId)
            ->when($excludePayrollRunId, fn ($q) => $q->where('id', '!=', $excludePayrollRunId))
            ->whereHas('payrollPeriod', function ($q) use ($startYear, $endYear) {
                $q->where(function ($sub) use ($startYear, $endYear) {
                    $sub->where('payroll_year', $startYear)->where('payroll_month', '>=', 4);
                })->orWhere(function ($sub) use ($endYear) {
                    $sub->where('payroll_year', $endYear)->where('payroll_month', '<=', 3);
                });
            })
            ->pluck('id');

        if ($runIds->isEmpty()) {
            return 0.0;
        }

        $tdsComponentIds = SalaryComponentsList::query()
            ->whereRaw('LOWER(TRIM(component_name)) = ?', ['tds'])
            ->pluck('id');

        if ($tdsComponentIds->isEmpty()) {
            return 0.0;
        }

        return (float) DB::table('payroll_run_components')
            ->whereIn('payroll_run_id', $runIds)
            ->whereIn('component_id', $tdsComponentIds)
            ->sum('amount');
    }

    private function getYtdGrossEarningsInFy(int $employeeId, string $financialYear, ?int $excludePayrollRunId = null): float
    {
        if (!Schema::hasTable('payroll_runs') || !Schema::hasTable('payroll_periods')) {
            return 0.0;
        }

        [$startYear, $endYear] = $this->parseFyYears($financialYear);

        return (float) PayrollRun::query()
            ->where('employee_id', $employeeId)
            ->when($excludePayrollRunId, fn ($q) => $q->where('id', '!=', $excludePayrollRunId))
            ->whereHas('payrollPeriod', function ($q) use ($startYear, $endYear) {
                $q->where(function ($sub) use ($startYear, $endYear) {
                    $sub->where('payroll_year', $startYear)->where('payroll_month', '>=', 4);
                })->orWhere(function ($sub) use ($endYear) {
                    $sub->where('payroll_year', $endYear)->where('payroll_month', '<=', 3);
                });
            })
            ->sum('gross_earnings');
    }

    private function parseFyYears(string $financialYear): array
    {
        $parts = explode('-', $financialYear);
        $startYear = (int) ($parts[0] ?? now()->year);
        $endYear = $startYear + 1;
        return [$startYear, $endYear];
    }

    public function resolveFinancialYear(Carbon $date): string
    {
        $startYear = $date->month >= 4 ? $date->year : ($date->year - 1);
        $endShort = substr((string) ($startYear + 1), -2);
        return "{$startYear}-{$endShort}";
    }

    private function resolveRemainingFyMonths(int $payrollMonth): int
    {
        // April = 12 months left, ..., March = 1 month left
        return $payrollMonth >= 4
            ? (16 - $payrollMonth)
            : (4 - $payrollMonth);
    }

    private function isEmployeePresentOnDate(
        string $dateStr,
        Collection $metricsByDate,
        Collection $approvedPunchesByDate,
        Collection $approvedWfhDates,
        Collection $approvedOnDutyDates
    ): bool {
        if ($metric = $metricsByDate->get($dateStr)) {
            if (
                (float) ($metric->avg_hours ?? 0) > 0
                || (float) ($metric->punch_hours ?? 0) > 0
                || (float) ($metric->on_duty_hours ?? 0) > 0
                || strtolower((string) ($metric->wfh ?? '')) === 'yes'
                || strtolower((string) ($metric->comp_off ?? '')) === 'yes'
            ) {
                return true;
            }
        }

        return $approvedPunchesByDate->has($dateStr)
            || $approvedWfhDates->has($dateStr)
            || $approvedOnDutyDates->has($dateStr);
    }

    private function isLeavePaid(LeaveRequest $leave): bool
    {
        if ((float) ($leave->lwp_days ?? 0) > 0 && (float) ($leave->paid_days ?? 0) <= 0) {
            return false;
        }

        if ($leave->leaveType !== null) {
            return (bool) $leave->leaveType->paid;
        }

        return (float) ($leave->paid_days ?? 0) > 0;
    }

    private function normalizeAttendanceOverride(array $override, Carbon $periodStart, Carbon $periodEnd, ?string $policyOverride): array
    {
        $policy = $policyOverride ?: $this->stringSetting('PAYROLL_DAYS_BASIS', 'calendar_days');
        $periodStart = $periodStart->copy()->startOfDay();
        $periodEnd = $periodEnd->copy()->startOfDay();
        $calendarDays = (int) round($periodStart->diffInDays($periodEnd)) + 1;

        $workingDays = (float) ($override['working_days'] ?? $calendarDays);
        $presentDays = (float) ($override['present_days'] ?? $workingDays);
        $paidLeaveDays = (float) ($override['paid_leave_days'] ?? 0);
        $unpaidLeaveDays = (float) ($override['unpaid_leave_days'] ?? ($override['lop_days'] ?? 0));
        $weeklyOffDays = (float) ($override['weekly_off_days'] ?? 0);
        $holidayDays = (float) ($override['holiday_days'] ?? 0);
        $lopDays = (float) ($override['lop_days'] ?? $unpaidLeaveDays);
        $paidDays = (float) ($override['paid_days'] ?? max(0, $calendarDays - $lopDays));

        $applicablePayrollDays = $policy === 'working_days'
            ? max(1.0, $workingDays)
            : ($policy === 'fixed_30' ? 30.0 : (float) $calendarDays);

        $prorationFactor = $applicablePayrollDays > 0
            ? min(1.0, max(0.0, $paidDays / $applicablePayrollDays))
            : 0.0;

        return [
            'policy' => $policy,
            'calendar_days' => (float) $calendarDays,
            'working_days' => round($workingDays, 2),
            'present_days' => round($presentDays, 2),
            'paid_leave_days' => round($paidLeaveDays, 2),
            'unpaid_leave_days' => round($unpaidLeaveDays, 2),
            'weekly_off_days' => round($weeklyOffDays, 2),
            'holiday_days' => round($holidayDays, 2),
            'paid_days' => round($paidDays, 2),
            'lop_days' => round($lopDays, 2),
            'applicable_payroll_days' => round($applicablePayrollDays, 2),
            'proration_factor' => $prorationFactor,
        ];
    }

    public function numberSetting(string $name, float $default): float
    {
        $value = $this->settingValue($name);
        return $value === null || $value === '' ? $default : (float) $value;
    }

    public function stringSetting(string $name, string $default): string
    {
        $value = $this->settingValue($name);
        return $value === null || $value === '' ? $default : (string) $value;
    }

    public function booleanSetting(string $name, bool $default): bool
    {
        $value = $this->settingValue($name);
        if ($value === null || $value === '') {
            return $default;
        }
        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * Format currency amount into Indian numbering system words (e.g. Rupees Forty Six Thousand Two Hundred Only).
     */
    public function amountInWordsIndian(float $amount): string
    {
        $amount = round(max(0, $amount), 2);
        $rupees = (int) floor($amount);
        $paise = (int) round(($amount - $rupees) * 100);

        $rupeeWords = $rupees === 0 ? 'Zero' : $this->integerToIndianWords($rupees);
        $result = 'Rupees ' . $rupeeWords;

        if ($paise > 0) {
            $result .= ' and ' . $this->integerToIndianWords($paise) . ' Paise';
        }

        return $result . ' Only';
    }

    private function integerToIndianWords(int $number): string
    {
        $ones = [
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
            6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
            11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
            15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
        ];
        $tens = [
            2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
            6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
        ];

        $twoDigits = function (int $n) use ($ones, $tens): string {
            if ($n < 20) {
                return $ones[$n];
            }
            return trim($tens[(int) floor($n / 10)] . ' ' . $ones[$n % 10]);
        };

        $parts = [];
        $crore = (int) floor($number / 10000000);
        $number %= 10000000;
        $lakh = (int) floor($number / 100000);
        $number %= 100000;
        $thousand = (int) floor($number / 1000);
        $number %= 1000;
        $hundred = (int) floor($number / 100);
        $remainder = $number % 100;

        if ($crore > 0) {
            $parts[] = ($crore >= 100 ? $this->integerToIndianWords($crore) : $twoDigits($crore)) . ' Crore';
        }
        if ($lakh > 0) {
            $parts[] = $twoDigits($lakh) . ' Lakh';
        }
        if ($thousand > 0) {
            $parts[] = $twoDigits($thousand) . ' Thousand';
        }
        if ($hundred > 0) {
            $parts[] = $ones[$hundred] . ' Hundred';
        }
        if ($remainder > 0) {
            $parts[] = $twoDigits($remainder);
        }

        return trim(implode(' ', $parts));
    }

    private function settingValue(string $name)
    {
        if (Schema::hasTable('settings')) {
            $value = DB::table('settings')->where('param_name', $name)->value('param_value');
            if ($value !== null) {
                return $value;
            }
        }

        if (Schema::hasTable('system_settings')) {
            $value = DB::table('system_settings')->where('setting_parameter', $name)->value('setting_value');
            if ($value !== null) {
                $decoded = json_decode((string) $value, true);
                if (is_array($decoded) && count($decoded) === 1) {
                    return $decoded[0];
                }
                return $value;
            }
        }

        return null;
    }
}
