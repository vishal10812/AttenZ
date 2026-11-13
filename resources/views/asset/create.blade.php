
@extends('layouts.app')

@section('title', 'Add Asset | Unibs Tools')

@section('content')
<div class="container mt-4">

    {{-- Flash & Error Messages --}}
    @include('partials.message')

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="fa fa-exclamation-circle me-2 fs-5"></i>
                <strong>Please correct the errors below:</strong>
            </div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12">

            <div class="card shadow-sm border-0">

                {{-- Header --}}
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold text-dark">
                        <i class="fa fa-box-open me-2 text-primary"></i>
                        Add New Asset
                    </h5>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="{{ route('asset.store') }}">
                        @csrf

                        {{-- SECTION 1: BASIC INFORMATION --}}
                        <div class="mb-4">

                            <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">
                                <i class="fa fa-info-circle me-1"></i>
                                Basic Asset Information
                            </h6>

                            <div class="row g-3">

                                {{-- Asset Category --}}
                                <div class="col-md-4">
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
                                                {{ old('AssetMaster_category') ? '' : 'selected' }}>
                                                -- Select Asset Category --
                                            </option>

                                            @foreach ($categories as $category)
                                                <option value="{{ $category }}"
                                                    {{ old('AssetMaster_category') == $category ? 'selected' : '' }}>
                                                    {{ $category }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    @error('AssetMaster_category')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Asset Code --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Asset Code <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-hashtag"></i>
                                        </span>

                                        <input type="text" name="AssetMaster_number"
                                            class="form-control @error('AssetMaster_number') is-invalid @enderror"
                                            value="{{ old('AssetMaster_number') }}"
                                            placeholder="Enter Asset Code" required>
                                    </div>

                                    @error('AssetMaster_number')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Asset Name --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Asset Name <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-tag"></i>
                                        </span>

                                        <input type="text" name="asset_name"
                                            class="form-control @error('asset_name') is-invalid @enderror"
                                            value="{{ old('asset_name') }}"
                                            placeholder="Enter Asset Name" required>
                                    </div>

                                    @error('asset_name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Serial Number --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Serial Number</label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-barcode"></i>
                                        </span>

                                        <input type="text" name="serial_number"
                                            class="form-control @error('serial_number') is-invalid @enderror"
                                            value="{{ old('serial_number') }}"
                                            placeholder="Enter Serial Number">
                                    </div>

                                    @error('serial_number')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- MDM Policy --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        MDM Device Policy
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-shield-alt text-primary"></i>
                                        </span>

                                        <select name="policy_id"
                                            class="form-select @error('policy_id') is-invalid @enderror">

                                            <option value="">
                                                -- Select MDM Policy (Optional) --
                                            </option>

                                            @foreach ($policies as $p)
                                                <option value="{{ $p->id }}"
                                                    {{ old('policy_id') == $p->id ? 'selected' : '' }}>
                                                    {{ $p->policy_name }} (v{{ $p->version }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    @error('policy_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror

                                    <div class="form-text text-muted small">
                                        Policy automatically embedded into provisioning QR.
                                    </div>
                                </div>

                                {{-- Status --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Status <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-toggle-on"></i>
                                        </span>

                                        <select name="status"
                                            class="form-select @error('status') is-invalid @enderror"
                                            required>

                                            <option value="available"
                                                {{ old('status', 'available') == 'available' ? 'selected' : '' }}>
                                                Available
                                            </option>

                                            <option value="under repair"
                                                {{ old('status') == 'under repair' ? 'selected' : '' }}>
                                                Under Repair
                                            </option>

                                            <option value="damaged"
                                                {{ old('status') == 'damaged' ? 'selected' : '' }}>
                                                Damaged
                                            </option>

                                            <option value="disposed"
                                                {{ old('status') == 'disposed' ? 'selected' : '' }}>
                                                Disposed
                                            </option>

                                            <option value="reserved"
                                                {{ old('status') == 'reserved' ? 'selected' : '' }}>
                                                Reserved
                                            </option>

                                            <option value="lost"
                                                {{ old('status') == 'lost' ? 'selected' : '' }}>
                                                Lost
                                            </option>
                                        </select>
                                    </div>

                                    @error('status')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror

                                    <div class="form-text text-muted small">
                                        To allocate this asset to an employee, use Allocate Asset after saving.
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- SECTION 2: BRAND & VENDOR --}}
                        <div class="mb-4 mt-4">

                            <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">
                                <i class="fa fa-cogs me-1"></i>
                                Brand & Vendor Details
                            </h6>

                            <div class="row g-3">

                                {{-- Brand --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Brand Name <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-industry"></i>
                                        </span>

                                        <input type="text" name="brand_name"
                                            class="form-control @error('brand_name') is-invalid @enderror"
                                            value="{{ old('brand_name') }}"
                                            placeholder="Enter Brand Name" required>
                                    </div>

                                    @error('brand_name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Model --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Model Number <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-microchip"></i>
                                        </span>

                                        <input type="text" name="model_number"
                                            class="form-control @error('model_number') is-invalid @enderror"
                                            value="{{ old('model_number') }}"
                                            placeholder="Enter Model Number" required>
                                    </div>

                                    @error('model_number')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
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
                                                {{ old('vendor') ? '' : 'selected' }}>
                                                -- Select Vendor --
                                            </option>

                                            @foreach ($vendors as $v)
                                                <option value="{{ $v->id }}"
                                                    {{ old('vendor') == $v->id ? 'selected' : '' }}>
                                                    {{ $v->vendor_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    @error('vendor')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        {{-- SECTION 3: ACQUISITION --}}
                        <div class="mb-4 mt-4">

                            <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">
                                <i class="fa fa-wallet me-1"></i>
                                Acquisition & Status
                            </h6>

                            <div class="row g-3">

                                {{-- Purchase Date --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Purchase Date</label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-calendar-alt"></i>
                                        </span>

                                        <input type="date" name="purchase_date"
                                            class="form-control @error('purchase_date') is-invalid @enderror"
                                            value="{{ old('purchase_date') }}">
                                    </div>

                                    @error('purchase_date')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Purchase Cost --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Purchase Cost</label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-dollar-sign"></i>
                                        </span>

                                        <input type="text" name="purchase_cost"
                                            class="form-control @error('purchase_cost') is-invalid @enderror"
                                            value="{{ old('purchase_cost') }}"
                                            placeholder="Enter Purchase Cost">
                                    </div>

                                    @error('purchase_cost')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Warranty Expiry --}}
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Warranty Expiry Date
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fa fa-shield-alt"></i>
                                        </span>

                                        <input type="date" name="warranty_expiry_date"
                                            class="form-control @error('warranty_expiry_date') is-invalid @enderror"
                                            value="{{ old('warranty_expiry_date') }}">
                                    </div>

                                    @error('warranty_expiry_date')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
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
                                $oldAccounts = old('user_accounts', [
                                    [
                                        'user' => '',
                                        'password' => '',
                                        'type' => 'User',
                                        'remark' => '',
                                        'status' => 'Active'
                                    ]
                                ]);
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
                                                    placeholder="Enter User">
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

                        {{-- ACTION BUTTONS --}}
                        <div class="d-flex justify-content-end mt-5 gap-2">

                            <a href="{{ route('asset.index') }}"
                                class="btn btn-outline-secondary px-4">
                                <i class="fa fa-arrow-left me-1"></i>
                                Back
                            </a>

                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa fa-save me-1"></i>
                                Save Asset
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- JAVASCRIPT --}}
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
                            placeholder="Enter User">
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