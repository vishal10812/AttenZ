@extends('layouts.app')

@section('title', 'Digital Employee ID Card')

@push('styles')
<style>
    .idc-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 12px 6px 36px;
    }

    /* Hero Header */
    .idc-hero {
        background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 22px 26px;
        margin-bottom: 24px;
        box-shadow: 0 12px 30px rgba(30, 58, 138, 0.22);
        position: relative;
        overflow: hidden;
    }

    .idc-hero::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0) 70%);
        top: -110px;
        right: -60px;
        pointer-events: none;
    }

    .idc-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .idc-hero-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .idc-hero-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.26);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #ffffff;
    }

    .idc-hero-badge {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #bfdbfe;
        margin-bottom: 3px;
    }

    .idc-hero h4 {
        margin: 0;
        font-size: 22px;
        font-weight: 800;
        color: #ffffff;
    }

    .idc-hero p {
        margin: 3px 0 0;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.82);
    }

    .idc-hero-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .idc-btn-glass {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .idc-btn-glass:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    .idc-btn-print {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 10px;
        background: #ffffff;
        border: 0;
        color: #1e3a8a;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
        transition: all 0.2s ease;
    }

    .idc-btn-print:hover {
        background: #eff6ff;
        transform: translateY(-1px);
    }

    /* Stage Container */
    .idc-stage-card {
        background: #ffffff;
        border: 1px solid #dbe3ef;
        border-top: 3px solid #2563eb;
        border-radius: 18px;
        padding: 26px;
        box-shadow: 0 8px 26px rgba(15, 23, 42, 0.05);
    }

    .idc-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 18px;
        margin-bottom: 24px;
        border-bottom: 1px solid #e2e8f0;
    }

    .idc-tabs {
        display: inline-flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
        gap: 4px;
    }

    .idc-tab-btn {
        border: 0;
        background: transparent;
        color: #475569;
        font-size: 12.5px;
        font-weight: 700;
        padding: 7px 15px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .idc-tab-btn.active {
        background: #ffffff;
        color: #1e3a8a;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
    }

    .idc-cards-wrap {
        display: flex;
        justify-content: center;
        align-items: stretch;
        flex-wrap: wrap;
        gap: 28px;
        padding: 10px 0 8px;
    }

    .idc-card-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    .idc-side-caption {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #64748b;
    }

    /* Corporate CR80 Card */
    .emp-id-card {
        width: 350px;
        max-width: 100%;
        min-height: 525px;
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.15);
        border: 1px solid #cbd5e1;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .emp-id-top {
        background: linear-gradient(145deg, #0b162c 0%, #1e3a8a 58%, #2563eb 100%);
        color: #ffffff;
        padding: 14px 20px 56px;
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

    .emp-id-lanyard {
        width: 58px;
        height: 10px;
        background: rgba(15, 23, 42, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 999px;
        margin: 0 auto 12px;
        position: relative;
        z-index: 1;
    }

    .emp-id-company {
        font-size: 13.5px;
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
        width: 108px;
        height: 108px;
        border-radius: 50%;
        margin: -54px auto 12px;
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
        font-size: 38px;
        font-weight: 800;
        color: #ffffff;
    }

    .emp-id-body {
        padding: 0 20px 18px;
        text-align: center;
        flex: 1;
        display: flex;
        flex-direction: column;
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
        align-self: center;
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
        margin-top: auto;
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
    .emp-id-back-top {
        background: linear-gradient(145deg, #0b162c 0%, #1e3a8a 100%);
        padding: 14px 20px;
        text-align: center;
    }

    .emp-id-magstripe {
        height: 36px;
        background: #0f172a;
    }

    .emp-id-back-body {
        padding: 18px 20px 20px;
        text-align: left;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .emp-id-back-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 9px 0;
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
        margin-top: 16px;
        padding: 11px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 10.5px;
        line-height: 1.55;
        color: #475569;
        text-align: center;
    }

    .emp-id-sign {
        margin-top: auto;
        padding-top: 18px;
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
        min-width: 125px;
        text-align: center;
    }

    /* Dark Theme */
    body.dashboard-dark .idc-stage-card {
        background: #111c33 !important;
        border-color: rgba(148, 163, 184, 0.18) !important;
        border-top: 3px solid #3b82f6 !important;
    }

    body.dashboard-dark .idc-toolbar {
        border-color: rgba(148, 163, 184, 0.18) !important;
    }

    body.dashboard-dark .idc-tabs {
        background: #0b1324 !important;
    }

    body.dashboard-dark .idc-tab-btn {
        color: #94a3b8 !important;
    }

    body.dashboard-dark .idc-tab-btn.active {
        background: #2563eb !important;
        color: #ffffff !important;
    }

    body.dashboard-dark .idc-side-caption {
        color: #94a3b8 !important;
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
            flex-wrap: nowrap !important;
            gap: 24px !important;
        }
        #colFront,
        #colBack {
            display: flex !important;
        }
    }
</style>
@endpush

@section('content')

@php
    $user = $user ?? auth()->user();
    $personalInfo = $personalInfo ?? $user->personalInfo;

    $getValue = function ($model, array $fields, $default = 'N/A') {
        if (!$model) {
            return $default;
        }
        $attributes = $model->getAttributes();
        foreach ($fields as $field) {
            if (array_key_exists($field, $attributes) && $attributes[$field] !== null && $attributes[$field] !== '') {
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

    $name = $user->name ?? 'N/A';
    $email = $user->email ?? 'N/A';

    $employeeId = $getValue($user, ['employee_id', 'emp_id', 'employee_code'], null);
    if (!$employeeId) {
        $employeeId = $getValue($personalInfo, ['employee_id', 'emp_id', 'employee_code']);
    }

    $mobile = $getValue($user, ['personal_mobile', 'official_mobile', 'offical_mobile', 'mobile']);
    $department = $user->team->name ?? 'N/A';
    $designation = $personalInfo?->designation?->designation_name
        ?? $personalInfo?->designation?->name
        ?? $user->designation?->designation_name
        ?? $user->designation?->name
        ?? 'N/A';
    $manager = $user->manager->name ?? 'N/A';

    $joiningDate = $getValue($user, ['date_of_joining', 'joining_date', 'date_of_join'], null);
    if (!$joiningDate) {
        $joiningDate = $getValue($personalInfo, ['date_of_joining', 'joining_date', 'date_of_join'], null);
    }

    $location = $user->currentLocation->name
        ?? $user->branch->name
        ?? $user->baseLocation->name
        ?? $getValue($user, ['location', 'current_location', 'base_location']);

    $status = $user->status ?? 'Active';
    $bloodGroup = $getValue($personalInfo, ['blood_group']);
    $personalEmail = $getValue($personalInfo, ['personal_email', 'Personal_email']);

    $profilePhoto = $getValue($personalInfo, ['employee_photo', 'profile_photo', 'profile_image', 'photo', 'image'], null);
    if (!$profilePhoto) {
        $profilePhoto = $getValue($user, ['employee_photo', 'profile_photo', 'profile_image', 'photo', 'image'], null);
    }
    if (!$profilePhoto) {
        $profilePhoto = \App\Models\UserFaceRecognition::where('user_id', $user->id)
            ->whereNotNull('img_path')
            ->latest('id')
            ->value('img_path');
    }

    $profilePhotoUrl = $profilePhoto
        ? (filter_var($profilePhoto, FILTER_VALIDATE_URL) ? $profilePhoto : asset('storage/' . ltrim($profilePhoto, '/')))
        : null;

    $companyName = session('tenant_config.company_name')
        ?? session('tenant_config.system_config.company_name')
        ?? config('app.name', 'UNI Business Solutions');

    $displayEmpCode = $employeeId !== 'N/A'
        ? $employeeId
        : ('EMP-' . str_pad((string) ($user->id ?? 0), 4, '0', STR_PAD_LEFT));
@endphp

<div class="container-fluid idc-page">

    {{-- Top Hero Header --}}
    <div class="idc-hero">
        <div class="idc-hero-inner">
            <div class="idc-hero-left">
                <div class="idc-hero-icon">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <div>
                    <div class="idc-hero-badge">
                        <i class="fa-solid fa-shield-check"></i>
                        Official Corporate Identity
                    </div>
                    <h4>Digital Employee ID Card</h4>
                    <p>Preview, verify, or print your official employee identity badge.</p>
                </div>
            </div>

            <div class="idc-hero-actions">
                <a href="{{ route('profile') }}" class="idc-btn-glass">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Profile
                </a>
                <button type="button" class="idc-btn-print" onclick="window.print()">
                    <i class="fa-solid fa-print"></i>
                    Print / Save PDF
                </button>
            </div>
        </div>
    </div>

    {{-- ID Card Preview Stage --}}
    <div class="idc-stage-card">
        <div class="idc-toolbar">
            <div class="idc-tabs">
                <button type="button" class="idc-tab-btn active" id="tabBoth" onclick="setIdCardView('both')">
                    <i class="fa-solid fa-columns me-1"></i> Front &amp; Back
                </button>
                <button type="button" class="idc-tab-btn" id="tabFront" onclick="setIdCardView('front')">
                    <i class="fa-solid fa-user me-1"></i> Front Only
                </button>
                <button type="button" class="idc-tab-btn" id="tabBack" onclick="setIdCardView('back')">
                    <i class="fa-solid fa-circle-info me-1"></i> Back Only
                </button>
            </div>

            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2 fw-semibold">
                <i class="fa-solid fa-circle-check me-1"></i> Verified Active Card
            </span>
        </div>

        <div class="idc-cards-wrap" id="idCardPrintArea">
            {{-- FRONT SIDE --}}
            <div class="idc-card-col" id="colFront">
                <div class="idc-side-caption">Front Side</div>
                <div class="emp-id-card">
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
            </div>

            {{-- BACK SIDE --}}
            <div class="idc-card-col" id="colBack">
                <div class="idc-side-caption">Back Side</div>
                <div class="emp-id-card">
                    <div class="emp-id-back-top">
                        <div class="emp-id-lanyard" style="margin-bottom: 6px;"></div>
                        <div class="emp-id-company">{{ $companyName }}</div>
                    </div>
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

@endsection

@push('scripts')
<script>
    function setIdCardView(mode) {
        const colFront = document.getElementById('colFront');
        const colBack = document.getElementById('colBack');
        const tabBoth = document.getElementById('tabBoth');
        const tabFront = document.getElementById('tabFront');
        const tabBack = document.getElementById('tabBack');

        [tabBoth, tabFront, tabBack].forEach(btn => btn.classList.remove('active'));

        if (mode === 'front') {
            colFront.style.display = 'flex';
            colBack.style.display = 'none';
            tabFront.classList.add('active');
        } else if (mode === 'back') {
            colFront.style.display = 'none';
            colBack.style.display = 'flex';
            tabBack.classList.add('active');
        } else {
            colFront.style.display = 'flex';
            colBack.style.display = 'flex';
            tabBoth.classList.add('active');
        }
    }
</script>
@endpush
