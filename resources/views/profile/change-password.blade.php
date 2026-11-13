
@extends('layouts.app')

@section('title', 'Change Password')

@push('styles')
<style>
    .change-password-page {
        padding: 25px 10px;
    }

    .main-password-card {
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e9edf5;
        box-shadow: 0 8px 35px rgba(35, 50, 80, 0.08);
    }

    /* Page Header */
    .page-heading {
        padding: 22px 25px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .page-heading h4 {
        font-size: 20px;
        font-weight: 700;
        color: #24324a;
        margin: 0;
    }

    .page-heading p {
        font-size: 13px;
        color: #8993a4;
        margin: 5px 0 0;
    }

    /* Profile Panel */
    .profile-panel {
        height: 100%;
        min-height: 520px;
        padding: 28px 22px;
        background: linear-gradient(145deg, #4338ca, #2563eb 55%, #0891b2);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .profile-panel::before {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        background: rgba(255,255,255,0.09);
        border-radius: 50%;
        top: -90px;
        right: -80px;
    }

    .profile-panel::after {
        content: "";
        position: absolute;
        width: 170px;
        height: 170px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
        bottom: -75px;
        left: -70px;
    }

    .profile-content {
        position: relative;
        z-index: 1;
    }

    .profile-label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.3px;
        color: rgba(255,255,255,0.75);
        margin-bottom: 28px;
    }

    .profile-avatar {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fff, #dbeafe);
        color: #3730a3;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 36px;
        font-weight: 800;
        border: 5px solid rgba(255,255,255,0.35);
        margin-bottom: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .profile-name {
        font-size: 22px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 6px;
        word-break: break-word;
    }

    .profile-email {
        font-size: 13px;
        color: rgba(255,255,255,0.82);
        word-break: break-word;
    }

    .profile-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 18px;
        padding: 7px 13px;
        background: rgba(255,255,255,0.17);
        border: 1px solid rgba(255,255,255,0.22);
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }

    .profile-divider {
        border-color: rgba(255,255,255,0.22);
        margin: 28px 0 22px;
    }

    .profile-detail {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 20px;
    }

    .profile-detail-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 9px;
        background: rgba(255,255,255,0.17);
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 14px;
    }

    .profile-detail small {
        display: block;
        color: rgba(255,255,255,0.68);
        font-size: 11px;
        margin-bottom: 4px;
    }

    .profile-detail strong {
        display: block;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        word-break: break-word;
    }

    .profile-security-note {
        margin-top: 28px;
        padding: 13px;
        background: rgba(255,255,255,0.13);
        border: 1px solid rgba(255,255,255,0.18);
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.7;
        color: rgba(255,255,255,0.9);
    }

    /* Password Form */
    .password-form-panel {
        padding: 30px;
    }

    .form-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 25px;
    }

    .form-heading-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #ede9fe, #dbeafe);
        color: #4f46e5;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
    }

    .form-heading h5 {
        color: #26344a;
        font-weight: 700;
        font-size: 17px;
        margin: 0 0 4px;
    }

    .form-heading p {
        color: #929bad;
        font-size: 12px;
        margin: 0;
    }

    .password-field {
        margin-bottom: 21px;
    }

    .password-field label {
        display: block;
        color: #344054;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .password-input-wrap {
        position: relative;
    }

    .password-input-wrap .form-control {
        height: 47px;
        border: 1px solid #dfe5ee;
        border-radius: 9px;
        padding: 10px 45px 10px 14px;
        font-size: 13px;
        box-shadow: none;
    }

    .password-input-wrap .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.10);
    }

    .password-toggle {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: 0;
        color: #8993a4;
        cursor: pointer;
        font-size: 14px;
    }

    .password-toggle:hover {
        color: #4f46e5;
    }

    .password-tip {
        padding: 14px 15px;
        border-radius: 10px;
        background: #eff6ff;
        border-left: 4px solid #3b82f6;
        margin-top: 8px;
    }

    .password-tip h6 {
        color: #1e40af;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .password-tip p {
        color: #526783;
        font-size: 11px;
        margin: 0;
        line-height: 1.7;
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        border-top: 1px solid #edf0f5;
        padding-top: 22px;
        margin-top: 25px;
    }

    .btn-cancel {
        background: #f1f3f7;
        color: #536174;
        border: 1px solid #e3e7ed;
        border-radius: 8px;
        padding: 10px 19px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-update {
        background: linear-gradient(135deg, #4f46e5, #2563eb);
        color: #fff;
        border: 0;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(79,70,229,0.22);
    }

    .btn-update:hover {
        color: #fff;
        background: linear-gradient(135deg, #4338ca, #1d4ed8);
    }

    .btn-cancel:hover {
        background: #e8ebf1;
        color: #344054;
    }

    @media(max-width: 767px) {
        .profile-panel {
            min-height: auto;
            padding: 25px 20px;
        }

        .password-form-panel {
            padding: 22px 18px;
        }

        .profile-avatar {
            width: 85px;
            height: 85px;
            font-size: 29px;
        }

        .profile-name {
            font-size: 19px;
        }

        .form-footer {
            flex-direction: column;
        }

        .form-footer .btn {
            width: 100%;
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
@endphp

<div class="container-fluid change-password-page">

    <div class="main-password-card">

        {{-- Page Header --}}
        <div class="page-heading">
            <div>
                <h4>
                    <i class="fa-solid fa-user-lock text-primary me-2"></i>
                    My Account Security
                </h4>
                <p>Manage your profile password and account security.</p>
            </div>

            <a href="{{ route('profile') }}"
               class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i>
                Back to Profile
            </a>
        </div>

        <div class="row g-0">

            {{-- Logged-in User Profile --}}
            <div class="col-lg-4">

                <div class="profile-panel">

                    <div class="profile-content">

                        <div class="profile-label">
                            <i class="fa-solid fa-id-card me-2"></i>
                            Personal Account
                        </div>

                        {{-- User Avatar --}}
                        <div class="profile-avatar">
                            {{ $userInitials }}
                        </div>

                        {{-- User Name and Email --}}
                        <h3 class="profile-name">
                            {{ $userName }}
                        </h3>

                        <div class="profile-email">
                            <i class="fa-solid fa-envelope me-1"></i>
                            {{ $userEmail }}
                        </div>

                        <div class="profile-badge">
                            <i class="fa-solid fa-circle-check"></i>
                            Logged-in Account
                        </div>

                        <hr class="profile-divider">

                        <div class="profile-detail">
                            <div class="profile-detail-icon">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <small>Account Name</small>
                                <strong>{{ $userName }}</strong>
                            </div>
                        </div>

                        <div class="profile-detail">
                            <div class="profile-detail-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <small>Email Address</small>
                                <strong>{{ $userEmail }}</strong>
                            </div>
                        </div>

                        <div class="profile-detail">
                            <div class="profile-detail-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div>
                                <small>Security Status</small>
                                <strong>Password Protected</strong>
                            </div>
                        </div>

                        <div class="profile-security-note">
                            <i class="fa-solid fa-lock me-2"></i>
                            You are changing the password of the account currently logged in.
                        </div>

                    </div>
                </div>

            </div>

            {{-- Change Password Form --}}
            <div class="col-lg-8">

                <div class="password-form-panel">

                    @include('partials.message')

                    <div class="form-heading">
                        <div class="form-heading-icon">
                            <i class="fa-solid fa-key"></i>
                        </div>
                        <div>
                            <h5>Change Your Password</h5>
                            <p>Enter your current password to continue.</p>
                        </div>
                    </div>

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf

                        {{-- Current Password --}}
                        <div class="password-field">

                            <label>
                                Current Password
                                <span class="text-danger">*</span>
                            </label>

                            <div class="password-input-wrap">
                                <input type="password"
                                       name="current_password"
                                       id="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       placeholder="Enter current password"
                                       autocomplete="current-password"
                                       required>

                                <button type="button"
                                        class="password-toggle"
                                        onclick="togglePassword('current_password', this)">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>

                            @error('current_password')
                                <small class="text-danger mt-1 d-block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- New Password --}}
                        <div class="password-field">

                            <label>
                                New Password
                                <span class="text-danger">*</span>
                            </label>

                            <div class="password-input-wrap">
                                <input type="password"
                                       name="password"
                                       id="new_password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Enter new password"
                                       autocomplete="new-password"
                                       required>

                                <button type="button"
                                        class="password-toggle"
                                        onclick="togglePassword('new_password', this)">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>

                            @error('password')
                                <small class="text-danger mt-1 d-block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- Confirm Password --}}
                        <div class="password-field">

                            <label>
                                Confirm New Password
                                <span class="text-danger">*</span>
                            </label>

                            <div class="password-input-wrap">
                                <input type="password"
                                       name="password_confirmation"
                                       id="confirm_password"
                                       class="form-control"
                                       placeholder="Confirm new password"
                                       autocomplete="new-password"
                                       required>

                                <button type="button"
                                        class="password-toggle"
                                        onclick="togglePassword('confirm_password', this)">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>

                        </div>

                        {{-- Password Tips --}}
                        <div class="password-tip">
                            <h6>
                                <i class="fa-solid fa-lightbulb me-1"></i>
                                Password Security Tips
                            </h6>
                            <p>
                                Use at least 8 characters and choose a password
                                different from your current password.
                                Confirm your new password carefully before updating.
                            </p>
                        </div>

                        {{-- Form Buttons --}}
                        <div class="form-footer">

                            <a href="{{ route('profile') }}"
                               class="btn btn-cancel">
                                <i class="fa-solid fa-xmark me-1"></i>
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-update">
                                <i class="fa-solid fa-shield-halved me-2"></i>
                                Update Password
                            </button>

                        </div>

                    </form>

                </div>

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
</script>
@endpush