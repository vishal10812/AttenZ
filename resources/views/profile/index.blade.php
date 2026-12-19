@extends('layouts.app')

@section('title', 'My Profile')

@push('styles')
<style>
    .profile-page {
        max-width: 1440px;
        margin: 0 auto;
        padding: 10px 4px 32px;
    }

    .profile-header {
        background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
        color: white;
        border-radius: 18px;
        padding: 24px 28px;
        box-shadow: 0 12px 30px rgba(30, 58, 138, 0.22);
    }

    .profile-avatar-wrap {
        width: 92px;
        height: 92px;
        min-width: 92px;
        border-radius: 50%;
        border: 3px solid rgba(255, 255, 255, 0.45);
        background: rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(8px);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.25);
        flex-shrink: 0;
    }

    .profile-pic {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profile-initial {
        font-size: 34px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.02em;
    }

    .card-modern {
        border: 1px solid #dbe3ef;
        border-top: 3px solid #2563eb;
        border-radius: 16px;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
        background: #ffffff;
    }

    .info-tile {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        height: 100%;
    }

    body.dashboard-dark .card-modern {
        background: #111c33 !important;
        border-color: rgba(148, 163, 184, 0.18) !important;
    }

    body.dashboard-dark .info-tile,
    body.dashboard-dark .asset-card,
    body.dashboard-dark .empty-assets {
        background: rgba(255, 255, 255, 0.05) !important;
        border-color: rgba(148, 163, 184, 0.16) !important;
    }

    body.dashboard-dark .info-value,
    body.dashboard-dark .section-title,
    body.dashboard-dark .detail-item strong {
        color: #f1f5f9 !important;
    }

    body.dashboard-dark .info-label,
    body.dashboard-dark .detail-item {
        color: #94a3b8 !important;
    }

    .asset-card {
        transition: .3s;
        height: 100%;
        border: 1px solid #edf0f5;
    }

    .asset-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 22px rgba(0,0,0,.10);
    }

    .asset-icon {
        width: 65px;
        height: 65px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 28px;
    }

    .bg-laptop { background: #1a73e8; }
    .bg-mobile { background: #00b894; }
    .bg-sim { background: #fd7e14; }
    .bg-default { background: #64748b; }

    .badge-allocated {
        background: #d4edda;
        color: #198754;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        display: inline-block;
    }

    .badge-other {
        background: #e9ecef;
        color: #495057;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        display: inline-block;
    }

    .info-label {
        color: #888;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .info-value {
        font-weight: 600;
        font-size: 15px;
        color: #263449;
        word-break: break-word;
    }

    .detail-item {
        margin-bottom: 9px;
        font-size: 14px;
        color: #555;
        word-break: break-word;
    }

    .detail-item strong {
        color: #263449;
    }

    .section-title {
        font-weight: 700;
        color: #2d3436;
    }

    .empty-assets {
        background: #f8faff;
        border: 1px dashed #ccd5e2;
        border-radius: 14px;
        padding: 35px 15px;
        text-align: center;
        color: #8390a2;
    }


    /* QUICK ACTIONS */
    .quick-btn {
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        text-decoration: none;
        display: block;
        color: white;
        transition: .3s;
        height: 100%;
    }

    .quick-btn:hover {
        transform: translateY(-4px);
        color: white;
    }

    .btn-password {
        background: linear-gradient(135deg, #ff6b6b, #ee5253);
    }

    .btn-ticket {
        background: linear-gradient(135deg, #00b894, #00cec9);
    }

    .btn-attendance {
        background: linear-gradient(135deg, #4e54c8, #8f94fb);
    }

    .btn-id-hero {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.32);
        backdrop-filter: blur(8px);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .btn-id-hero:hover {
        background: rgba(255, 255, 255, 0.26);
        color: #ffffff;
        transform: translateY(-1px);
    }

    /* DIGITAL ID CARD MODAL */
    .id-modal-content {
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        background: #f1f5f9;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.32);
    }

    .id-modal-header {
        background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 60%, #2563eb 100%);
        color: #ffffff;
        border-bottom: 0;
        padding: 16px 22px;
    }

    .id-side-tabs {
        display: inline-flex;
        background: #e2e8f0;
        padding: 4px;
        border-radius: 10px;
        gap: 4px;
    }

    .id-side-tab {
        border: 0;
        background: transparent;
        color: #475569;
        font-size: 12.5px;
        font-weight: 700;
        padding: 7px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .id-side-tab.active {
        background: #ffffff;
        color: #1e3a8a;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
    }

    .id-card-stage {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 18px 10px 8px;
    }

    .emp-id-card {
        width: 350px;
        max-width: 100%;
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.18);
        border: 1px solid #cbd5e1;
        position: relative;
        font-family: inherit;
    }

    .emp-id-lanyard {
        width: 58px;
        height: 10px;
        background: rgba(15, 23, 42, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 999px;
        margin: 0 auto 12px;
    }

    .emp-id-top {
        background: linear-gradient(145deg, #0b162c 0%, #1e3a8a 58%, #2563eb 100%);
        color: #ffffff;
        padding: 14px 20px 54px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .emp-id-top::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0) 70%);
        top: -120px;
        right: -80px;
    }

    .emp-id-company {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #ffffff;
        position: relative;
        z-index: 1;
    }

    .emp-id-subtitle {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #93c5fd;
        margin-top: 2px;
        position: relative;
        z-index: 1;
    }

    .emp-id-photo-box {
        width: 104px;
        height: 104px;
        border-radius: 50%;
        margin: -50px auto 12px;
        position: relative;
        z-index: 2;
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
        border: 4px solid #ffffff;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.22);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .emp-id-photo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .emp-id-photo-initial {
        font-size: 36px;
        font-weight: 800;
        color: #ffffff;
    }

    .emp-id-body {
        padding: 0 20px 18px;
        text-align: center;
    }

    .emp-id-name {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 3px;
        text-transform: capitalize;
    }

    .emp-id-role {
        font-size: 12.5px;
        font-weight: 700;
        color: #2563eb;
        margin-bottom: 8px;
    }

    .emp-id-dept-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1e40af;
        border: 1px solid #bfdbfe;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .emp-id-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        text-align: left;
        margin-bottom: 14px;
    }

    .emp-id-cell {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 10px;
    }

    .emp-id-cell small {
        display: block;
        font-size: 9.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 2px;
    }

    .emp-id-cell span {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .emp-id-barcode-box {
        border-top: 1px dashed #cbd5e1;
        padding-top: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .emp-id-barcode-bars {
        display: flex;
        align-items: flex-end;
        gap: 2px;
        height: 28px;
        flex: 1;
    }

    .emp-id-barcode-bars span {
        display: inline-block;
        background: #0f172a;
        height: 100%;
        border-radius: 1px;
    }

    .emp-id-code-tag {
        font-size: 10.5px;
        font-weight: 800;
        color: #334155;
        letter-spacing: 0.06em;
    }

    /* Back Side */
    .emp-id-magstripe {
        height: 36px;
        background: #0f172a;
        margin-top: 18px;
    }

    .emp-id-back-body {
        padding: 18px 20px 20px;
        text-align: left;
    }

    .emp-id-back-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #e2e8f0;
        font-size: 12px;
        gap: 10px;
    }

    .emp-id-back-row strong {
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        white-space: nowrap;
    }

    .emp-id-back-row span {
        color: #0f172a;
        font-weight: 700;
        text-align: right;
        word-break: break-all;
    }

    .emp-id-terms {
        margin-top: 14px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 10.5px;
        line-height: 1.5;
        color: #475569;
        text-align: center;
    }

    .emp-id-sign {
        margin-top: 16px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        font-size: 10.5px;
        color: #64748b;
    }

    .emp-id-sign-line {
        border-top: 1px solid #94a3b8;
        padding-top: 4px;
        font-weight: 700;
        color: #1e293b;
        min-width: 120px;
        text-align: center;
    }

    body.dashboard-dark .id-modal-content {
        background: #0b1324;
    }

    body.dashboard-dark .id-side-tabs {
        background: #1e293b;
    }

    body.dashboard-dark .id-side-tab {
        color: #94a3b8;
    }

    body.dashboard-dark .id-side-tab.active {
        background: #2563eb;
        color: #ffffff;
    }

    @media print {
        body * {
            visibility: hidden !important;
        }
        #idCardPrintArea,
        #idCardPrintArea * {
            visibility: visible !important;
        }
        #idCardPrintArea {
            position: fixed !important;
            left: 50% !important;
            top: 24px !important;
            transform: translateX(-50%) !important;
            display: flex !important;
            gap: 20px !important;
        }
        #idCardFront,
        #idCardBack {
            display: block !important;
        }
    }

    @media(max-width:767px) {
        .profile-page {
            padding: 12px;
        }

        .profile-header {
            text-align: center;
        }

        .profile-pic {
            margin-bottom: 15px;
        }
    }
</style>
@endpush

@section('content')

@php
    $user = $user ?? auth()->user();
    $personalInfo = $personalInfo ?? $user->personalInfo;

    /*
    |--------------------------------------------------------------------------
    | Helper: Model ke actual available columns me se value find karega
    |--------------------------------------------------------------------------
    */
    $getValue = function ($model, array $fields, $default = 'N/A') {
        if (!$model) {
            return $default;
        }

        $attributes = $model->getAttributes();

        foreach ($fields as $field) {
            if (
                array_key_exists($field, $attributes) &&
                $attributes[$field] !== null &&
                $attributes[$field] !== ''
            ) {
                return $attributes[$field];
            }
        }

        return $default;
    };

    $formatDate = function ($date) {
        if (!$date || $date === 'N/A') {
            return 'N/A';
        }

        try {
            return \Carbon\Carbon::parse($date)->format('d-M-Y');
        } catch (\Throwable $e) {
            return 'N/A';
        }
    };

    /*
    |--------------------------------------------------------------------------
    | Employee Details
    |--------------------------------------------------------------------------
    */
    $name = $user->name ?? 'N/A';
    $email = $user->email ?? 'N/A';

    $employeeId = $getValue($user, [
        'employee_id',
        'emp_id',
        'employee_code'
    ], null);

    if (!$employeeId) {
        $employeeId = $getValue($personalInfo, [
            'employee_id',
            'emp_id',
            'employee_code'
        ]);
    }

    $mobile = $getValue($user, [
        'personal_mobile',
        'official_mobile',
        'offical_mobile',
        'mobile'
    ]);

    $department = $user->team->name ?? 'N/A';
    $designation = $personalInfo?->designation?->designation_name
        ?? $personalInfo?->designation?->name
        ?? $user->designation?->designation_name
        ?? $user->designation?->name
        ?? 'N/A';
    $manager = $user->manager->name ?? 'N/A';

    // Joining date: User aur PersonalInfo dono me check hoga.
    $joiningDate = $getValue($user, [
        'date_of_joining',
        'joining_date',
        'date_of_join'
    ], null);

    if (!$joiningDate) {
        $joiningDate = $getValue($personalInfo, [
            'date_of_joining',
            'joining_date',
            'date_of_join'
        ], null);
    }

    // Location: current location, branch aur base location.
    $location = $user->currentLocation->name
        ?? $user->branch->name
        ?? $user->baseLocation->name
        ?? $getValue($user, [
            'location',
            'current_location',
            'base_location'
        ]);

    $shift = $getValue($personalInfo, [
        'shift',
        'shift_name'
    ]);

    $status = $user->status ?? 'Active';

    /*
    |--------------------------------------------------------------------------
    | Profile Photo
    |--------------------------------------------------------------------------
    */
    $profilePhoto = $getValue($personalInfo, [
        'employee_photo',
        'profile_photo',
        'profile_image',
        'photo',
        'image'
    ], null);

    if (!$profilePhoto) {
        $profilePhoto = $getValue($user, [
            'employee_photo',
            'profile_photo',
            'profile_image',
            'photo',
            'image'
        ], null);
    }

    if (!$profilePhoto) {
        $profilePhoto = \App\Models\UserFaceRecognition::where('user_id', $user->id)
            ->whereNotNull('img_path')
            ->latest('id')
            ->value('img_path');
    }

    if ($profilePhoto) {
        $profilePhotoUrl = filter_var(
            $profilePhoto,
            FILTER_VALIDATE_URL
        )
            ? $profilePhoto
            : asset('storage/' . ltrim($profilePhoto, '/'));
    } else {
        $profilePhotoUrl = null;
    }

    /*
    |--------------------------------------------------------------------------
    | Assets
    |--------------------------------------------------------------------------
    | Asset name aur details AssetMaster relationship se aayengi.
    */
    $assets = $assets ?? collect();

    $getAssetValue = function ($asset, array $fields, $default = 'N/A') use ($getValue) {
        return $getValue($asset->asset, $fields, $default);
    };

    $getAssetCategory = function ($allocation) use ($getAssetValue) {
        $assetName = $getAssetValue($allocation, [
            'asset_name',
            'name',
            'item_name',
            'asset_type',
            'category',
            'asset_category'
        ], '');

        $text = strtolower((string) $assetName);

        if (
            str_contains($text, 'laptop') ||
            str_contains($text, 'computer')
        ) {
            return 'laptop';
        }

        if (
            str_contains($text, 'mobile') ||
            str_contains($text, 'phone')
        ) {
            return 'mobile';
        }

        if (str_contains($text, 'sim')) {
            return 'sim';
        }

        return 'other';
    };

    $assetGroups = [
        'laptop' => [
            'title' => 'Laptop',
            'icon' => 'fa-laptop',
            'class' => 'bg-laptop',
        ],
        'mobile' => [
            'title' => 'Mobile',
            'icon' => 'fa-mobile-screen',
            'class' => 'bg-mobile',
        ],
        'sim' => [
            'title' => 'Corporate SIM',
            'icon' => 'fa-sim-card',
            'class' => 'bg-sim',
        ],
        'other' => [
            'title' => 'Other Assets',
            'icon' => 'fa-box',
            'class' => 'bg-default',
        ],
    ];

    $groupedAssets = $assets->groupBy(function ($allocation) use ($getAssetCategory) {
        return $getAssetCategory($allocation);
    });
@endphp

<div class="profile-page">

    {{-- PROFILE HEADER --}}
    <div class="profile-header mb-4">
        <div class="d-flex flex-wrap align-items-center gap-4">

            <div class="profile-avatar-wrap">
                @if (!empty($profilePhotoUrl))
                    <img
                        src="{{ $profilePhotoUrl }}"
                        class="profile-pic"
                        alt="Profile Photo"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                    >
                    <span class="profile-initial" style="display: none;">
                        {{ strtoupper(mb_substr($name ?? 'U', 0, 1)) }}
                    </span>
                @else
                    <span class="profile-initial">
                        {{ strtoupper(mb_substr($name ?? 'U', 0, 1)) }}
                    </span>
                @endif
            </div>

            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h3 class="mb-0 fw-bold text-white">{{ $name }}</h3>
                    <span class="badge rounded-pill bg-success px-3 py-1" style="font-size: 11.5px;">
                        {{ ucfirst($status) }} Employee
                    </span>
                </div>

                <p class="mb-0" style="color: rgba(255,255,255,0.85); font-size: 13.5px;">
                    {{ $designation }} &nbsp;|&nbsp; Employee ID: <strong>{{ $employeeId }}</strong>
                </p>
            </div>

            <div class="ms-md-auto">
                <a href="{{ route('profile.id-card') }}" class="btn-id-hero text-decoration-none">
                    <i class="fas fa-id-card"></i>
                    View ID Card
                </a>
            </div>

        </div>
    </div>

    {{-- EMPLOYEE DETAILS --}}
    <div class="card card-modern mb-4">
        <div class="card-body p-4">

            <h4 class="section-title mb-4">
                <i class="fas fa-user-circle text-primary me-2"></i>
                My Details
            </h4>

            <div class="row g-3">

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Employee Name</div>
                        <div class="info-value">{{ $name }}</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Employee ID</div>
                        <div class="info-value">{{ $employeeId }}</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Department</div>
                        <div class="info-value">{{ $department }}</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Designation</div>
                        <div class="info-value">{{ $designation }}</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Reporting Manager</div>
                        <div class="info-value">{{ $manager }}</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Date of Joining</div>
                        <div class="info-value">
                            {{ $formatDate($joiningDate) }}
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $email }}</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Mobile</div>
                        <div class="info-value">{{ $mobile }}</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Location</div>
                        <div class="info-value">{{ $location }}</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile">
                        <div class="info-label">Shift</div>
                        <div class="info-value">{{ $shift }}</div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- MY ASSETS --}}
    <h4 class="section-title mb-3">
        <i class="fas fa-laptop text-success me-2"></i>
        My Assets
    </h4>

    <div class="row">

        @forelse($assets as $allocation)

            @php
                $category = $getAssetCategory($allocation);
                $config = $assetGroups[$category];

                $assetName = $getAssetValue($allocation, [
                    'asset_name',
                    'name',
                    'item_name',
                    'asset_type',
                    'category',
                    'asset_category'
                ]);

                $assetCode = $getAssetValue($allocation, [
                    'asset_code',
                    'asset_tag',
                    'code'
                ]);

                $serialNumber = $getAssetValue($allocation, [
                    'serial_number',
                    'serial_no',
                    'serial'
                ]);

                $imei = $getAssetValue($allocation, [
                    'imei_number',
                    'imei'
                ]);

                $simNumber = $getAssetValue($allocation, [
                    'mobile_number',
                    'sim_number',
                    'phone_number'
                ]);

                $provider = $getAssetValue($allocation, [
                    'provider',
                    'network_provider',
                    'service_provider'
                ]);

                $assetStatus = $allocation->status ?? 'Allocated';
            @endphp

            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card card-modern asset-card h-100">

                    <div class="card-body p-4">

                        <div class="asset-icon {{ $config['class'] }} mb-3">
                            <i class="fas {{ $config['icon'] }}"></i>
                        </div>

                        <h5 class="fw-bold mb-3">
                            {{ $assetName }}
                        </h5>

                        <div class="detail-item">
                            <strong>Asset Code:</strong>
                            {{ $assetCode }}
                        </div>

                        <div class="detail-item">
                            <strong>Serial No:</strong>
                            {{ $serialNumber }}
                        </div>

                        @if($category === 'mobile')
                            <div class="detail-item">
                                <strong>IMEI:</strong>
                                {{ $imei }}
                            </div>
                        @endif

                        @if($category === 'sim')
                            <div class="detail-item">
                                <strong>SIM Number:</strong>
                                {{ $simNumber }}
                            </div>

                            <div class="detail-item">
                                <strong>Provider:</strong>
                                {{ $provider }}
                            </div>
                        @endif

                        <div class="detail-item">
                            <strong>Allocated Date:</strong>
                            {{ $formatDate($allocation->allocated_date) }}
                        </div>

                        <span class="{{ strtolower($assetStatus) === 'allocated' ? 'badge-allocated' : 'badge-other' }} mt-2">
                            {{ ucfirst($assetStatus) }}
                        </span>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12 mb-4">
                <div class="empty-assets">
                    <i class="fas fa-box-open fa-3x mb-3"></i>
                    <h5>No Assets Allocated</h5>
                    <p class="mb-0">
                        Currently, no assets are allocated to your account.
                    </p>
                </div>
            </div>

        @endforelse

    </div>


    {{-- QUICK ACTIONS --}}
    <div class="card card-modern mt-2">
        <div class="card-body p-4">

            <h4 class="section-title mb-4">
                <i class="fas fa-bolt text-warning me-2"></i>
                Quick Actions
            </h4>

            <div class="row">

                <div class="col-md-4 col-sm-6 mb-3">
                    <a href="{{ route('password.change') }}" class="quick-btn btn-password">
                        <i class="fas fa-lock fa-2x mb-2"></i>
                        <h5>Change Password</h5>
                        <div>Update login password</div>
                    </a>
                </div>

                <div class="col-md-4 col-sm-6 mb-3">
                    <a href="#" class="quick-btn btn-ticket">
                        <i class="fas fa-screwdriver-wrench fa-2x mb-2"></i>
                        <h5>Report Asset Issue</h5>
                        <div>Laptop / Mobile / SIM</div>
                    </a>
                </div>

                <div class="col-md-4 col-sm-6 mb-3">
                    <a href="{{ route('profile.id-card') }}" class="quick-btn btn-attendance">
                        <i class="fas fa-id-card fa-2x mb-2"></i>
                        <h5>View ID Card</h5>
                        <div>Preview &amp; Print Digital ID</div>
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- DIGITAL EMPLOYEE ID CARD MODAL --}}
@php
    $companyName = session('tenant_config.company_name')
        ?? session('tenant_config.system_config.company_name')
        ?? config('app.name', 'UNI Business Solutions');
    $bloodGroup = $getValue($personalInfo, ['blood_group']);
    $personalEmail = $getValue($personalInfo, ['personal_email', 'Personal_email']);
    $displayEmpCode = $employeeId !== 'N/A' ? $employeeId : ('EMP-' . str_pad((string) ($user->id ?? 0), 4, '0', STR_PAD_LEFT));
