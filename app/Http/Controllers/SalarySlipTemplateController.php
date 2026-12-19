<?php

namespace App\Http\Controllers;

use App\Models\SalarySlipTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalarySlipTemplateController extends Controller
{
    public function index()
    {
        $this->authorizeAdminOrAccounts();

        $templates = SalarySlipTemplate::latest()->paginate(20);

        return view(
            'salary_slip_templates.index',
            compact('templates')
        );
    }

    public function create()
    {
        $this->authorizeAdminOrAccounts();

        return view('salary_slip_templates.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdminOrAccounts();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'html_content' => ['required'],
            'is_default' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('is_default')) {
            SalarySlipTemplate::where('is_default', true)->update(['is_default' => false]);
        }

        SalarySlipTemplate::create([
            'name' => $validated['name'],
            'html_content' => $validated['html_content'],
            'is_default' => $request->boolean('is_default'),
            'is_active' => $request->boolean('is_active'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('salary-slip-templates.index')
            ->with('success', 'Salary slip template created successfully.');
    }

    public function edit(SalarySlipTemplate $salarySlipTemplate)
    {
        $this->authorizeAdminOrAccounts();

        return view(
            'salary_slip_templates.edit',
            compact('salarySlipTemplate')
        );
    }

    public function update(Request $request, SalarySlipTemplate $salarySlipTemplate)
    {
        $this->authorizeAdminOrAccounts();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'html_content' => ['required'],
            'is_default' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('is_default')) {
            SalarySlipTemplate::where('id', '!=', $salarySlipTemplate->id)->update(['is_default' => false]);
        }

        $salarySlipTemplate->update([
            'name' => $validated['name'],
            'html_content' => $validated['html_content'],
            'is_default' => $request->boolean('is_default'),
            'is_active' => $request->boolean('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('salary-slip-templates.index')
            ->with('success', 'Salary slip template updated successfully.');
    }

    public function destroy(SalarySlipTemplate $salarySlipTemplate)
    {
        $this->authorizeAdminOrAccounts();

        $salarySlipTemplate->delete();

        return redirect()
            ->route('salary-slip-templates.index')
            ->with('success', 'Salary slip template deleted successfully.');
    }

    private function authorizeAdminOrAccounts(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }
    }
}
