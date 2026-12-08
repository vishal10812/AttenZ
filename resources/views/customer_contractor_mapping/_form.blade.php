
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">

    {{-- Customer --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">
            Customer <span class="text-danger">*</span>
        </label>

        <select name="customer_id" class="form-select" required>
            <option value="">Select Customer</option>

            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}"
                    {{ old('customer_id', $mapping->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                    {{ $customer->customer }}
                </option>
            @endforeach
        </select>

        @error('customer_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Contractor --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">
            Contractor <span class="text-danger">*</span>
        </label>

        <select name="contractor_id" class="form-select" required>
            <option value="">Select Contractor</option>

            @foreach ($contractors as $contractor)
                <option value="{{ $contractor->id }}"
                    {{ old('contractor_id', $mapping->contractor_id ?? '') == $contractor->id ? 'selected' : '' }}>
                    {{ $contractor->name }}
                </option>
            @endforeach
        </select>

        @error('contractor_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Relationship Type --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Relationship Type</label>

        <select name="relationship_type" class="form-select">
            @foreach ($relationshipTypes as $type)
                <option value="{{ $type }}"
                    {{ old('relationship_type', $mapping->relationship_type ?? 'STAFFING') == $type ? 'selected' : '' }}>
                    {{ ucwords(strtolower(str_replace('_', ' ', $type))) }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Status --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>

        <select name="status" class="form-select">
            @foreach ($statuses as $status)
                <option value="{{ $status }}"
                    {{ old('status', $mapping->status ?? 'ACTIVE') == $status ? 'selected' : '' }}>
                    {{ ucwords(strtolower(str_replace('_', ' ', $status))) }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Contract Start Date --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Contract Start Date</label>

        <input type="date"
            name="contract_start_date"
            class="form-control"
            value="{{ old('contract_start_date', isset($mapping) && $mapping->contract_start_date ? $mapping->contract_start_date->format('Y-m-d') : '') }}">

        @error('contract_start_date')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Contract End Date --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Contract End Date</label>

        <input type="date"
            name="contract_end_date"
            class="form-control"
            value="{{ old('contract_end_date', isset($mapping) && $mapping->contract_end_date ? $mapping->contract_end_date->format('Y-m-d') : '') }}">

        @error('contract_end_date')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Skills --}}
    <div class="col-md-12 mb-3">
        <label class="form-label">Skills</label>

        <input type="text"
            name="skills"
            class="form-control"
            value="{{ old('skills', $mapping->skills ?? '') }}"
            placeholder="e.g. Laravel, React, DevOps">
    </div>

    {{-- Billing Type --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Billing Type</label>

        <select name="billing_type" id="billing_type" class="form-select">
            @foreach ($billingTypes as $type)
                <option value="{{ $type }}"
                    {{ old('billing_type', $mapping->billing_type ?? 'HOURLY') == $type ? 'selected' : '' }}>
                    {{ ucwords(strtolower(str_replace('_', ' ', $type))) }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Billing Rate --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Billing Rate</label>

        <input type="number"
            step="0.01"
            min="0"
            name="billing_rate"
            class="form-control"
            value="{{ old('billing_rate', $mapping->billing_rate ?? '') }}">
    </div>

    {{-- Revenue Share --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Revenue Share %</label>

        <input type="number"
            step="0.01"
            min="0"
            max="100"
            name="revenue_share_percentage"
            class="form-control"
            value="{{ old('revenue_share_percentage', $mapping->revenue_share_percentage ?? '') }}">
    </div>

    {{-- Customer Reference No --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Customer Reference No</label>

        <input type="text"
            name="customer_reference_no"
            class="form-control"
            value="{{ old('customer_reference_no', $mapping->customer_reference_no ?? '') }}">
    </div>

    {{-- Agreement Document --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Agreement Document</label>

        <input type="file"
            name="agreement_document"
            class="form-control">

        @if (isset($mapping) && $mapping->agreement_document)
            <div class="form-text">
                Current:
                <a href="{{ asset('storage/' . $mapping->agreement_document) }}"
                    target="_blank">
                    View existing document
                </a>
            </div>
        @endif

        @error('agreement_document')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Remarks --}}
    <div class="col-md-12 mb-3">
        <label class="form-label">Remarks</label>

        <textarea name="remarks"
            class="form-control"
            rows="3">{{ old('remarks', $mapping->remarks ?? '') }}</textarea>
    </div>

</div>