@endphp

<div class="modal fade" id="employeeIdCardModal" tabindex="-1" aria-labelledby="employeeIdCardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content id-modal-content">
            <div class="modal-header id-modal-header">
                <h5 class="modal-title fw-bold mb-0" id="employeeIdCardModalLabel">
                    <i class="fas fa-id-card me-2"></i>Digital Employee ID Card
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div class="id-side-tabs">
                        <button type="button" class="id-side-tab active" id="tabFrontBtn" onclick="switchIdCardSide('front')">
                            <i class="fas fa-user me-1"></i> Front Side
                        </button>
                        <button type="button" class="id-side-tab" id="tabBackBtn" onclick="switchIdCardSide('back')">
                            <i class="fas fa-circle-info me-1"></i> Back Side
                        </button>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> Print / Save PDF
                    </button>
                </div>

                <div class="id-card-stage" id="idCardPrintArea">
                    {{-- FRONT SIDE --}}
                    <div class="emp-id-card" id="idCardFront">
                        <div class="emp-id-top">
                            <div class="emp-id-lanyard"></div>
                            <div class="emp-id-company">{{ $companyName }}</div>
                            <div class="emp-id-subtitle">Official Employee Identity</div>
                        </div>

                        <div class="emp-id-photo-box">
                            @if (!empty($profilePhotoUrl))
                                <img src="{{ $profilePhotoUrl }}"
                                     alt="{{ $name }}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <span class="emp-id-photo-initial" style="display: none;">
                                    {{ strtoupper(mb_substr($name ?? 'U', 0, 1)) }}
                                </span>
                            @else
                                <span class="emp-id-photo-initial">
                                    {{ strtoupper(mb_substr($name ?? 'U', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div class="emp-id-body">
                            <h5 class="emp-id-name">{{ $name }}</h5>
                            <div class="emp-id-role">{{ $designation }}</div>
                            <div class="emp-id-dept-pill">{{ $department }}</div>

                            <div class="emp-id-grid">
                                <div class="emp-id-cell">
                                    <small>Employee ID</small>
                                    <span>{{ $employeeId }}</span>
                                </div>
                                <div class="emp-id-cell">
                                    <small>Blood Group</small>
                                    <span>{{ $bloodGroup }}</span>
                                </div>
                                <div class="emp-id-cell">
                                    <small>Date of Joining</small>
                                    <span>{{ $formatDate($joiningDate) }}</span>
                                </div>
                                <div class="emp-id-cell">
                                    <small>Status</small>
                                    <span class="text-success">{{ ucfirst($status) }}</span>
                                </div>
                            </div>

                            <div class="emp-id-barcode-box">
                                <div class="emp-id-barcode-bars" aria-hidden="true">
                                    <span style="width:2px"></span><span style="width:4px"></span><span style="width:1px"></span>
                                    <span style="width:3px"></span><span style="width:2px"></span><span style="width:5px"></span>
                                    <span style="width:1px"></span><span style="width:3px"></span><span style="width:2px"></span>
                                    <span style="width:4px"></span><span style="width:1px"></span><span style="width:2px"></span>
                                    <span style="width:3px"></span><span style="width:1px"></span><span style="width:4px"></span>
                                    <span style="width:2px"></span><span style="width:3px"></span><span style="width:2px"></span>
                                    <span style="width:1px"></span><span style="width:4px"></span><span style="width:2px"></span>
                                </div>
                                <div class="emp-id-code-tag">{{ $displayEmpCode }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- BACK SIDE --}}
                    <div class="emp-id-card" id="idCardBack" style="display: none;">
                        <div class="emp-id-magstripe"></div>
                        <div class="emp-id-back-body">
                            <div class="emp-id-back-row">
                                <strong>Official Email</strong>
                                <span>{{ $email }}</span>
                            </div>
                            <div class="emp-id-back-row">
                                <strong>Personal Email</strong>
                                <span>{{ $personalEmail }}</span>
                            </div>
                            <div class="emp-id-back-row">
                                <strong>Mobile</strong>
                                <span>{{ $mobile }}</span>
                            </div>
                            <div class="emp-id-back-row">
                                <strong>Manager</strong>
                                <span>{{ $manager }}</span>
                            </div>
                            <div class="emp-id-back-row">
                                <strong>Location</strong>
                                <span>{{ $location }}</span>
                            </div>

                            <div class="emp-id-terms">
                                This identity card is the property of <strong>{{ $companyName }}</strong>.
                                It must be worn visibly inside office premises. If found, please return it to the HR Department.
                            </div>

                            <div class="emp-id-sign">
                                <div>
                                    <div class="fw-bold text-dark">{{ $displayEmpCode }}</div>
                                    <small>Verified Digital ID</small>
                                </div>
                                <div class="emp-id-sign-line">Authorized Signatory</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function switchIdCardSide(side) {
        const front = document.getElementById('idCardFront');
        const back = document.getElementById('idCardBack');
        const tabFront = document.getElementById('tabFrontBtn');
        const tabBack = document.getElementById('tabBackBtn');

        if (side === 'back') {
            front.style.display = 'none';
            back.style.display = 'block';
            tabFront.classList.remove('active');
            tabBack.classList.add('active');
        } else {
            back.style.display = 'none';
            front.style.display = 'block';
            tabBack.classList.remove('active');
            tabFront.classList.add('active');
        }
    }
</script>
@endpush