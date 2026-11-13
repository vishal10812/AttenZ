
@extends('layouts.app')

@section('title', 'Edit Asset | Unibs Tools')

@section('content')
    <div class="container mt-4">

        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">

                <div class="card shadow-sm border-0">

                    {{-- Header --}}
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold text-dark">
                            <i class="fa fa-edit me-2 text-warning"></i>
                            Edit Asset Details
                        </h5>

                        <a href="{{ route('asset.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                            <i class="fa fa-arrow-left me-1"></i> Back
                        </a>
                    </div>

                    <div class="card-body p-4">

                        <form method="POST" action="{{ route('asset.update', $asset->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- Section 1: Basic Information --}}
                            <div class="mb-4">
                                <h6 class="text-warning fw-bold mb-3 border-bottom pb-2">
                                    <i class="fa fa-info-circle me-1"></i> Basic Asset Information
                                </h6>

                                <div class="row g-3">

                                    {{-- Asset Category --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Asset Category <span class="text-danger">*</span>
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-layer-group"></i>
                                            </span>

                                            <select name="AssetMaster_category"
                                                class="form-select @error('AssetMaster_category') is-invalid @enderror"
                                                required>

                                                <option value="" disabled
                                                    {{ old('AssetMaster_category', $asset->asset_category) ? '' : 'selected' }}>
                                                    -- Select Asset Category --
                                                </option>

                                                @foreach ($categories as $category)
                                                    <option value="{{ $category }}"
                                                        {{ old('AssetMaster_category', $asset->asset_category) == $category ? 'selected' : '' }}>
                                                        {{ $category }}
                                                    </option>
                                                @endforeach

                                            </select>

                                            @error('AssetMaster_category')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Asset Code --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Asset Code
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-hashtag"></i>
                                            </span>

                                            <input type="text"
                                                name="AssetMaster_number"
                                                class="form-control"
                                                value="{{ old('AssetMaster_number', $asset->asset_code) }}"
                                                placeholder="Enter Asset Code">
                                        </div>
                                    </div>

                                    {{-- Asset Name --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Asset Name
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-tag"></i>
                                            </span>

                                            <input type="text"
                                                name="asset_name"
                                                class="form-control"
                                                value="{{ old('asset_name', $asset->asset_name) }}"
                                                placeholder="Enter Asset Name">
                                        </div>
                                    </div>

                                    {{-- Serial Number --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Serial Number
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-barcode"></i>
                                            </span>

                                            <input type="text"
                                                name="serial_number"
                                                class="form-control"
                                                value="{{ old('serial_number', $asset->serial_number) }}"
                                                placeholder="Enter Serial Number">
                                        </div>
                                    </div>

                                </div>
                            </div>


                            {{-- Section 2: Specification & Vendor --}}
                            <div class="mb-4 mt-4">
                                <h6 class="text-warning fw-bold mb-3 border-bottom pb-2">
                                    <i class="fa fa-cogs me-1"></i> Brand & Vendor Details
                                </h6>

                                <div class="row g-3">

                                    {{-- Brand --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Brand Name
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-industry"></i>
                                            </span>

                                            <input type="text"
                                                name="brand_name"
                                                class="form-control"
                                                value="{{ old('brand_name', $asset->brand_name) }}"
                                                placeholder="Enter Brand Name">
                                        </div>
                                    </div>

                                    {{-- Model --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Model Number
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-microchip"></i>
                                            </span>

                                            <input type="text"
                                                name="model_number"
                                                class="form-control"
                                                value="{{ old('model_number', $asset->model_number) }}"
                                                placeholder="Enter Model Number">
                                        </div>
                                    </div>

                                    {{-- Vendor --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Vendor <span class="text-danger">*</span>
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-building"></i>
                                            </span>

                                            <select name="vendor"
                                                class="form-select @error('vendor') is-invalid @enderror"
                                                required>

                                                <option value="" disabled
                                                    {{ old('vendor', $asset->vendor_id) ? '' : 'selected' }}>
                                                    -- Select Vendor --
                                                </option>

                                                @foreach ($vendors as $v)
                                                    <option value="{{ $v->id }}"
                                                        {{ old('vendor', $asset->vendor_id) == $v->id ? 'selected' : '' }}>
                                                        {{ $v->vendor_name }}
                                                    </option>
                                                @endforeach

                                            </select>

                                            @error('vendor')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>


                            {{-- Section 3: Acquisition & Status --}}
                            <div class="mb-4 mt-4">
                                <h6 class="text-warning fw-bold mb-3 border-bottom pb-2">
                                    <i class="fa fa-wallet me-1"></i> Acquisition & Status
                                </h6>

                                <div class="row g-3">

                                    {{-- Purchase Date --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Purchase Date
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-calendar-alt"></i>
                                            </span>

                                            <input type="date"
                                                name="purchase_date"
                                                class="form-control"
                                                value="{{ old('purchase_date', $asset->purchase_date) }}">
                                        </div>
                                    </div>

                                    {{-- Purchase Cost --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Purchase Cost
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-dollar-sign"></i>
                                            </span>

                                            <input type="number"
                                                name="purchase_cost"
                                                class="form-control"
                                                value="{{ old('purchase_cost', $asset->purchase_cost) }}"
                                                placeholder="0.00"
                                                step="0.01">
                                        </div>
                                    </div>

                                    {{-- Warranty Expiry Date --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Warranty Expiry Date
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-shield-alt"></i>
                                            </span>

                                            <input type="date"
                                                name="warranty_expiry_date"
                                                class="form-control"
                                                value="{{ old('warranty_expiry_date', $asset->warranty_expiry_date) }}">
                                        </div>
                                    </div>

                                    {{-- Status --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Status
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-toggle-on"></i>
                                            </span>

                                            <select name="status" class="form-select">

                                                <option value="available"
                                                    {{ old('status', strtolower($asset->status)) == 'available' ? 'selected' : '' }}>
                                                    Available
                                                </option>

                                                <option value="allocated"
                                                    {{ old('status', strtolower($asset->status)) == 'allocated' ? 'selected' : '' }}>
                                                    Allocated
                                                </option>

                                                <option value="under repair"
                                                    {{ old('status', strtolower($asset->status)) == 'under repair' ? 'selected' : '' }}>
                                                    Under Repair
                                                </option>

                                                <option value="damaged"
                                                    {{ old('status', strtolower($asset->status)) == 'damaged' ? 'selected' : '' }}>
                                                    Damaged
                                                </option>

                                                <option value="disposed"
                                                    {{ old('status', strtolower($asset->status)) == 'disposed' ? 'selected' : '' }}>
                                                    Disposed
                                                </option>

                                                <option value="reserved"
                                                    {{ old('status', strtolower($asset->status)) == 'reserved' ? 'selected' : '' }}>
                                                    Reserved
                                                </option>

                                                <option value="lost"
                                                    {{ old('status', strtolower($asset->status)) == 'lost' ? 'selected' : '' }}>
                                                    Lost
                                                </option>

                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </div>


                            {{-- Section 4: MDM --}}
                            <div class="mb-4 mt-4">
                                <h6 class="text-warning fw-bold mb-3 border-bottom pb-2">
                                    <i class="fa fa-mobile-alt me-1"></i> MDM
                                </h6>

                                <div class="row g-3">

                                    {{-- Policy --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Policy
                                        </label>

                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-file-contract"></i>
                                            </span>

                                            <select name="policy_id"
                                                class="form-select @error('policy_id') is-invalid @enderror">

                                                <option value="">
                                                    -- Select Policy --
                                                </option>

                                                @foreach ($policies as $policy)
                                                    <option value="{{ $policy->id }}"
                                                        {{ old('policy_id', $asset->policy_id) == $policy->id ? 'selected' : '' }}>
                                                        {{ $policy->policy_name }} (v{{ $policy->version }})
                                                    </option>
                                                @endforeach

                                            </select>

                                            @error('policy_id')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                        </div>
                                    </div>

                                </div>
                            </div>


                        {{-- SECTION 4: ASSET REMARKS --}}
                        <div class="mb-4 mt-4">

                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">

                                <h6 class="text-primary fw-bold mb-0">
                                    <i class="fa fa-comment-alt me-1"></i>
                                    Asset Remarks
                                </h6>

                                <button type="button" id="addRemarkBtn"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-plus me-1"></i>
                                    Add Remark
                                </button>

                            </div>

                            <div class="alert alert-info py-2 small">
                                <i class="fa fa-info-circle me-1"></i>
                                Add remarks and their types below.
                            </div>

                            @php
                                $oldRemarks = old('asset_remarks', [
                                    ['remark_type' => '', 'remarks' => '']
                                ]);
                            @endphp

                            <div id="remarkContainer">

                                @foreach ($oldRemarks as $index => $remark)

                                    <div class="remark-item border rounded-3 p-3 mb-3">

                                        <div class="d-flex justify-content-between align-items-center mb-3">

                                            <strong class="remark-title text-dark">
                                                Remark {{ $index + 1 }}
                                            </strong>

                                            @if ($index > 0)
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger remove-remark">
                                                    <i class="fa fa-trash"></i>
                                                    Remove
                                                </button>
                                            @endif

                                        </div>

                                        <div class="row g-3">

                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">
                                                    Remark Type
                                                </label>

                                                <select name="asset_remarks[{{ $index }}][remark_type]"
                                                    class="form-select">
                                                    <option value="">-- Select Remark Type --</option>
                                                    @foreach ($remarkTypes as $type)
                                                        <option value="{{ $type }}"
                                                            {{ ($remark['remark_type'] ?? '') == $type ? 'selected' : '' }}>
                                                            {{ $type }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-8">
                                                <label class="form-label fw-semibold">
                                                    Remarks
                                                </label>

                                                <textarea
                                                    name="asset_remarks[{{ $index }}][remarks]"
                                                    class="form-control"
                                                    rows="2"
                                                    placeholder="Enter Remark">{{ $remark['remarks'] ?? '' }}</textarea>
                                            </div>

                                        </div>
                                    </div>

                                @endforeach

                            </div>
                        </div>

                        {{-- SECTION 5: ASSET USER ACCOUNTS --}}
                        <div class="mb-4 mt-4">

                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">

                                <h6 class="text-primary fw-bold mb-0">
                                    <i class="fa fa-users me-1"></i>
                                    Asset User Accounts
                                </h6>

                                <button type="button" id="addAccountBtn"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-plus me-1"></i>
                                    Add More
                                </button>

                            </div>

                            <div class="alert alert-info py-2 small">
                                <i class="fa fa-info-circle me-1"></i>
                                You can add multiple accounts for this asset.
                                Asset ID will be automatically linked after saving.
                            </div>

                            @php
                                $existingAccounts = $asset->userAccounts ?? collect();
                                $defaultAccounts = $existingAccounts->map(function ($account) {
                                    return [
                                        'user' => $account->user,
                                        'password' => $account->password ?? '',
                                        'type' => $account->type ?? 'User',
                                        'remark' => $account->remark ?? '',
                                        'status' => $account->status ?? 'Active',
                                    ];
                                })->toArray();

                                if (empty($defaultAccounts)) {
                                    $defaultAccounts = [[
                                        'user' => '',
                                        'password' => '',
                                        'type' => 'User',
                                        'remark' => '',
                                        'status' => 'Active'
                                    ]];
                                }

                                $oldAccounts = old('user_accounts', $defaultAccounts);
                            @endphp

                            <div id="accountContainer">

                                @foreach ($oldAccounts as $index => $account)

                                    <div class="account-item border rounded-3 p-3 mb-3">

                                        <div class="d-flex justify-content-between align-items-center mb-3">

                                            <strong class="account-title text-dark">
                                                Account {{ $index + 1 }}
                                            </strong>

                                            @if ($index > 0)
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger remove-account">
                                                    <i class="fa fa-trash"></i>
                                                    Remove
                                                </button>
                                            @endif

                                        </div>

                                        <div class="row g-3">

                                            {{-- User --}}
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">
                                                    User
                                                </label>

                                                <input type="text"
                                                    name="user_accounts[{{ $index }}][user]"
                                                    class="form-control"
                                                    value="{{ $account['user'] ?? '' }}"
                                                    placeholder="Enter User Name">
                                            </div>

                                            {{-- Password --}}
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">
                                                    Password
                                                </label>

                                                <input type="text"
                                                    name="user_accounts[{{ $index }}][password]"
                                                    class="form-control"
                                                    value="{{ $account['password'] ?? '' }}"
                                                    placeholder="Enter Password"
                                                    autocomplete="off">
                                            </div>

                                            {{-- Account Type --}}
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">
                                                    Account Type
                                                </label>

                                                <select name="user_accounts[{{ $index }}][type]"
                                                    class="form-select">

                                                    <option value="User"
                                                        {{ ($account['type'] ?? 'User') == 'User' ? 'selected' : '' }}>
                                                        User
                                                    </option>

                                                    <option value="Admin"
                                                        {{ ($account['type'] ?? '') == 'Admin' ? 'selected' : '' }}>
                                                        Admin
                                                    </option>

                                                </select>
                                            </div>

                                            {{-- Remark --}}
                                            <div class="col-md-8">
                                                <label class="form-label fw-semibold">
                                                    Remark
                                                </label>

                                                <input type="text"
                                                    name="user_accounts[{{ $index }}][remark]"
                                                    class="form-control"
                                                    value="{{ $account['remark'] ?? '' }}"
                                                    placeholder="Enter Account Remark">
                                            </div>

                                            {{-- Status --}}
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">
                                                    Account Status
                                                </label>

                                                <select name="user_accounts[{{ $index }}][status]"
                                                    class="form-select">

                                                    <option value="Active"
                                                        {{ ($account['status'] ?? 'Active') == 'Active' ? 'selected' : '' }}>
                                                        Active
                                                    </option>

                                                    <option value="Inactive"
                                                        {{ ($account['status'] ?? '') == 'Inactive' ? 'selected' : '' }}>
                                                        Inactive
                                                    </option>

                                                </select>
                                            </div>

                                        </div>
                                    </div>

                                @endforeach

                            </div>
                        </div>


                            {{-- Actions --}}
                            <div class="d-flex justify-content-end mt-5 gap-2">

                                <a href="{{ route('asset.index') }}"
                                    class="btn btn-light px-4">
                                    Cancel
                                </a>

                                <button type="submit"
                                    class="btn btn-primary px-4">
                                    <i class="fa fa-save me-1"></i>
                                    Update Asset
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // ASSET REMARKS: ADD / REMOVE
    // ==========================================

    const remarkContainer = document.getElementById('remarkContainer');
    const addRemarkBtn = document.getElementById('addRemarkBtn');

    let remarkIndex = {{ count($oldRemarks) }};

    function updateRemarkTitles() {
        remarkContainer.querySelectorAll('.remark-item').forEach((item, index) => {
            item.querySelector('.remark-title').textContent =
                'Remark ' + (index + 1);
        });
    }

    addRemarkBtn.addEventListener('click', function () {

        const html = `
            <div class="remark-item border rounded-3 p-3 mb-3">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <strong class="remark-title text-dark">Remark</strong>

                    <button type="button"
                        class="btn btn-sm btn-outline-danger remove-remark">
                        <i class="fa fa-trash"></i> Remove
                    </button>

                </div>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Remark Type</label>

                        <select name="asset_remarks[${remarkIndex}][remark_type]"
                            class="form-select">
                            <option value="">-- Select Remark Type --</option>
                            @foreach ($remarkTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Remarks</label>

                        <textarea
                            name="asset_remarks[${remarkIndex}][remarks]"
                            class="form-control"
                            rows="2"
                            placeholder="Enter Remark"></textarea>
                    </div>

                </div>
            </div>
        `;

        remarkContainer.insertAdjacentHTML('beforeend', html);

        remarkIndex++;
        updateRemarkTitles();
    });

    remarkContainer.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-remark');

        if (removeButton) {
            removeButton.closest('.remark-item').remove();
            updateRemarkTitles();
        }

    });


    // ==========================================
    // USER ACCOUNTS: ADD / REMOVE
    // ==========================================

    const accountContainer = document.getElementById('accountContainer');
    const addAccountBtn = document.getElementById('addAccountBtn');

    let accountIndex = {{ count($oldAccounts) }};

    function updateAccountTitles() {
        accountContainer.querySelectorAll('.account-item').forEach((item, index) => {
            item.querySelector('.account-title').textContent =
                'Account ' + (index + 1);
        });
    }

    addAccountBtn.addEventListener('click', function () {

        const html = `
            <div class="account-item border rounded-3 p-3 mb-3">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <strong class="account-title text-dark">Account</strong>

                    <button type="button"
                        class="btn btn-sm btn-outline-danger remove-account">
                        <i class="fa fa-trash"></i> Remove
                    </button>

                </div>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">User</label>

                        <input type="text"
                            name="user_accounts[${accountIndex}][user]"
                            class="form-control"
                            placeholder="Enter User Name">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Password</label>

                        <input type="text"
                            name="user_accounts[${accountIndex}][password]"
                            class="form-control"
                            placeholder="Enter Password"
                            autocomplete="off">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Account Type</label>

                        <select name="user_accounts[${accountIndex}][type]"
                            class="form-select">
                            <option value="User">User</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Remark</label>

                        <input type="text"
                            name="user_accounts[${accountIndex}][remark]"
                            class="form-control"
                            placeholder="Enter Account Remark">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Account Status</label>

                        <select name="user_accounts[${accountIndex}][status]"
                            class="form-select">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                </div>
            </div>
        `;

        accountContainer.insertAdjacentHTML('beforeend', html);

        accountIndex++;
        updateAccountTitles();
    });

    accountContainer.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-account');
        if (removeButton) {
            removeButton.closest('.account-item').remove();
            updateAccountTitles();
        }
    });

});
</script>
@endsection