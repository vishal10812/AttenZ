<?php

namespace App\Services;

class StatutoryPayrollCalculator
{
    public function __construct(protected ?PayrollCalculationService $payrollCalculationService = null)
    {
        $this->payrollCalculationService = $payrollCalculationService ?? app(PayrollCalculationService::class);
    }

    public function calculate(array $context): array
    {
        $salary = (float) ($context['gross_salary'] ?? 0);
        $annualCtc = (float) ($context['ctc_annual'] ?? ($salary * 12));

        $epfApplicable = (bool) ($context['pf_applicable'] ?? false);
        $esiApplicable = (bool) ($context['esi_applicable'] ?? false);
        $tdsApplicable = (bool) ($context['tds_applicable'] ?? false);
        $ptApplicable = (bool) ($context['pt_applicable'] ?? false);

        $pfWage = (float) ($context['pf_wage'] ?? 0);
        $epfEmployeePercent = $this->payrollCalculationService->numberSetting('PAYROLL_EPF_EMPLOYEE_PERCENT', 12);
        $epfEmployerPercent = $this->payrollCalculationService->numberSetting('PAYROLL_EPF_EMPLOYER_PERCENT', 12);
        $epfWageCeiling = $this->payrollCalculationService->numberSetting('PAYROLL_EPF_WAGE_CEILING', 15000);
        $applyPfCeiling = $this->payrollCalculationService->booleanSetting('PAYROLL_EPF_APPLY_WAGE_CEILING', true);

        $basePf = $pfWage > 0 ? $pfWage : $salary;
        $epfBase = $epfApplicable ? ($applyPfCeiling ? min($basePf, $epfWageCeiling) : $basePf) : 0.0;
        $epf = $epfApplicable ? round($epfBase * $epfEmployeePercent / 100, 2) : 0.0;

        $esiEmployeePercent = $this->payrollCalculationService->numberSetting('PAYROLL_ESI_EMPLOYEE_PERCENT', 0.75);
        $esiEmployerPercent = $this->payrollCalculationService->numberSetting('PAYROLL_ESI_EMPLOYER_PERCENT', 3.25);
        $esiWageLimit = $this->payrollCalculationService->numberSetting('PAYROLL_ESI_WAGE_LIMIT', 21000);
        $esiEligible = $esiApplicable && $salary > 0 && $salary <= $esiWageLimit;
        $esi = $esiEligible ? round($salary * $esiEmployeePercent / 100, 2) : 0.0;

        $tds = 0.0;
        if ($tdsApplicable) {
            $tdsDetails = $this->payrollCalculationService->calculateTds([
                'annual_taxable_income' => $annualCtc,
                'tax_regime' => $context['tax_regime'] ?? $this->payrollCalculationService->stringSetting('PAYROLL_DEFAULT_TAX_REGIME', 'new'),
                'financial_year' => $context['financial_year'] ?? $this->payrollCalculationService->resolveFinancialYear(now()),
                'employee_id' => $context['employee_id'] ?? null,
            ]);
            $tds = $tdsDetails['monthly_tds'];
        }

        $pt = 0.0;
        if ($ptApplicable) {
            $ptState = $context['pt_state'] ?? $this->payrollCalculationService->stringSetting('PAYROLL_DEFAULT_PT_STATE', 'Maharashtra');
            $ptDetails = $this->payrollCalculationService->calculateProfessionalTax($salary, $ptState);
            $pt = $ptDetails['amount'];
        }

        return [
            'epf' => $epf,
            'esi' => $esi,
            'pt' => $pt,
            'tds' => $tds,
            'epf_base' => $epfBase,
            'esi_base' => $esiEligible ? $salary : 0.0,
            'total_deductions' => round($epf + $esi + $pt + $tds, 2),
            'employer_epf' => $epfApplicable ? round($epfBase * $epfEmployerPercent / 100, 2) : 0.0,
            'employer_esi' => $esiEligible ? round($salary * $esiEmployerPercent / 100, 2) : 0.0,
        ];
    }
}
