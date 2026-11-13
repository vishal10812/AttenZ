@extends('layouts.app')

@section('title', 'My Profile')

@push('styles')
<style>
    .profile-page {
        background: #f4f7fc;
        padding: 24px;
        border-radius: 15px;
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
    }

    .profile-header {
        background: linear-gradient(135deg, #1a73e8, #6a11cb);
        color: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,.12);
    }

    .profile-pic {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        border: 4px solid white;
        object-fit: cover;
        background: white;
    }

    .card-modern {
        border: none;
        border-radius: 18px;
        box-shadow: 0 5px 18px rgba(0,0,0,.07);
        background: white;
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
    $user = auth()->user();
    $personalInfo = $user->personalInfo;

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
    ]);

    $mobile = $getValue($user, [
        'personal_mobile',
        'official_mobile',
        'offical_mobile',
        'mobile'
    ]);

    $department = $user->team->name ?? 'N/A';
    $designation = $user->designation->name ?? 'N/A';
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
        'profile_photo',
        'profile_image',
        'photo',
        'image'
    ], null);

    if (!$profilePhoto) {
        $profilePhoto = $getValue($user, [
            'profile_photo',
            'profile_image',
            'photo',
            'image'
        ], null);
    }

    if ($profilePhoto) {
        $profilePhotoUrl = filter_var(
            $profilePhoto,
            FILTER_VALIDATE_URL
        )
            ? $profilePhoto
            : asset('storage/' . ltrim($profilePhoto, '/'));
    } else {
        $profilePhotoUrl = asset('images/default-user.png');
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
        <div class="row align-items-center">

            <div class="col-md-2 text-center">
                <img
                    src="{{ $profilePhotoUrl }}"
                    class="profile-pic"
                    alt="Profile Photo"
                    onerror="this.onerror=null;this.src='{{ asset('images/default-user.png') }}';"
                >
            </div>

            <div class="col-md-10">
                <h3 class="mb-1 fw-bold">{{ $name }}</h3>

                <p class="mb-2">
                    {{ $designation }}
                    |
                    Employee ID: {{ $employeeId }}
                </p>

                <span class="badge bg-success">
                    {{ ucfirst($status) }} Employee
                </span>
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

            <div class="row">

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Employee Name</div>
                    <div class="info-value">{{ $name }}</div>
                </div>

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Employee ID</div>
                    <div class="info-value">{{ $employeeId }}</div>
                </div>

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Department</div>
                    <div class="info-value">{{ $department }}</div>
                </div>

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Designation</div>
                    <div class="info-value">{{ $designation }}</div>
                </div>

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Reporting Manager</div>
                    <div class="info-value">{{ $manager }}</div>
                </div>

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Date of Joining</div>
                    <div class="info-value">
                        {{ $formatDate($joiningDate) }}
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $email }}</div>
                </div>

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Mobile</div>
                    <div class="info-value">{{ $mobile }}</div>
                </div>

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Location</div>
                    <div class="info-value">{{ $location }}</div>
                </div>

                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="info-label">Shift</div>
                    <div class="info-value">{{ $shift }}</div>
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
                    <a href="#" class="quick-btn btn-attendance">
                        <i class="fas fa-id-card fa-2x mb-2"></i>
                        <h5>View ID Card</h5>
                        <div>Download Digital ID</div>
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection