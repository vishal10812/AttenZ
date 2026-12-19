<?php

namespace App\Http\Controllers;

use App\Models\ProfessionalTaxSlab;
use App\Services\PayrollTenantSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfessionalTaxSlabController extends Controller
{
    public function __construct(protected PayrollTenantSchemaService $schemaService)
    {
    }

    public function index(Request $request)
    {
        $this->schemaService->ensureUpgraded();
        $query = ProfessionalTaxSlab::query();

        if ($request->filled('state')) {
            $query->where('state', $request->input('state'));
        }

        $slabs = $query
            ->orderBy('state')
            ->orderBy('min_salary')
            ->paginate(30)
            ->withQueryString();

        $states = ProfessionalTaxSlab::query()
            ->distinct()
            ->orderBy('state')
            ->pluck('state');

        return view('payroll_settings.pt_slabs.index', compact('slabs', 'states'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'state' => ['required', 'string', 'max:100'],
            'min_salary' => ['required', 'numeric', 'min:0'],
            'max_salary' => ['nullable', 'numeric', 'gte:min_salary'],
            'tax_amount' => ['required', 'numeric', 'min:0'],
            'effective_from' => ['nullable', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        ProfessionalTaxSlab::create([
            'state' => trim($validated['state']),
            'min_salary' => $validated['min_salary'],
            'max_salary' => $validated['max_salary'] ?? null,
            'tax_amount' => $validated['tax_amount'],
            'effective_from' => $validated['effective_from'] ?? null,
            'effective_to' => $validated['effective_to'] ?? null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('professional-tax-slabs.index')
            ->with('success', 'Professional Tax Slab added successfully.');
    }

    public function update(Request $request, ProfessionalTaxSlab $professionalTaxSlab)
    {
        $validated = $request->validate([
            'state' => ['required', 'string', 'max:100'],
            'min_salary' => ['required', 'numeric', 'min:0'],
            'max_salary' => ['nullable', 'numeric', 'gte:min_salary'],
            'tax_amount' => ['required', 'numeric', 'min:0'],
            'effective_from' => ['nullable', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $professionalTaxSlab->update([
            'state' => trim($validated['state']),
            'min_salary' => $validated['min_salary'],
            'max_salary' => $validated['max_salary'] ?? null,
            'tax_amount' => $validated['tax_amount'],
            'effective_from' => $validated['effective_from'] ?? null,
            'effective_to' => $validated['effective_to'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('professional-tax-slabs.index')
            ->with('success', 'Professional Tax Slab updated successfully.');
    }

    public function destroy(ProfessionalTaxSlab $professionalTaxSlab)
    {
        $professionalTaxSlab->delete();

        return redirect()
            ->route('professional-tax-slabs.index')
            ->with('success', 'Professional Tax Slab deleted successfully.');
    }
}
