<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerContractorMapping;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerContractorMappingController extends Controller
{
    private array $relationshipTypes = [
        'STAFFING',
        'TRAINING',
        'CONSULTING',
        'DEVELOPMENT'
    ];

    private array $billingTypes = [
        'HOURLY',
        'DAILY',
        'MONTHLY',
        'FIXED',
        'REVENUE_SHARE'
    ];

    private array $statuses = [
        'ACTIVE',
        'INACTIVE',
        'ON_HOLD',
        'COMPLETED',
        'TERMINATED'
    ];

    /**
     * Display all contractor mappings.
     */
    // public function index(Request $request)
    // {
    //     $query = CustomerContractorMapping::with([
    //         'customer',
    //         'contractor'
    //     ])->orderByDesc('id');

    //     // Customer filter
    //     if ($request->filled('customer_id')) {
    //         $query->where('customer_id', $request->customer_id);
    //     }

    //     // Status filter
    //     if ($request->filled('status')) {
    //         $query->where('status', $request->status);
    //     }

    //     $mappings = $query->paginate(15)->withQueryString();

    //     return view('customer_contractor_mapping.index', [
    //         'mappings' => $mappings,

    //         // All customers for dropdown
    //         'customers' => Customer::orderBy('customer', 'asc')->get(),

    //         'customer' => null,

    //         'statuses' => $this->statuses,
    //     ]);
    // }
    
    
    public function index(Request $request)
{
    $query = CustomerContractorMapping::with([
        'customer',
        'contractor'
    ]);

    // Customer Filter
    if ($request->filled('customer_id')) {
        $query->where('customer_id', $request->customer_id);
    }

    // Contractor Filter
    if ($request->filled('contractor_id')) {
        $query->where('contractor_id', $request->contractor_id);
    }

    // Status Filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $mappings = $query->latest()
        ->paginate(15)
        ->withQueryString();

    // All Customers
    $customers = Customer::orderBy('customer', 'asc')->get();

    // All Contractors
    $contractors = User::whereJsonContains('roles', 'contractor')
        ->orderBy('name', 'asc')
        ->get();

    return view('customer_contractor_mapping.index', [
        'mappings' => $mappings,
        'customers' => $customers,
        'contractors' => $contractors,
        'statuses' => $this->statuses,
    ]);
}

    /**
     * Show create mapping form.
     */
    public function create()
    {
        return view('customer_contractor_mapping.create', [
            'customers' => Customer::orderBy('customer', 'asc')->get(),

            'contractors' => User::whereJsonContains(
                'roles',
                'contractor'
            )->orderBy('name', 'asc')->get(),

            'relationshipTypes' => $this->relationshipTypes,

            'billingTypes' => $this->billingTypes,

            'statuses' => $this->statuses,
        ]);
    }

    /**
     * Store new contractor mapping.
     */
    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        // Upload agreement document
        if ($request->hasFile('agreement_document')) {
            $validated['agreement_document'] = $request
                ->file('agreement_document')
                ->store('agreement-documents', 'public');
        }

        CustomerContractorMapping::create($validated);

        return redirect()
            ->route('customer_contractor_mapping.index')
            ->with('success', 'Contractor mapping created successfully.');
    }

    /**
     * Show edit mapping form.
     */
    public function edit(CustomerContractorMapping $mapping)
    {
        return view('customer_contractor_mapping.edit', [
            'mapping' => $mapping,

            // All customers for dropdown
            'customers' => Customer::orderBy('customer', 'asc')->get(),

            'contractors' => User::whereJsonContains(
                'roles',
                'contractor'
            )->orderBy('name', 'asc')->get(),

            'relationshipTypes' => $this->relationshipTypes,

            'billingTypes' => $this->billingTypes,

            'statuses' => $this->statuses,
        ]);
    }

    /**
     * Update existing contractor mapping.
     */
    public function update(
        Request $request,
        CustomerContractorMapping $mapping
    ) {
        $validated = $this->validated($request);

        $validated['updated_by'] = Auth::id();

        // Upload new agreement document if provided
        if ($request->hasFile('agreement_document')) {
            $validated['agreement_document'] = $request
                ->file('agreement_document')
                ->store('agreement-documents', 'public');
        }

        $mapping->update($validated);

        return redirect()
            ->route('customer_contractor_mapping.index')
            ->with('success', 'Contractor mapping updated successfully.');
    }

    /**
     * Delete contractor mapping.
     */
    public function destroy(CustomerContractorMapping $mapping)
    {
        $mapping->delete();

        return redirect()
            ->route('customer_contractor_mapping.index')
            ->with('success', 'Contractor mapping deleted successfully.');
    }

    /**
     * Validate mapping request.
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([

            'customer_id' => [
                'required',
                'integer',
                'exists:customers,id'
            ],

            'contractor_id' => [
                'required',
                'integer',
                'exists:users,id'
            ],

            'relationship_type' => [
                'nullable',
                'in:' . implode(',', $this->relationshipTypes)
            ],

            'contract_start_date' => [
                'nullable',
                'date'
            ],

            'contract_end_date' => [
                'nullable',
                'date',
                'after_or_equal:contract_start_date'
            ],

            'skills' => [
                'nullable',
                'string',
                'max:255'
            ],

            'billing_type' => [
                'nullable',
                'in:' . implode(',', $this->billingTypes)
            ],

            'billing_rate' => [
                'nullable',
                'numeric',
                'min:0'
            ],

            'revenue_share_percentage' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100'
            ],

            'customer_reference_no' => [
                'nullable',
                'string',
                'max:100'
            ],

            'agreement_document' => [
                'nullable',
                'file',
                'max:10240'
            ],

            'status' => [
                'nullable',
                'in:' . implode(',', $this->statuses)
            ],

            'remarks' => [
                'nullable',
                'string'
            ],

        ]);

        // File is handled separately
        unset($data['agreement_document']);

        return $data;
    }
}