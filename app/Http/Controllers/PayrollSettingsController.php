<?php

namespace App\Http\Controllers;

use App\Models\PayrollAuditLog;
use App\Models\ProfessionalTaxSlab;
use App\Models\Setting;
use App\Services\PayrollCalculationService;
use App\Services\PayrollTenantSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class PayrollSettingsController extends Controller
{
    public function __construct(
        protected PayrollCalculationService $calculator,
        protected PayrollTenantSchemaService $schemaService
    ) {
    }

    public function index()
    {
        $this->authorizeAdminOrAccounts();
        $this->schemaService->ensureUpgraded();

        $settings = [
            'PAYROLL_BASIC_PERCENT_OF_CTC' => $this->calculator->numberSetting('PAYROLL_BASIC_PERCENT_OF_CTC', 40),
            'PAYROLL_HRA_PERCENT_OF_BASIC' => $this->calculator->numberSetting('PAYROLL_HRA_PERCENT_OF_BASIC', 40),
            'PAYROLL_EPF_EMPLOYEE_PERCENT' => $this->calculator->numberSetting('PAYROLL_EPF_EMPLOYEE_PERCENT', 12),
            'PAYROLL_EPF_EMPLOYER_PERCENT' => $this->calculator->numberSetting('PAYROLL_EPF_EMPLOYER_PERCENT', 12),
            'PAYROLL_EPF_WAGE_CEILING' => $this->calculator->numberSetting('PAYROLL_EPF_WAGE_CEILING', 15000),
            'PAYROLL_EPF_APPLY_WAGE_CEILING' => $this->calculator->booleanSetting('PAYROLL_EPF_APPLY_WAGE_CEILING', true),
            'PAYROLL_ESI_EMPLOYEE_PERCENT' => $this->calculator->numberSetting('PAYROLL_ESI_EMPLOYEE_PERCENT', 0.75),
            'PAYROLL_ESI_EMPLOYER_PERCENT' => $this->calculator->numberSetting('PAYROLL_ESI_EMPLOYER_PERCENT', 3.25),
            'PAYROLL_ESI_WAGE_LIMIT' => $this->calculator->numberSetting('PAYROLL_ESI_WAGE_LIMIT', 21000),
            'PAYROLL_TDS_CESS_PERCENT' => $this->calculator->numberSetting('PAYROLL_TDS_CESS_PERCENT', 4),
            'PAYROLL_DEFAULT_TAX_REGIME' => $this->calculator->stringSetting('PAYROLL_DEFAULT_TAX_REGIME', 'new'),
            'PAYROLL_DEFAULT_PT_STATE' => $this->calculator->stringSetting('PAYROLL_DEFAULT_PT_STATE', 'Maharashtra'),
            'PAYROLL_DAYS_BASIS' => $this->calculator->stringSetting('PAYROLL_DAYS_BASIS', 'calendar_days'),
            'PAYROLL_STRICT_PUNCH_REQUIRED' => $this->calculator->booleanSetting('PAYROLL_STRICT_PUNCH_REQUIRED', false),
            'PAYROLL_COMPANY_NAME' => $this->calculator->stringSetting('PAYROLL_COMPANY_NAME', 'UNIBS'),
            'PAYROLL_COMPANY_SUBTITLE' => $this->calculator->stringSetting('PAYROLL_COMPANY_SUBTITLE', 'Human Resources & Payroll'),
            'PAYROLL_SLIP_FOOTER_NOTE' => $this->calculator->stringSetting('PAYROLL_SLIP_FOOTER_NOTE', 'This is a system generated salary slip and does not require a signature.'),
        ];

        $ptStates = Schema::hasTable('professional_tax_slabs')
            ? ProfessionalTaxSlab::query()->where('is_active', true)->distinct()->orderBy('state')->pluck('state')->toArray()
            : [];

        if (empty($ptStates)) {
            $ptStates = ['Maharashtra', 'Karnataka', 'Gujarat', 'West Bengal', 'Delhi'];
        }

        return view('payroll_settings.index', compact('settings', 'ptStates'));
    }

    public function update(Request $request)
    {
        $this->authorizeAdminOrAccounts();
        $this->schemaService->ensureUpgraded();

        $validated = $request->validate([
            'PAYROLL_BASIC_PERCENT_OF_CTC' => ['required', 'numeric', 'min:1', 'max:100'],
            'PAYROLL_HRA_PERCENT_OF_BASIC' => ['required', 'numeric', 'min:0', 'max:100'],
            'PAYROLL_EPF_EMPLOYEE_PERCENT' => ['required', 'numeric', 'min:0', 'max:50'],
            'PAYROLL_EPF_EMPLOYER_PERCENT' => ['required', 'numeric', 'min:0', 'max:50'],
            'PAYROLL_EPF_WAGE_CEILING' => ['required', 'numeric', 'min:0'],
            'PAYROLL_EPF_APPLY_WAGE_CEILING' => ['nullable', 'boolean'],
            'PAYROLL_ESI_EMPLOYEE_PERCENT' => ['required', 'numeric', 'min:0', 'max:20'],
            'PAYROLL_ESI_EMPLOYER_PERCENT' => ['required', 'numeric', 'min:0', 'max:20'],
            'PAYROLL_ESI_WAGE_LIMIT' => ['required', 'numeric', 'min:0'],
            'PAYROLL_TDS_CESS_PERCENT' => ['required', 'numeric', 'min:0', 'max:100'],
            'PAYROLL_DEFAULT_TAX_REGIME' => ['required', 'in:new,old'],
            'PAYROLL_DEFAULT_PT_STATE' => ['required', 'string', 'max:100'],
            'PAYROLL_DAYS_BASIS' => ['required', 'in:calendar_days,working_days,fixed_30'],
            'PAYROLL_STRICT_PUNCH_REQUIRED' => ['nullable', 'boolean'],
            'PAYROLL_COMPANY_NAME' => ['required', 'string', 'max:150'],
            'PAYROLL_COMPANY_SUBTITLE' => ['nullable', 'string', 'max:200'],
            'PAYROLL_SLIP_FOOTER_NOTE' => ['nullable', 'string', 'max:400'],
        ]);

        $payload = [
            'PAYROLL_BASIC_PERCENT_OF_CTC' => [(string) $validated['PAYROLL_BASIC_PERCENT_OF_CTC'], 'Default Basic Salary percentage of Monthly CTC'],
            'PAYROLL_HRA_PERCENT_OF_BASIC' => [(string) $validated['PAYROLL_HRA_PERCENT_OF_BASIC'], 'Default HRA percentage of Basic Salary'],
            'PAYROLL_EPF_EMPLOYEE_PERCENT' => [(string) $validated['PAYROLL_EPF_EMPLOYEE_PERCENT'], 'Employee EPF contribution percentage'],
            'PAYROLL_EPF_EMPLOYER_PERCENT' => [(string) $validated['PAYROLL_EPF_EMPLOYER_PERCENT'], 'Employer EPF contribution percentage'],
            'PAYROLL_EPF_WAGE_CEILING' => [(string) $validated['PAYROLL_EPF_WAGE_CEILING'], 'Statutory PF monthly wage ceiling'],
            'PAYROLL_EPF_APPLY_WAGE_CEILING' => [$request->boolean('PAYROLL_EPF_APPLY_WAGE_CEILING') ? '1' : '0', 'Apply PF wage ceiling (1=Yes, 0=No)'],
            'PAYROLL_ESI_EMPLOYEE_PERCENT' => [(string) $validated['PAYROLL_ESI_EMPLOYEE_PERCENT'], 'Employee ESI contribution percentage'],
            'PAYROLL_ESI_EMPLOYER_PERCENT' => [(string) $validated['PAYROLL_ESI_EMPLOYER_PERCENT'], 'Employer ESI contribution percentage'],
            'PAYROLL_ESI_WAGE_LIMIT' => [(string) $validated['PAYROLL_ESI_WAGE_LIMIT'], 'Monthly gross wage limit for ESI eligibility'],
            'PAYROLL_TDS_CESS_PERCENT' => [(string) $validated['PAYROLL_TDS_CESS_PERCENT'], 'Health and Education Cess percentage on TDS'],
            'PAYROLL_DEFAULT_TAX_REGIME' => [$validated['PAYROLL_DEFAULT_TAX_REGIME'], 'Default TDS tax regime (new/old)'],
            'PAYROLL_DEFAULT_PT_STATE' => [trim($validated['PAYROLL_DEFAULT_PT_STATE']), 'Fallback state for Professional Tax'],
            'PAYROLL_DAYS_BASIS' => [$validated['PAYROLL_DAYS_BASIS'], 'Payroll day proration basis (calendar_days/working_days/fixed_30)'],
            'PAYROLL_STRICT_PUNCH_REQUIRED' => [$request->boolean('PAYROLL_STRICT_PUNCH_REQUIRED') ? '1' : '0', 'Require attendance punches on working days when no punches exist (1=Yes, 0=No)'],
            'PAYROLL_COMPANY_NAME' => [trim($validated['PAYROLL_COMPANY_NAME']), 'Company name displayed on Salary Slips'],
            'PAYROLL_COMPANY_SUBTITLE' => [trim((string) ($validated['PAYROLL_COMPANY_SUBTITLE'] ?? '')), 'Subtitle displayed on Salary Slips'],
            'PAYROLL_SLIP_FOOTER_NOTE' => [trim((string) ($validated['PAYROLL_SLIP_FOOTER_NOTE'] ?? '')), 'Footer note displayed on Salary Slips'],
        ];

        foreach ($payload as $key => [$value, $description]) {
            Setting::updateOrCreate(
                ['param_name' => $key],
                [
                    'param_value' => $value,
                    'description' => $description,
                    'updated_by' => Auth::user()?->name ?? (string) Auth::id(),
                ]
            );
        }

        if (Schema::hasTable('payroll_audit_logs')) {
            PayrollAuditLog::create([
                'entity_type' => 'payroll_settings',
                'entity_id' => 0,
                'action' => 'updated',
                'new_values' => collect($payload)->map(fn ($item) => $item[0])->toArray(),
                'performed_by' => Auth::id(),
                'created_at' => now(),
            ]);
        }

        return redirect()
            ->route('payroll-settings.index')
            ->with('success', 'Payroll statutory & formula settings updated successfully.');
    }

    private function authorizeAdminOrAccounts(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }
    }
}
