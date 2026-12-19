<?php

namespace App\Http\Controllers;

use App\Models\TdsTaxSlab;
use App\Services\PayrollTenantSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TdsTaxSlabController extends Controller
{
    public function __construct(protected PayrollTenantSchemaService $schemaService)
    {
    }

    public function index(Request $request)
    {
        $this->schemaService->ensureUpgraded();
        $query = TdsTaxSlab::query();

        if ($request->filled('financial_year')) {
            $query->where('financial_year', $request->input('financial_year'));
        }

        if ($request->filled('tax_regime')) {
            $query->where('tax_regime', $request->input('tax_regime'));
        }

        $slabs = $query
            ->orderByDesc('financial_year')
            ->orderBy('tax_regime')
            ->orderBy('display_order')
            ->orderBy('min_income')
            ->paginate(30)
            ->withQueryString();

        $financialYears = TdsTaxSlab::query()
            ->distinct()
            ->orderByDesc('financial_year')
            ->pluck('financial_year');

        return view('payroll_settings.tds_slabs.index', compact('slabs', 'financialYears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'financial_year' => ['required', 'string', 'max:20'],
            'tax_regime' => ['required', 'in:new,old'],
            'standard_deduction' => ['required', 'numeric', 'min:0'],
            'min_income' => ['required', 'numeric', 'min:0'],
            'max_income' => ['nullable', 'numeric', 'gt:min_income'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'cess_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'display_order' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        TdsTaxSlab::create([
            'financial_year' => $validated['financial_year'],
            'tax_regime' => $validated['tax_regime'],
            'standard_deduction' => $validated['standard_deduction'],
            'min_income' => $validated['min_income'],
            'max_income' => $validated['max_income'] ?? null,
            'tax_rate' => $validated['tax_rate'],
            'cess_percent' => $validated['cess_percent'],
            'display_order' => $validated['display_order'] ?? 1,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('tds-tax-slabs.index')
            ->with('success', 'TDS Tax Slab added successfully.');
    }

    public function update(Request $request, TdsTaxSlab $tdsTaxSlab)
    {
        $validated = $request->validate([
            'financial_year' => ['required', 'string', 'max:20'],
            'tax_regime' => ['required', 'in:new,old'],
            'standard_deduction' => ['required', 'numeric', 'min:0'],
            'min_income' => ['required', 'numeric', 'min:0'],
            'max_income' => ['nullable', 'numeric', 'gt:min_income'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'cess_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'display_order' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $tdsTaxSlab->update([
            'financial_year' => $validated['financial_year'],
            'tax_regime' => $validated['tax_regime'],
            'standard_deduction' => $validated['standard_deduction'],
            'min_income' => $validated['min_income'],
            'max_income' => $validated['max_income'] ?? null,
            'tax_rate' => $validated['tax_rate'],
            'cess_percent' => $validated['cess_percent'],
            'display_order' => $validated['display_order'] ?? 1,
            'is_active' => $request->boolean('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('tds-tax-slabs.index')
            ->with('success', 'TDS Tax Slab updated successfully.');
    }

    public function destroy(TdsTaxSlab $tdsTaxSlab)
    {
        $tdsTaxSlab->delete();

        return redirect()
            ->route('tds-tax-slabs.index')
            ->with('success', 'TDS Tax Slab deleted successfully.');
    }
}
