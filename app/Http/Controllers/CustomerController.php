<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Exports\CustomersExport;
use App\Mail\CustomerExportMail;
use App\Models\Customer;
use App\Models\User;
use App\Models\CustomerJob;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Models\CustomerRemark;
use Maatwebsite\Excel\Facades\Excel;

class CustomerController extends Controller
{
    public function filter(Request $request)
    {
        $filters = [
            'searched'   => true,
            'search'     => $request->search,
            'status'     => $request->status,
            'domain'     => $request->domain,
            'created_by' => $request->created_by,
        ];


        session([
            'customer_filters' => $filters
        ]);


        return redirect()
            ->route('customers.index', ['filter' => 1]);
    }

    public function index(Request $request)
    {
        // if (!$request->has('filter')) {
        //     session()->forget('customer_filters');
        // }

        $filters = session('customer_filters', []);

        $createdByOptions = User::orderBy('name')->get();


        // First load no data
        if (empty($filters) || empty($filters['searched'])) {

            $customers = Customer::whereRaw('1 = 0')
                ->paginate(40);

            return view('customers.index', compact(
                'customers',
                'filters',
                'createdByOptions'
            ));
        }


        $query = Customer::with([
            'creator',
            'updater',
            'spocUser',
            'backupSPOC'
        ]);


        // Search Customer
        if (!empty($filters['search'])) {

            $search = trim($filters['search']);

            $query->where(function ($q) use ($search) {

                $q->where('customer', 'LIKE', "%$search%")
                    ->orWhere('contact', 'LIKE', "%$search%")
                    ->orWhere('email', 'LIKE', "%$search%")
                    ->orWhere('mobile', 'LIKE', "%$search%");
            });
        }


        // Status
        if (!empty($filters['status'])) {

            $query->whereIn(
                'status',
                (array)$filters['status']
            );
        }


        // Domain
        if (!empty($filters['domain'])) {

            $query->whereIn(
                'domain',
                (array)$filters['domain']
            );
        }


        // Created By
        if (!empty($filters['created_by'])) {

            $query->whereIn(
                'created_by',
                (array)$filters['created_by']
            );
        }


        $customers = $query
            ->latest()
            ->paginate(40);


        return view('customers.index', compact(
            'customers',
            'filters',
            'createdByOptions'
        ));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $spocs = User::whereJsonContains('roles', 'sourcing')->get();
        $backupSpocs = User::whereJsonContains('roles', 'sourcing')->get();

        return view('customers.create', compact('spocs', 'backupSpocs'));
    }

    /**
     * Store customer
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'customer'      => 'required|string|max:255',
            'contact'       => 'nullable|string|max:255',
            'email'         => 'nullable|email',
            'mobile'        => 'nullable|digits_between:10,15|max:20',
            'status'        => 'required|string',
            'domain'        => 'required|string',
            'spoc'          => 'nullable',
            'backup_spoc'   => 'nullable',
            'pan'           => 'nullable|string|max:20',
            'gst'           => 'nullable|string|max:20',

            'remarks_type'   => 'nullable|string|max:100',
            'remarks'       => 'nullable|string',

        ], [
            '*.required' => 'This field is required.',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        // Create Customer
        $customer = Customer::create($validated);

        // Save first remark
        if ($request->filled('remarks')) {

            CustomerRemark::create([
                'customer_id' => $customer->id,
                'remarks_type' => $request->remark_type,
                'remarks'     => $request->remarks,
                'created_by'  => Auth::id(),
                // 'updated_by'  => Auth::id(),
            ]);
        }

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    /**
     * Show customer
     */
    public function show(Customer $customer)
    {
        $customer->load(['spocUser', 'backupSpoc', 'creator', 'updater']);

        return view('customers.show', compact('customer'));
    }

    /**
     * Edit customer
     */
    public function edit(Customer $customer)
    {
        $customer->load('remarks.createdBy');

        $spocs = User::whereJsonContains('roles', 'sourcing')->get();
        $backupSpocs = User::whereJsonContains('roles','sourcing')->get();

        return view('customers.edit', compact(
            'customer',
            'spocs',
            'backupSpocs'
        ));
    }

