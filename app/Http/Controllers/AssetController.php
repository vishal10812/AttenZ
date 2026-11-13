<?php

namespace App\Http\Controllers;

use App\Models\AssetMaster;
use App\Models\AssetCategory;
use App\Models\Vendor;
use App\Models\Policy;
use App\Models\AssetRemark;
use App\Models\AssetUserAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssetController extends Controller
{
    /* ================= COMMON METHODS ================= */

    private function checkPermission()
    {
        if (!Auth::user()->hasRole(['admin', 'accounts', 'manager'])) {
            abort(403, 'Only admins and managers are allowed');
        }
    }

    /* ================= REMARK TYPES ================= */

    private function getRemarkTypes()
    {
        $column = DB::selectOne("
            SELECT COLUMN_TYPE
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = ?
            AND COLUMN_NAME = ?
        ", ['asset_remark', 'remark_type']);

        if (
            !$column ||
            !preg_match('/^enum\((.*)\)$/i', $column->COLUMN_TYPE, $matches)
        ) {
            return [];
        }

        return str_getcsv($matches[1], ',', "'", '\\');
    }

    /* ================= COMMON FORM DATA ================= */

    private function getFormData()
    {
        return [
            'categories' => AssetCategory::pluck('category_name')->toArray(),
            'vendors' => Vendor::all(),
            'policies' => Policy::where('status', 'active')
                ->orderBy('policy_name')
                ->get(),
            'remarkTypes' => $this->getRemarkTypes(),
        ];
    }

    /* ================= VALIDATION RULES ================= */

    private function assetValidationRules()
    {
        return [
            'policy_id' => 'nullable|exists:policies,id',

            'AssetMaster_category' => 'required|string|max:255',
            'AssetMaster_number' => 'required|string|max:255',
            'asset_name' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'brand_name' => 'required|string|max:255',
            'model_number' => 'required|string|max:255',
            'vendor' => 'required|exists:vendors,id',
            'purchase_date' => 'nullable|date',
            'purchase_cost' => 'nullable|numeric',
            'warranty_expiry_date' => 'nullable|date',
            'status' => 'required|string|max:50',

            // Asset Remarks
            'asset_remarks' => 'nullable|array',
            'asset_remarks.*.remark_type' => 'nullable|string',
            'asset_remarks.*.remarks' => 'nullable|string',

            // User Accounts
            'user_accounts' => 'nullable|array',
            'user_accounts.*.id' => 'nullable|integer',
            'user_accounts.*.user' => 'nullable|string|max:255',
            'user_accounts.*.password' => 'nullable|string',
            'user_accounts.*.type' => 'nullable|string|max:100',
            'user_accounts.*.remark' => 'nullable|string',
            'user_accounts.*.status' => 'nullable|string|max:50',
        ];
    }

    /* ================= LIST ================= */

    public function index()
    {
        $this->checkPermission();

        $assets = AssetMaster::with([
            'currentAllocation.employee',
            'currentRepair'
        ])->latest()->paginate(10);

        return view('asset.index', compact('assets'));
    }

    /* ================= CREATE FORM ================= */

    public function create()
    {
        $this->checkPermission();

        return view('asset.create', $this->getFormData());
    }

    /* ================= STORE ================= */

    public function store(Request $request)
    {
        $this->checkPermission();

        $request->validate($this->assetValidationRules());

        DB::transaction(function () use ($request) {

            // Create Asset
            $asset = AssetMaster::create([
                'policy_id' => $request->policy_id,
                'asset_category' => $request->AssetMaster_category,
                'asset_code' => $request->AssetMaster_number,
                'asset_name' => $request->asset_name,
                'serial_number' => $request->serial_number,
                'brand_name' => $request->brand_name,
                'model_number' => $request->model_number,
                'vendor_id' => $request->vendor,
                'purchase_date' => $request->purchase_date,
                'purchase_cost' => $request->purchase_cost,
                'status' => strtolower($request->status),
                'warranty_expiry_date' => $request->warranty_expiry_date,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // Save Asset Remarks
            foreach ($request->input('asset_remarks', []) as $remark) {

                if (
                    empty($remark['remark_type']) &&
                    empty($remark['remarks'])
                ) {
                    continue;
                }

                AssetRemark::create([
                    'asset_id' => $asset->id,
                    'remark_type' => $remark['remark_type'] ?? null,
                    'remarks' => $remark['remarks'] ?? null,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
            }

            // Save User Accounts
            foreach ($request->input('user_accounts', []) as $account) {

                if (
                    empty($account['user']) &&
                    empty($account['password']) &&
                    empty($account['type']) &&
                    empty($account['remark'])
                ) {
                    continue;
                }

                AssetUserAccount::create([
                    'asset_id' => $asset->id,
                    'user' => $account['user'] ?? null,
                    'password' => $account['password'] ?? null,
                    'type' => $account['type'] ?? null,
                    'remark' => $account['remark'] ?? null,
                    'status' => $account['status'] ?? 'Active',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
            }
        });

        return redirect()
            ->route('asset.index')
            ->with('success', 'Asset Added Successfully');
    }

    /* ================= SHOW ================= */

    public function show(AssetMaster $asset)
    {
        $this->checkPermission();

        $asset->load([
            'vendorRelation',
            'currentAllocation.employee',
            'allocations.employee',
            'repairs.vendor',
            'recharges',
            'documents',
            'remarks',
            'userAccounts',
        ]);

        return view('asset.show', compact('asset'));
    }

    /* ================= EDIT ================= */

    public function edit(AssetMaster $asset)
    {
        $this->checkPermission();

        $asset->load([
            'userAccounts',
            'remarks',
        ]);

        return view(
            'asset.edit',
            array_merge(
                ['asset' => $asset],
                $this->getFormData()
            )
        );
    }

    /* ================= UPDATE ================= */

    public function update(Request $request, AssetMaster $asset)
    {
        $this->checkPermission();

        $request->validate($this->assetValidationRules());

        DB::transaction(function () use ($request, $asset) {

            // Update Asset Details
            $asset->update([
                'policy_id' => $request->policy_id,
                'asset_category' => $request->AssetMaster_category,
                'asset_code' => $request->AssetMaster_number,
                'asset_name' => $request->asset_name,
                'serial_number' => $request->serial_number,
                'brand_name' => $request->brand_name,
                'model_number' => $request->model_number,
                'vendor_id' => $request->vendor,
                'purchase_date' => $request->purchase_date,
                'purchase_cost' => $request->purchase_cost,
                'status' => strtolower($request->status),
                'warranty_expiry_date' => $request->warranty_expiry_date,
                'updated_by' => Auth::id(),
            ]);

            // Update Asset Remarks
            if ($request->has('asset_remarks')) {

                AssetRemark::where('asset_id', $asset->id)->delete();

                foreach ($request->input('asset_remarks', []) as $remark) {

                    if (
                        empty($remark['remark_type']) &&
                        empty($remark['remarks'])
                    ) {
                        continue;
                    }

                    AssetRemark::create([
                        'asset_id' => $asset->id,
                        'remark_type' => $remark['remark_type'] ?? null,
                        'remarks' => $remark['remarks'] ?? null,
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);
                }
            }

            // Update User Accounts
            if ($request->has('user_accounts')) {

                $submittedAccountIds = [];

                foreach ($request->input('user_accounts', []) as $account) {

                    if (
                        empty($account['user']) &&
                        empty($account['password']) &&
                        empty($account['type']) &&
                        empty($account['remark'])
                    ) {
                        continue;
                    }

                    $accountData = [
                        'user' => $account['user'] ?? null,
                        'type' => $account['type'] ?? null,
                        'remark' => $account['remark'] ?? null,
                        'status' => $account['status'] ?? 'Active',
                        'updated_by' => Auth::id(),
                    ];

                    // Existing Account
                    if (!empty($account['id'])) {

                        $existingAccount = AssetUserAccount::where(
                            'id',
                            $account['id']
                        )
                            ->where('asset_id', $asset->id)
                            ->first();

                        if (!$existingAccount) {
                            continue;
                        }

                        // Blank password means keep the old password
                        if (!empty($account['password'])) {
                            $accountData['password'] = $account['password'];
                        }

                        $existingAccount->update($accountData);

                        $submittedAccountIds[] = $existingAccount->id;
                    }

                    // New Account
                    else {

                        $accountData['asset_id'] = $asset->id;
                        $accountData['password'] = $account['password'] ?? null;
                        $accountData['created_by'] = Auth::id();

                        $newAccount = AssetUserAccount::create($accountData);

                        $submittedAccountIds[] = $newAccount->id;
                    }
                }

                // Delete accounts removed from the edit form
                AssetUserAccount::where('asset_id', $asset->id)
                    ->whereNotIn('id', $submittedAccountIds)
                    ->delete();
            }
        });

        return redirect()
            ->route('asset.show', $asset->id)
            ->with('success', 'Asset Updated Successfully');
    }

    /* ================= DELETE ================= */

    public function destroy(AssetMaster $asset)
    {
        $this->checkPermission();

        $asset->delete();

        return redirect()
            ->route('asset.index')
            ->with('success', 'Asset Deleted Successfully');
    }
}