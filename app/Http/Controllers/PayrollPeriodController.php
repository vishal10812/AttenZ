<?php
 
namespace App\Http\Controllers;
 
use App\Models\PayrollAuditLog;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Services\PayrollTenantSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class PayrollPeriodController extends Controller
{
    public function __construct(protected PayrollTenantSchemaService $schemaService)
    {
    }

    /**
     * Display Payroll Period list.
     */
    public function index(Request $request)
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();
 
        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }
 
        $query = PayrollPeriod::query();
 
        // Month filter
        if ($request->filled('payroll_month')) {
            $query->where(
                'payroll_month',
                $request->input('payroll_month')
            );
        }
 
        // Year filter
        if ($request->filled('payroll_year')) {
            $query->where(
                'payroll_year',
                $request->input('payroll_year')
            );
        }
 
        // Status filter
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }
 
        $payrollPeriods = $query
            ->with('processedBy')
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->paginate(20)
            ->withQueryString();
 
        return view(
            'payroll_periods.index',
            compact('payrollPeriods')
        );
    }
 
    /**
     * Show create form.
     */
    public function create()
    {
        $user = Auth::user();
 
        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }
 
        return view('payroll_periods.create');
    }
 
    /**
     * Store Payroll Period.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
 
        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }
 
        $validated = $request->validate([
            'payroll_month' => [
                'required',
                'integer',
                'between:1,12',
            ],
 
            'payroll_year' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
            ],
 
            'period_start' => [
                'required',
                'date',
            ],
 
            'period_end' => [
                'required',
                'date',
                'after_or_equal:period_start',
            ],
 
            'status' => [
                'required',
                'in:draft,processing,processed,locked',
            ],
        ]);
 
        // Prevent duplicate payroll period
        $exists = PayrollPeriod::where(
            'payroll_month',
            $validated['payroll_month']
        )
            ->where(
                'payroll_year',
                $validated['payroll_year']
            )
            ->exists();
 
        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_month' =>
                    'Payroll period for this month and year already exists.',
                ]);
        }
 
        PayrollPeriod::create([
            'payroll_month' => $validated['payroll_month'],
            'payroll_year' => $validated['payroll_year'],
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            'status' => $validated['status'],
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);
 
        return redirect()
            ->route('payroll-periods.index')
            ->with(
                'success',
                'Payroll Period created successfully.'
            );
    }
 
    /**
     * Show edit form.
     */
    public function edit(PayrollPeriod $payrollPeriod)
    {
        $user = Auth::user();
 
        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }
 
        return view(
            'payroll_periods.edit',
            compact('payrollPeriod')
        );
    }
 
    /**
     * Update Payroll Period.
     */
    public function update(
        Request $request,
        PayrollPeriod $payrollPeriod
    ) {
        $user = Auth::user();
 
        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }
 
        $validated = $request->validate([
            'payroll_month' => [
                'required',
                'integer',
                'between:1,12',
            ],
 
            'payroll_year' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
            ],
 
            'period_start' => [
                'required',
                'date',
            ],
 
            'period_end' => [
                'required',
                'date',
                'after_or_equal:period_start',
            ],
 
            'status' => [
                'required',
                'in:draft,processing,processed,locked',
            ],
        ]);
 
        // Prevent duplicate payroll period
        $exists = PayrollPeriod::where(
            'payroll_month',
            $validated['payroll_month']
        )
            ->where(
                'payroll_year',
                $validated['payroll_year']
            )
            ->where(
                'id',
                '!=',
                $payrollPeriod->id
            )
            ->exists();
 
        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_month' =>
                    'Payroll period for this month and year already exists.',
                ]);
        }
 
        $updateData = [
            'payroll_month' => $validated['payroll_month'],
            'payroll_year' => $validated['payroll_year'],
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            'status' => $validated['status'],
            'updated_by' => $user->id,
        ];

        if (in_array($validated['status'], ['processed', 'locked'], true) && !$payrollPeriod->processed_at) {
            $updateData['processed_by'] = $user->id;
            $updateData['processed_at'] = now();
        }

        $payrollPeriod->update($updateData);
 
        return redirect()
            ->route('payroll-periods.index')
            ->with(
                'success',
                'Payroll Period updated successfully.'
            );
    }
 
    /**
     * Delete Payroll Period.
     */
    public function destroy(PayrollPeriod $payrollPeriod)
    {
        $user = Auth::user();
 
        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }
 
        // Do not delete processed or locked periods
        if (in_array(
            $payrollPeriod->status,
            ['processed', 'locked']
        )) {
            return redirect()
                ->route('payroll-periods.index')
                ->with(
                    'error',
                    'Processed or locked Payroll Period cannot be deleted.'
                );
        }
 
        $payrollPeriod->delete();
 
        return redirect()
            ->route('payroll-periods.index')
            ->with(
                'success',
                'Payroll Period deleted successfully.'
            );
    }

    /**
     * Mark Payroll Period as Processed once all runs are approved/paid.
     */
    public function markProcessed(PayrollPeriod $payrollPeriod)
    {
        $user = Auth::user();
        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        if ($payrollPeriod->status === 'locked') {
            return back()->with('error', 'Locked Payroll Period cannot be modified.');
        }

        $totalRuns = PayrollRun::where('payroll_period_id', $payrollPeriod->id)->count();
        if ($totalRuns === 0) {
            return back()->with('error', 'Cannot mark Processed: no payroll runs exist for this period.');
        }

        $draftRuns = PayrollRun::where('payroll_period_id', $payrollPeriod->id)->where('status', 'draft')->count();
        if ($draftRuns > 0) {
            return back()->with('error', "Cannot mark Processed: {$draftRuns} Draft payroll run(s) still pending approval.");
        }

        $payrollPeriod->update([
            'status' => 'processed',
            'processed_by' => $user->id,
            'processed_at' => now(),
            'updated_by' => $user->id,
        ]);

        if (Schema::hasTable('payroll_audit_logs')) {
            PayrollAuditLog::create([
                'entity_type' => 'payroll_period',
                'entity_id' => $payrollPeriod->id,
                'action' => 'marked_processed',
                'new_values' => ['status' => 'processed'],
                'performed_by' => $user->id,
                'created_at' => now(),
            ]);
        }

        return back()->with('success', 'Payroll Period marked as Processed.');
    }

    /**
     * Lock Payroll Period permanently against further payroll runs or edits.
     */
    public function lock(PayrollPeriod $payrollPeriod)
    {
        $user = Auth::user();
        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $draftRuns = PayrollRun::where('payroll_period_id', $payrollPeriod->id)->where('status', 'draft')->count();
        if ($draftRuns > 0) {
            return back()->with('error', "Cannot lock period: {$draftRuns} Draft payroll run(s) still pending approval.");
        }

        $payrollPeriod->update([
            'status' => 'locked',
            'processed_by' => $payrollPeriod->processed_by ?: $user->id,
            'processed_at' => $payrollPeriod->processed_at ?: now(),
            'updated_by' => $user->id,
        ]);

        if (Schema::hasTable('payroll_audit_logs')) {
            PayrollAuditLog::create([
                'entity_type' => 'payroll_period',
                'entity_id' => $payrollPeriod->id,
                'action' => 'locked',
                'new_values' => ['status' => 'locked'],
                'performed_by' => $user->id,
                'created_at' => now(),
            ]);
        }

        return back()->with('success', 'Payroll Period locked successfully.');
    }
}