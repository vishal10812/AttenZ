@extends('layouts.app')

@section('title', 'Change Password')

@push('styles')
<style>
    .cp-page {
        max-width: 1240px;
        margin: 0 auto;
        padding: 12px 6px 36px;
    }

    /* Hero Banner */
    .cp-hero {
        background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 24px 28px;
        margin-bottom: 22px;
        box-shadow: 0 12px 30px rgba(30, 58, 138, 0.22);
        position: relative;
        overflow: hidden;
    }

    .cp-hero::before {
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

    .cp-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .cp-hero-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .cp-hero-icon {
        width: 54px;
        height: 54px;
        min-width: 54px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #ffffff;
    }

    .cp-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #bfdbfe;
        margin-bottom: 4px;
    }

    .cp-hero h4 {
        margin: 0;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .cp-hero p {
        margin: 4px 0 0;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.82);
    }

    .cp-back-btn {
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
        transition: all 0.2s ease;
    }

    .cp-back-btn:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
        transform: translateY(-1px);
    }

    /* Cards */
    .cp-card {
        background: #ffffff;
        border: 1px solid #dbe3ef;
        border-top: 3px solid #2563eb;
        border-radius: 16px;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
        padding: 24px;
        height: 100%;
    }

    /* Account Summary Card */
    .cp-user-box {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 18px;
    }

    .cp-avatar {
        width: 62px;
        height: 62px;
        min-width: 62px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 800;
        overflow: hidden;
        border: 3px solid #dbeafe;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    .cp-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cp-user-name {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 3px;
        word-break: break-word;
    }

    .cp-user-email {
        font-size: 12.5px;
        color: #64748b;
        word-break: break-all;
    }

    .cp-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .cp-meta-tile {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .cp-meta-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .cp-meta-tile small {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .cp-meta-tile strong {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        word-break: break-word;
    }

    /* Live Checklist */
    .cp-checklist-box {
        margin-top: 18px;
        padding: 16px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .cp-checklist-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #334155;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .cp-check-item {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 12.5px;
        color: #64748b;
        margin-bottom: 8px;
        transition: color 0.2s ease;
    }

    .cp-check-item:last-child {
        margin-bottom: 0;
    }

    .cp-check-item i {
        font-size: 13px;
        color: #cbd5e1;
        transition: color 0.2s ease;
    }

    .cp-check-item.valid {
        color: #047857;
        font-weight: 600;
    }

    .cp-check-item.valid i {
        color: #10b981;
    }

    /* Form Panel */
    .cp-form-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 22px;
    }

    .cp-form-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        border-radius: 12px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .cp-form-header h5 {
        margin: 0 0 3px;
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
    }

    .cp-form-header p {
        margin: 0;
        font-size: 12.5px;
        color: #64748b;
    }

    .cp-field {
        margin-bottom: 20px;
    }

    .cp-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 7px;
    }

    .cp-input-group {
        position: relative;
    }

    .cp-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
        pointer-events: none;
    }

    .cp-input-group .form-control {
        height: 46px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 44px 10px 40px;
        font-size: 13.5px;
        color: #0f172a;
        background: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .cp-input-group .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .cp-input-group .form-control.is-invalid {
        border-color: #dc2626;
    }

    .cp-toggle-btn {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: 0;
        color: #64748b;
        cursor: pointer;
        padding: 4px 6px;
        font-size: 14px;
        border-radius: 6px;
    }

    .cp-toggle-btn:hover {
        color: #2563eb;
        background: #eff6ff;
    }

    /* Strength Meter */
    .cp-strength-wrap {
        margin-top: 9px;
    }

    .cp-strength-bar {
        height: 6px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .cp-strength-fill {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        transition: width 0.25s ease, background-color 0.25s ease;
    }

    .cp-strength-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 5px;
        font-size: 11.5px;
        color: #64748b;
    }

    .cp-match-text {
        margin-top: 6px;
        font-size: 12px;
        font-weight: 600;
        display: none;
        align-items: center;
        gap: 6px;
    }

    .cp-match-text.match {
        display: flex;
        color: #059669;
    }

    .cp-match-text.mismatch {
        display: flex;
        color: #dc2626;
    }

    .cp-tip-box {
        padding: 13px 16px;
        border-radius: 12px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 6px;
    }

    .cp-tip-box i {
        color: #2563eb;
        font-size: 16px;
        margin-top: 2px;
    }

    .cp-tip-box h6 {
        margin: 0 0 3px;
        font-size: 12.5px;
        font-weight: 700;
        color: #1e3a8a;
    }

    .cp-tip-box p {
        margin: 0;
        font-size: 12px;
        line-height: 1.55;
        color: #3b5998;
    }

    .cp-form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding-top: 20px;
        margin-top: 22px;
        border-top: 1px solid #e2e8f0;
    }

    .cp-btn-cancel {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .cp-btn-cancel:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .cp-btn-submit {
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        color: #ffffff;
        border: 0;
        border-radius: 10px;
        padding: 10px 22px;
        font-size: 13.5px;
        font-weight: 600;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.26);
        transition: all 0.2s ease;
    }

    .cp-btn-submit:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #1e40af, #1d4ed8);
        transform: translateY(-1px);
    }

    /* Dark Theme Support */
    body.dashboard-dark .cp-card {
        background: #111c33 !important;
        border-color: rgba(148, 163, 184, 0.18) !important;
        border-top: 3px solid #3b82f6 !important;
    }

    body.dashboard-dark .cp-user-box,
    body.dashboard-dark .cp-form-header,
    body.dashboard-dark .cp-form-footer {
        border-color: rgba(148, 163, 184, 0.18) !important;
    }

    body.dashboard-dark .cp-user-name,
    body.dashboard-dark .cp-meta-tile strong,
    body.dashboard-dark .cp-form-header h5,
    body.dashboard-dark .cp-label,
    body.dashboard-dark .cp-checklist-title {
        color: #f1f5f9 !important;
    }

    body.dashboard-dark .cp-user-email,
    body.dashboard-dark .cp-meta-tile small,
    body.dashboard-dark .cp-form-header p,
    body.dashboard-dark .cp-check-item,
    body.dashboard-dark .cp-strength-meta {
        color: #94a3b8 !important;
    }

    body.dashboard-dark .cp-meta-tile,
    body.dashboard-dark .cp-checklist-box {
        background: rgba(255, 255, 255, 0.04) !important;
        border-color: rgba(148, 163, 184, 0.16) !important;
    }

    body.dashboard-dark .cp-meta-icon,
    body.dashboard-dark .cp-form-icon {
        background: rgba(59, 130, 246, 0.18) !important;
        color: #60a5fa !important;
    }

    body.dashboard-dark .cp-input-group .form-control {
        background: #0b1324 !important;
        border-color: rgba(148, 163, 184, 0.25) !important;
        color: #f8fafc !important;
    }

    body.dashboard-dark .cp-input-group .form-control::placeholder {
        color: #64748b !important;
    }

    body.dashboard-dark .cp-strength-bar {
        background: rgba(148, 163, 184, 0.2);
    }

    body.dashboard-dark .cp-tip-box {
        background: rgba(37, 99, 235, 0.12) !important;
        border-color: rgba(59, 130, 246, 0.28) !important;
    }

    body.dashboard-dark .cp-tip-box h6 {
        color: #93c5fd !important;
    }

    body.dashboard-dark .cp-tip-box p {
        color: #bfdbfe !important;
    }

    body.dashboard-dark .cp-btn-cancel {
        background: rgba(255, 255, 255, 0.08) !important;
        border-color: rgba(148, 163, 184, 0.22) !important;
        color: #e2e8f0 !important;
    }

    body.dashboard-dark .cp-check-item.valid {
        color: #34d399 !important;
    }

    @media (max-width: 767px) {
        .cp-hero {
            padding: 20px;
        }
        .cp-card {
            padding: 18px;
        }
        .cp-form-footer {
            flex-direction: column-reverse;
        }
        .cp-form-footer .cp-btn-cancel,
        .cp-form-footer .cp-btn-submit {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

@php
    $loggedInUser = auth()->user();
    $userName = $loggedInUser->name ?? 'User';
    $userEmail = $loggedInUser->email ?? 'Email not available';

    $nameParts = preg_split('/\s+/', trim($userName));
    $userInitials = strtoupper(
        substr($nameParts[0] ?? 'U', 0, 1) .
        (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : '')
    );

    $avatarPath = $loggedInUser->profile_photo ?? $loggedInUser->photo ?? null;
    $avatarUrl = null;
    if (!empty($avatarPath)) {
        if (str_starts_with($avatarPath, 'http://') || str_starts_with($avatarPath, 'https://')) {
            $avatarUrl = $avatarPath;
        } elseif (file_exists(public_path('storage/' . ltrim($avatarPath, '/')))) {
            $avatarUrl = asset('storage/' . ltrim($avatarPath, '/'));
        }
    }
@endphp

<div class="container-fluid cp-page">

    {{-- Top Hero Banner --}}
    <div class="cp-hero">
        <div class="cp-hero-inner">
            <div class="cp-hero-left">
                <div class="cp-hero-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <div class="cp-hero-badge">
                        <i class="fa-solid fa-lock"></i>
                        Account Security
                    </div>
                    <h4>Change Password</h4>
                    <p>Keep your AttenZ account protected with a strong, unique password.</p>
                </div>
            </div>

            <a href="{{ route('profile') }}" class="cp-back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Profile
            </a>
        </div>
    </div>

    <div class="row g-4">

        {{-- Left Column: Account Overview & Live Checklist --}}
        <div class="col-lg-4">
            <div class="cp-card">
                <div class="cp-user-box">
                    <div class="cp-avatar">
                        @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="{{ $userName }}">
                        @else
                            {{ $userInitials }}
                        @endif
                    </div>
                    <div class="min-w-0">
                        <h6 class="cp-user-name">{{ $userName }}</h6>
                        <div class="cp-user-email">{{ $userEmail }}</div>
                        <div class="cp-status-pill">
                            <i class="fa-solid fa-circle-check"></i>
                            Active Account
                        </div>
                    </div>
                </div>

                <div class="cp-meta-tile">
                    <div class="cp-meta-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <small>Account Holder</small>
                        <strong>{{ $userName }}</strong>
                    </div>
                </div>

                <div class="cp-meta-tile">
                    <div class="cp-meta-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <small>Registered Email</small>
                        <strong>{{ $userEmail }}</strong>
                    </div>
                </div>

                <div class="cp-checklist-box">
                    <div class="cp-checklist-title">
                        <i class="fa-solid fa-list-check text-primary"></i>
                        Password Requirements
                    </div>

                    <div class="cp-check-item" id="rule-length">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Minimum 8 characters</span>
                    </div>
                    <div class="cp-check-item" id="rule-case">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Uppercase &amp; lowercase letters</span>
                    </div>
                    <div class="cp-check-item" id="rule-num-sym">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>At least 1 number or symbol</span>
                    </div>
                    <div class="cp-check-item" id="rule-diff">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Different from current password</span>
                    </div>
                    <div class="cp-check-item" id="rule-match">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Matches confirm password</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Change Password Form --}}
        <div class="col-lg-8">
            <div class="cp-card">

                @include('partials.message')

                <div class="cp-form-header">
                    <div class="cp-form-icon">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <div>
                        <h5>Update Your Password</h5>
                        <p>Verify your current password and set a new password below.</p>
                    </div>
                </div>

                <form action="{{ route('password.update') }}" method="POST" id="changePasswordForm">
                    @csrf

                    {{-- Current Password --}}
                    <div class="cp-field">
                        <label class="cp-label" for="current_password">
                            <span>Current Password <span class="text-danger">*</span></span>
                        </label>

                        <div class="cp-input-group">
                            <i class="fa-solid fa-lock cp-input-icon"></i>
                            <input type="password"
                                   name="current_password"
                                   id="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   placeholder="Enter your current password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button"
                                    class="cp-toggle-btn"
                                    aria-label="Toggle current password visibility"
                                    onclick="togglePassword('current_password', this)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        @error('current_password')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- New Password --}}
                    <div class="cp-field">
                        <label class="cp-label" for="new_password">
                            <span>New Password <span class="text-danger">*</span></span>
                        </label>

                        <div class="cp-input-group">
                            <i class="fa-solid fa-key cp-input-icon"></i>
                            <input type="password"
                                   name="password"
                                   id="new_password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Enter new password (min. 8 characters)"
                                   autocomplete="new-password"
                                   required>
                            <button type="button"
                                    class="cp-toggle-btn"
                                    aria-label="Toggle new password visibility"
                                    onclick="togglePassword('new_password', this)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        <div class="cp-strength-wrap">
                            <div class="cp-strength-bar">
                                <div class="cp-strength-fill" id="strengthFill"></div>
                            </div>
                            <div class="cp-strength-meta">
                                <span>Password strength</span>
                                <strong id="strengthLabel">Not entered</strong>
                            </div>
                        </div>

                        @error('password')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Confirm New Password --}}
                    <div class="cp-field">
                        <label class="cp-label" for="confirm_password">
                            <span>Confirm New Password <span class="text-danger">*</span></span>
                        </label>

                        <div class="cp-input-group">
                            <i class="fa-solid fa-shield-check cp-input-icon"></i>
                            <input type="password"
                                   name="password_confirmation"
                                   id="confirm_password"
                                   class="form-control"
                                   placeholder="Re-enter your new password"
                                   autocomplete="new-password"
                                   required>
                            <button type="button"
                                    class="cp-toggle-btn"
                                    aria-label="Toggle confirm password visibility"
                                    onclick="togglePassword('confirm_password', this)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        <div class="cp-match-text" id="matchIndicator"></div>
                    </div>

                    {{-- Security Tip --}}
                    <div class="cp-tip-box">
                        <i class="fa-solid fa-circle-info"></i>
                        <div>
                            <h6>Security Best Practice</h6>
                            <p>
                                Avoid reusing passwords from other accounts. After changing your password,
                                use your new credentials the next time you sign in on web or mobile.
                            </p>
                        </div>
                    </div>

                    {{-- Footer Actions --}}
                    <div class="cp-form-footer">
                        <a href="{{ route('profile') }}" class="cp-btn-cancel">
                            <i class="fa-solid fa-xmark me-1"></i>
                            Cancel
                        </a>

                        <button type="submit" class="cp-btn-submit" id="submitPasswordBtn">
                            <i class="fa-solid fa-shield-halved me-2"></i>
                            Update Password
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const currentInput = document.getElementById('current_password');
        const newInput = document.getElementById('new_password');
        const confirmInput = document.getElementById('confirm_password');

        const ruleLength = document.getElementById('rule-length');
        const ruleCase = document.getElementById('rule-case');
        const ruleNumSym = document.getElementById('rule-num-sym');
        const ruleDiff = document.getElementById('rule-diff');
        const ruleMatch = document.getElementById('rule-match');

        const strengthFill = document.getElementById('strengthFill');
        const strengthLabel = document.getElementById('strengthLabel');
        const matchIndicator = document.getElementById('matchIndicator');
        const form = document.getElementById('changePasswordForm');
        const submitBtn = document.getElementById('submitPasswordBtn');

        function setRule(el, isValid) {
            if (!el) return;
            el.classList.toggle('valid', isValid);
        }

        function evaluatePassword() {
            const cur = currentInput.value;
            const val = newInput.value;
            const conf = confirmInput.value;

            const hasLen = val.length >= 8;
            const hasCase = /[a-z]/.test(val) && /[A-Z]/.test(val);
            const hasNumSym = /[0-9]/.test(val) || /[^A-Za-z0-9]/.test(val);
            const isDiff = val.length > 0 && val !== cur;
            const isMatch = val.length > 0 && conf.length > 0 && val === conf;

            setRule(ruleLength, hasLen);
            setRule(ruleCase, hasCase);
            setRule(ruleNumSym, hasNumSym);
            setRule(ruleDiff, isDiff);
            setRule(ruleMatch, isMatch);

            // Strength meter
            let score = 0;
            if (val.length >= 8) score++;
            if (val.length >= 12) score++;
            if (hasCase) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            if (!val.length) {
                strengthFill.style.width = '0%';
                strengthFill.style.backgroundColor = '#e2e8f0';
                strengthLabel.textContent = 'Not entered';
                strengthLabel.style.color = '';
            } else if (score <= 2) {
                strengthFill.style.width = '30%';
                strengthFill.style.backgroundColor = '#ef4444';
                strengthLabel.textContent = 'Weak';
                strengthLabel.style.color = '#ef4444';
            } else if (score === 3) {
                strengthFill.style.width = '60%';
                strengthFill.style.backgroundColor = '#f59e0b';
                strengthLabel.textContent = 'Fair';
                strengthLabel.style.color = '#d97706';
            } else if (score === 4) {
                strengthFill.style.width = '82%';
                strengthFill.style.backgroundColor = '#3b82f6';
                strengthLabel.textContent = 'Good';
                strengthLabel.style.color = '#2563eb';
            } else {
                strengthFill.style.width = '100%';
                strengthFill.style.backgroundColor = '#10b981';
                strengthLabel.textContent = 'Strong';
                strengthLabel.style.color = '#059669';
            }

            // Confirm match indicator
            if (!conf.length) {
                matchIndicator.className = 'cp-match-text';
                matchIndicator.innerHTML = '';
            } else if (val === conf) {
                matchIndicator.className = 'cp-match-text match';
                matchIndicator.innerHTML = '<i class="fa-solid fa-circle-check"></i> Passwords match';
            } else {
                matchIndicator.className = 'cp-match-text mismatch';
                matchIndicator.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Passwords do not match';
            }
        }

        [currentInput, newInput, confirmInput].forEach(function (el) {
            el.addEventListener('input', evaluatePassword);
        });

        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Updating...';
        });
    });
</script>
@endpush