    /**
     * Update customer
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer'      => 'required|string|max:255',
            'contact'       => 'nullable|string|max:255',
            'email'         => 'nullable|email',
            'mobile'        => 'nullable|digits_between:10,15|max:20',
            'status'        => 'required|string',
            'domain'        => 'required|string',
            'spoc'          => 'nullable',
            'backup_spoc'   => 'nullable',
            'pan'           => 'nullable|string|max:20',
            'gst'           => 'nullable|string|max:20',

            'remarks_type'   => 'nullable|string|max:100',
            'remarks'       => 'nullable|string',

        ], [
            '*.required' => 'This field is required.',
        ]);

        // $validated['updated_by'] = Auth::id();
        $customer->update($validated);


        // =========================================================
        // SYNC CUSTOMER STATUS WITH JOBS & CANDIDATES
        // =========================================================

        $newStatus = $validated['status'];

        if (in_array($newStatus, ['Inactive', 'Blacklisted'])) {

            CustomerJob::where('customer_id', $customer->id)
                ->update([
                    'status' => 'Closed',
                ]);

            Candidate::where('customer_id', $customer->id)
                ->whereIn('status', [
                    'Shared with Customer',
                    'Under Interview',
                    'Selected',
                    'Joined',
                ])
                ->update([
                    'status' => 'On Hold',
                    'updated_by' => Auth::id(),
                ]);
        } elseif ($newStatus === 'On-Hold') {

            CustomerJob::where('customer_id', $customer->id)
                ->update([
                    'status' => 'On-Hold',
                ]);

            Candidate::where('customer_id', $customer->id)
                ->update([
                    'status' => 'On Hold',
                    'updated_by' => Auth::id(),
                ]);
        } elseif ($newStatus === 'Active') {

            CustomerJob::where('customer_id', $customer->id)
                ->update([
                    'status' => 'Open',
                ]);

            Candidate::where('customer_id', $customer->id)
                ->update([
                    'status' => 'Mapped',
                    'updated_by' => Auth::id(),
                ]);
        }

        // Save new remark
        if ($request->filled('remarks')) {
            // dd($request->all());

            CustomerRemark::create([
                'customer_id' => $customer->id,
                'remarks_type' => $request->remark_type,
                'remarks'     => $request->remarks,
                'created_by'  => Auth::id(),
                // 'updated_by'  => Auth::id(),
            ]);
        }

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }


    /**
     * Delete customer
     */
    public function destroy(Customer $customer)
    {
        if (!auth()->user()->hasRole('admin')) {

            abort(403, 'Unauthorized');
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    /**
     * Export customers
     */
    public function export()
    {
        // Get applied filters from session
        $filters = session('customer_filters', []);

        $fileName = 'customers_' . now()->format('Ymd_His') . '.xlsx';

        // Generate Excel with filtered data
        Excel::store(
            new CustomersExport($filters),
            $fileName,
            'local'
        );

        $filePath = Storage::disk('local')->path($fileName);

        // Send to logged-in user
        $userEmail = auth()->user()->email;

        if ($userEmail && file_exists($filePath)) {
            app(\App\Services\MailService::class)->send(
                $userEmail,
                new CustomerExportMail($filePath)
            );
        }

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
    
    
    
public function syncCustomers()
{
    try {
        // Naukrimitr API call
        $response = Http::timeout(60)
            ->acceptJson()
            ->get('https://naukrimitr.com/api/v1/customers');

        if (!$response->successful()) {
            return redirect()->route('customers.index')
                ->with('error', 'Customer API failed. HTTP Status: ' . $response->status());
        }

        $apiResponse = $response->json();

        if (
            !isset($apiResponse['success']) ||
            $apiResponse['success'] !== true ||
            !isset($apiResponse['data']) ||
            !is_array($apiResponse['data'])
        ) {
            return redirect()->route('customers.index')
                ->with('error', 'Invalid customer API response.');
        }

        $inserted = 0;
        $updated = 0;
        $userId = Auth::id();

        DB::transaction(function () use (
            $apiResponse,
            $userId,
            &$inserted,
            &$updated
        ) {
            foreach ($apiResponse['data'] as $item) {

                if (empty($item['id']) || empty($item['name'])) {
                    continue;
                }

                // Find customer using API customer ID
                $customer = Customer::where(
                    'ats_customer_id',
                    $item['id']
                )->first();

                $isNew = !$customer;

                if (!$customer) {
                    $customer = new Customer();
                    $customer->ats_customer_id = $item['id'];
                    $customer->created_by = $userId;
                }

                // Customer details
                $customer->customer = $item['name'];

                $customer->contact = $item['contact_name'] ?? null;

                $customer->email = $item['contact_email']
                    ?? $item['email']
                    ?? null;

                $customer->mobile = $item['contact_phone']
                    ?? $item['phone']
                    ?? null;

                // Status mapping
                $apiStatus = strtolower(
                    trim($item['status'] ?? 'active')
                );

                $statusMap = [
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                    'onhold' => 'On-Hold',
                    'on-hold' => 'On-Hold',
                    'blacklisted' => 'Blacklisted',
                ];

                $customer->status = $statusMap[$apiStatus]
                    ?? 'Active';

                // Update optional fields only when API provides values
                // if (!empty($item['domain'])) {
                //     $customer->domain = $item['domain'];
                // }
                
               if (isset($item['domain'])) {
    $domain = strtolower(trim($item['domain']));

    $customer->domain = match ($domain) {
        'it' => 'IT',
        'non_it', 'non-it', 'non it' => 'Non-IT',
        default => 'IT',
    };
}
                if (!empty($item['gstin'])) {
                    $customer->gst = $item['gstin'];
                }

                if (!empty($item['pan'])) {
                    $customer->pan = $item['pan'];
                }

                // Preserve existing local SPOC and backup SPOC
                $customer->updated_by = $userId;

                $customer->save();

                if ($isNew) {
                    $inserted++;
                } else {
                    $updated++;
                }
            }
        });

        return redirect()
            ->route('customers.index')
            ->with(
                'success',
                "Customer Sync Completed! New: {$inserted}, Updated: {$updated}"
            );

    } catch (\Exception $e) {

        \Log::error('Customer Sync Error: ' . $e->getMessage());

        return redirect()
            ->route('customers.index')
            ->with('error', 'Customer sync failed: ' . $e->getMessage());
    }
}




    public function reset()
    {
        session()->forget('customer_filters');

        return redirect()
            ->route('customers.index');
    }
}