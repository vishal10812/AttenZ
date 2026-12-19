<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PayrollDefaultsSeeder
{
    public function seed(): void
    {
        $this->seedSettings();
        $this->seedComponents();
        $this->seedTdsSlabs();
        $this->seedProfessionalTaxSlabs();
    }

    private function seedSettings(): void
    {
        $defaults = [
            'PAYROLL_BASIC_PERCENT_OF_CTC' => ['40', 'Default Basic Salary percentage of Monthly CTC'],
            'PAYROLL_HRA_PERCENT_OF_BASIC' => ['40', 'Default HRA percentage of Basic Salary'],
            'PAYROLL_EPF_EMPLOYEE_PERCENT' => ['12', 'Employee EPF contribution percentage'],
            'PAYROLL_EPF_EMPLOYER_PERCENT' => ['12', 'Employer EPF contribution percentage'],
            'PAYROLL_EPF_WAGE_CEILING' => ['15000', 'Statutory PF monthly wage ceiling'],
            'PAYROLL_EPF_APPLY_WAGE_CEILING' => ['1', 'Apply PF wage ceiling (1=Yes, 0=No)'],
            'PAYROLL_ESI_EMPLOYEE_PERCENT' => ['0.75', 'Employee ESI contribution percentage'],
            'PAYROLL_ESI_EMPLOYER_PERCENT' => ['3.25', 'Employer ESI contribution percentage'],
            'PAYROLL_ESI_WAGE_LIMIT' => ['21000', 'Monthly gross wage limit for ESI eligibility'],
            'PAYROLL_TDS_CESS_PERCENT' => ['4', 'Health and Education Cess percentage on TDS'],
            'PAYROLL_DEFAULT_TAX_REGIME' => ['new', 'Default TDS tax regime (new/old)'],
            'PAYROLL_DEFAULT_PT_STATE' => ['Maharashtra', 'Fallback state for Professional Tax'],
            'PAYROLL_DAYS_BASIS' => ['calendar_days', 'Payroll day proration basis (calendar_days/working_days/fixed_30)'],
            'PAYROLL_STRICT_PUNCH_REQUIRED' => ['0', 'Require attendance punches on working days when no punches exist (1=Yes, 0=No)'],
            'PAYROLL_COMPANY_NAME' => ['UNIBS', 'Company name displayed on Salary Slips'],
            'PAYROLL_COMPANY_SUBTITLE' => ['Human Resources & Payroll', 'Subtitle displayed on Salary Slips'],
            'PAYROLL_SLIP_FOOTER_NOTE' => ['This is a system generated salary slip and does not require a signature.', 'Footer note displayed on Salary Slips'],
        ];

        if (Schema::hasTable('settings')) {
            foreach ($defaults as $key => [$value, $description]) {
                $exists = DB::table('settings')->where('param_name', $key)->exists();
                if (!$exists) {
                    DB::table('settings')->insert([
                        'param_name' => $key,
                        'param_value' => $value,
                        'description' => $description,
                        'updated_by' => 'system',
                    ]);
                }
            }
        }
    }

    private function seedComponents(): void
    {
        if (!Schema::hasTable('salary_components_list')) {
            return;
        }

        $now = now();

        $masterComponents = [
            [
                'component_name' => 'Basic',
                'aliases' => ['basic', 'basic salary'],
                'type' => 'earning',
                'contribution_type' => 'earning',
                'included_in_ctc' => true,
                'deduct_from_net_salary' => false,
                'calculation_type' => 'percentage',
                'calculation_basis' => 'percentage_of_ctc',
                'percentage_of' => 'ctc',
                'default_value' => 40,
                'display_order' => 1,
                'is_taxable' => true,
                'is_pf_applicable' => true,
                'is_esi_applicable' => true,
            ],
            [
                'component_name' => 'HRA',
                'aliases' => ['hra', 'house rent allowance'],
                'type' => 'earning',
                'contribution_type' => 'earning',
                'included_in_ctc' => true,
                'deduct_from_net_salary' => false,
                'calculation_type' => 'percentage',
                'calculation_basis' => 'percentage_of_basic',
                'percentage_of' => 'basic',
                'default_value' => 40,
                'display_order' => 2,
                'is_taxable' => true,
                'is_pf_applicable' => false,
                'is_esi_applicable' => true,
            ],
            [
                'component_name' => 'Special Allowance',
                'aliases' => ['special allowance'],
                'type' => 'earning',
                'contribution_type' => 'earning',
                'included_in_ctc' => true,
                'deduct_from_net_salary' => false,
                'calculation_type' => 'balancing',
                'calculation_basis' => 'balancing',
                'percentage_of' => 'ctc_remainder',
                'default_value' => 0,
                'display_order' => 3,
                'is_taxable' => true,
                'is_pf_applicable' => false,
                'is_esi_applicable' => true,
            ],
            [
                'component_name' => 'Employer EPF',
                'aliases' => ['employer epf', 'employer pf'],
                'type' => 'employer_contribution',
                'contribution_type' => 'employer_contribution',
                'included_in_ctc' => true,
                'deduct_from_net_salary' => false,
                'calculation_type' => 'statutory',
                'calculation_basis' => 'statutory_employer_epf',
                'percentage_of' => 'pf_wage',
                'default_value' => 12,
                'display_order' => 10,
                'is_taxable' => false,
                'is_pf_applicable' => false,
                'is_esi_applicable' => false,
            ],
            [
                'component_name' => 'Employer ESI',
                'aliases' => ['employer esi'],
                'type' => 'employer_contribution',
                'contribution_type' => 'employer_contribution',
                'included_in_ctc' => true,
                'deduct_from_net_salary' => false,
                'calculation_type' => 'statutory',
                'calculation_basis' => 'statutory_employer_esi',
                'percentage_of' => 'gross',
                'default_value' => 3.25,
                'display_order' => 11,
                'is_taxable' => false,
                'is_pf_applicable' => false,
                'is_esi_applicable' => false,
            ],
            [
                'component_name' => 'EPF',
                'aliases' => ['epf', 'pf', 'employee epf', 'employee pf'],
                'type' => 'deduction',
                'contribution_type' => 'employee_deduction',
                'included_in_ctc' => false,
                'deduct_from_net_salary' => true,
                'calculation_type' => 'statutory',
                'calculation_basis' => 'statutory_employee_epf',
                'percentage_of' => 'pf_wage',
                'default_value' => 12,
                'display_order' => 20,
                'is_taxable' => false,
                'is_pf_applicable' => false,
                'is_esi_applicable' => false,
            ],
            [
                'component_name' => 'ESI',
                'aliases' => ['esi', 'esi employee', 'employee esi'],
                'type' => 'deduction',
                'contribution_type' => 'employee_deduction',
                'included_in_ctc' => false,
                'deduct_from_net_salary' => true,
                'calculation_type' => 'statutory',
                'calculation_basis' => 'statutory_employee_esi',
                'percentage_of' => 'gross',
                'default_value' => 0.75,
                'display_order' => 21,
                'is_taxable' => false,
                'is_pf_applicable' => false,
                'is_esi_applicable' => false,
            ],
            [
                'component_name' => 'Professional Tax',
                'aliases' => ['professional tax', 'pt'],
                'type' => 'deduction',
                'contribution_type' => 'employee_deduction',
                'included_in_ctc' => false,
                'deduct_from_net_salary' => true,
                'calculation_type' => 'statutory',
                'calculation_basis' => 'statutory_pt',
                'percentage_of' => 'gross',
                'default_value' => 0,
                'display_order' => 22,
                'is_taxable' => false,
                'is_pf_applicable' => false,
                'is_esi_applicable' => false,
            ],
            [
                'component_name' => 'TDS',
                'aliases' => ['tds'],
                'type' => 'deduction',
                'contribution_type' => 'employee_deduction',
                'included_in_ctc' => false,
                'deduct_from_net_salary' => true,
                'calculation_type' => 'statutory',
                'calculation_basis' => 'statutory_tds',
                'percentage_of' => 'taxable_income',
                'default_value' => 0,
                'display_order' => 23,
                'is_taxable' => false,
                'is_pf_applicable' => false,
                'is_esi_applicable' => false,
            ],
        ];

        $existing = DB::table('salary_components_list')->get();

        foreach ($masterComponents as $definition) {
            $match = $existing->first(function ($row) use ($definition) {
                return in_array(strtolower(trim((string) $row->component_name)), $definition['aliases'], true);
            });

            if ($match) {
                $updates = [
                    'contribution_type' => $definition['contribution_type'],
                    'included_in_ctc' => $definition['included_in_ctc'] ? 1 : 0,
                    'deduct_from_net_salary' => $definition['deduct_from_net_salary'] ? 1 : 0,
                ];

                if (empty($match->calculation_basis)) {
                    $updates['calculation_basis'] = $definition['calculation_basis'];
                }

                // Ensure Basic has PF enabled and earnings are ESI-eligible when newly upgraded
                if ($definition['component_name'] === 'Basic' && !$match->is_pf_applicable) {
                    $updates['is_pf_applicable'] = 1;
                }

                if ($definition['contribution_type'] === 'earning' && !$match->is_esi_applicable) {
                    $updates['is_esi_applicable'] = 1;
                }

                if (
                    $definition['component_name'] === 'Special Allowance'
                    && $match->calculation_type === 'fixed'
                    && empty($match->calculation_basis)
                ) {
                    $updates['calculation_type'] = 'balancing';
                    $updates['calculation_basis'] = 'balancing';
                    $updates['percentage_of'] = 'ctc_remainder';
                }

                DB::table('salary_components_list')->where('id', $match->id)->update($updates);
            } else {
                DB::table('salary_components_list')->insert([
                    'component_name' => $definition['component_name'],
                    'type' => $definition['type'],
                    'contribution_type' => $definition['contribution_type'],
                    'included_in_ctc' => $definition['included_in_ctc'] ? 1 : 0,
                    'deduct_from_net_salary' => $definition['deduct_from_net_salary'] ? 1 : 0,
                    'calculation_type' => $definition['calculation_type'],
                    'calculation_basis' => $definition['calculation_basis'],
                    'percentage_of' => $definition['percentage_of'],
                    'default_value' => $definition['default_value'],
                    'display_order' => $definition['display_order'],
                    'is_taxable' => $definition['is_taxable'] ? 1 : 0,
                    'is_pf_applicable' => $definition['is_pf_applicable'] ? 1 : 0,
                    'is_esi_applicable' => $definition['is_esi_applicable'] ? 1 : 0,
                    'active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    private function seedTdsSlabs(): void
    {
        if (!Schema::hasTable('tds_tax_slabs') || DB::table('tds_tax_slabs')->exists()) {
            return;
        }

        $now = now();
        $years = ['2025-26', '2026-27'];

        $newSlabs = [
            ['min' => 0, 'max' => 400000, 'rate' => 0],
            ['min' => 400000, 'max' => 800000, 'rate' => 5],
            ['min' => 800000, 'max' => 1200000, 'rate' => 10],
            ['min' => 1200000, 'max' => 1600000, 'rate' => 15],
            ['min' => 1600000, 'max' => 2000000, 'rate' => 20],
            ['min' => 2000000, 'max' => 2400000, 'rate' => 25],
            ['min' => 2400000, 'max' => null, 'rate' => 30],
        ];

        $oldSlabs = [
            ['min' => 0, 'max' => 250000, 'rate' => 0],
            ['min' => 250000, 'max' => 500000, 'rate' => 5],
            ['min' => 500000, 'max' => 1000000, 'rate' => 20],
            ['min' => 1000000, 'max' => null, 'rate' => 30],
        ];

        $rows = [];
        foreach ($years as $fy) {
            foreach ($newSlabs as $index => $slab) {
                $rows[] = [
                    'financial_year' => $fy,
                    'tax_regime' => 'new',
                    'standard_deduction' => 75000,
                    'min_income' => $slab['min'],
                    'max_income' => $slab['max'],
                    'tax_rate' => $slab['rate'],
                    'cess_percent' => 4,
                    'display_order' => $index + 1,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach ($oldSlabs as $index => $slab) {
                $rows[] = [
                    'financial_year' => $fy,
                    'tax_regime' => 'old',
                    'standard_deduction' => 50000,
                    'min_income' => $slab['min'],
                    'max_income' => $slab['max'],
                    'tax_rate' => $slab['rate'],
                    'cess_percent' => 4,
                    'display_order' => $index + 1,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('tds_tax_slabs')->insert($rows);
    }

    private function seedProfessionalTaxSlabs(): void
    {
        if (!Schema::hasTable('professional_tax_slabs') || DB::table('professional_tax_slabs')->exists()) {
            return;
        }

        $now = now();
        $rows = [
            // Maharashtra
            ['state' => 'Maharashtra', 'min_salary' => 0, 'max_salary' => 7500, 'tax_amount' => 0],
            ['state' => 'Maharashtra', 'min_salary' => 7500.01, 'max_salary' => 10000, 'tax_amount' => 175],
            ['state' => 'Maharashtra', 'min_salary' => 10000.01, 'max_salary' => null, 'tax_amount' => 200],
            // Karnataka
            ['state' => 'Karnataka', 'min_salary' => 0, 'max_salary' => 24999.99, 'tax_amount' => 0],
            ['state' => 'Karnataka', 'min_salary' => 25000, 'max_salary' => null, 'tax_amount' => 200],
            // Gujarat
            ['state' => 'Gujarat', 'min_salary' => 0, 'max_salary' => 12000, 'tax_amount' => 0],
            ['state' => 'Gujarat', 'min_salary' => 12000.01, 'max_salary' => null, 'tax_amount' => 200],
            // West Bengal
            ['state' => 'West Bengal', 'min_salary' => 0, 'max_salary' => 10000, 'tax_amount' => 0],
            ['state' => 'West Bengal', 'min_salary' => 10000.01, 'max_salary' => 15000, 'tax_amount' => 110],
            ['state' => 'West Bengal', 'min_salary' => 15000.01, 'max_salary' => 25000, 'tax_amount' => 130],
            ['state' => 'West Bengal', 'min_salary' => 25000.01, 'max_salary' => 40000, 'tax_amount' => 150],
            ['state' => 'West Bengal', 'min_salary' => 40000.01, 'max_salary' => null, 'tax_amount' => 200],
            // Delhi (no PT)
            ['state' => 'Delhi', 'min_salary' => 0, 'max_salary' => null, 'tax_amount' => 0],
        ];

        foreach ($rows as &$row) {
            $row['effective_from'] = '2025-04-01';
            $row['effective_to'] = null;
            $row['is_active'] = 1;
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }

        DB::table('professional_tax_slabs')->insert($rows);
    }
}
