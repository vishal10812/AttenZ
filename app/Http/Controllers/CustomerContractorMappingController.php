<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerContractorMapping;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerContractorMappingController extends Controller
{
    private array $relationshipTypes = ['STAFFING', 'TRAINING', 'CONSULTING', 'DEVELOPMENT'];
    private array $billingTypes = ['HOURLY', 'DAILY', 'MONTHLY', 'FIXED', 'REVENUE_SHARE'];
    private array $statuses = ['ACTIVE', 'INACTIVE', 'ON_HOLD', 'COMPLETED', 'TERMINATED'];

    public function index(Request $request)
    {
        $query = CustomerContractorMapping::with(['customer', 'contractor'])
            ->orderByDesc('id');

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mappings = $query->paginate(15)->withQueryString();

        $customer = $request->filled('customer_id')
            ? Customer::find($request->customer_id)
            : null;

        return view('customer_contractor_mapping.index', [
            'mappings' => $mappings,
            'customer' => $customer,
            'statuses' => $this->statuses,
        ]);
    }

    public function create(Request $request)
    {
        $selectedCustomerId = $request->query('customer_id');

        $customer = $selectedCustomerId
            ? Customer::find($selectedCustomerId)
            : null;

        return view('customer_contractor_mapping.create', [
            'customer' => $customer,
            'contractors' => User::whereJsonContains('roles', 'contractor')->orderBy('name')->get(),
            'relationshipTypes' => $this->relationshipTypes,
            'billingTypes' => $this->billingTypes,
            'statuses' => $this->statuses,
            'selectedCustomerId' => $selectedCustomerId,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        if ($request->hasFile('agreement_document')) {
            $validated['agreement_document'] = $request->file('agreement_document')
                ->store('agreement-documents', 'public');
        }

        CustomerContractorMapping::create($validated);

        return redirect()
            ->route('customer_contractor_mapping.index', ['customer_id' => $validated['customer_id']])
            ->with('success', 'Contractor mapping created successfully.');
    }

    public function edit(CustomerContractorMapping $mapping)
    {
        return view('customer_contractor_mapping.edit', [
            'mapping' => $mapping,
            'customer' => $mapping->customer,
            'contractors' => User::whereJsonContains('roles', 'contractor')->orderBy('name')->get(),
            'relationshipTypes' => $this->relationshipTypes,
            'billingTypes' => $this->billingTypes,
            'statuses' => $this->statuses,
        ]);
    }

    public function update(Request $request, CustomerContractorMapping $mapping)
    {
        $validated = $this->validated($request, $mapping->id);

        $validated['updated_by'] = Auth::id();

        if ($request->hasFile('agreement_document')) {
            $validated['agreement_document'] = $request->file('agreement_document')
                ->store('agreement-documents', 'public');
        }

        $mapping->update($validated);

        return redirect()
            ->route('customer_contractor_mapping.index', ['customer_id' => $mapping->customer_id])
            ->with('success', 'Contractor mapping updated successfully.');
    }

    public function destroy(CustomerContractorMapping $mapping)
    {
        $customerId = $mapping->customer_id;

        $mapping->delete();

        return redirect()
            ->route('customer_contractor_mapping.index', ['customer_id' => $customerId])
            ->with('success', 'Contractor mapping deleted successfully.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'contractor_id' => ['required', 'exists:users,id'],
            'relationship_type' => ['nullable', 'in:' . implode(',', $this->relationshipTypes)],
            'contract_start_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date', 'after_or_equal:contract_start_date'],
            'skills' => ['nullable', 'string', 'max:255'],
            'billing_type' => ['nullable', 'in:' . implode(',', $this->billingTypes)],
            'billing_rate' => ['nullable', 'numeric', 'min:0'],
            'revenue_share_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'customer_reference_no' => ['nullable', 'string', 'max:100'],
            'agreement_document' => ['nullable', 'file', 'max:10240'],
            'status' => ['nullable', 'in:' . implode(',', $this->statuses)],
            'remarks' => ['nullable', 'string'],
        ]);

        // agreement_document is handled separately (file upload), drop it from
        // the validated array here so it doesn't overwrite the stored path
        // with the raw UploadedFile object when no new file is sent.
        unset($data['agreement_document']);

        return $data;
    }
}