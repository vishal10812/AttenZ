<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign in | AttenZ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        :root {

            --navy: #101c3a;

            --navy-soft: #17284d;

            --blue: #3867f5;

            --blue-dark: #2853df;

            --ink: #172033;

            --muted: #778198;

            --line: #e6eaf2;

            --surface: #f5f7fc;

            --success: #15803d;

            --danger: #dc3545;

        }

        * { box-sizing: border-box; }

        body {

            margin: 0;

            min-height: 100vh;

            font-family: 'Inter', sans-serif;

            color: var(--ink);

            background: var(--surface);

            -webkit-font-smoothing: antialiased;

        }

        .auth-layout {

            min-height: 100vh;

            display: grid;

            grid-template-columns: minmax(0, 1.02fr) minmax(460px, .98fr);

        }

        /* Brand panel */

        .brand-panel {

            position: relative;

            display: flex;

            align-items: center;

            overflow: hidden;

            min-height: 100vh;

            padding: clamp(36px, 6vw, 88px);

            color: #fff;

            background:

                radial-gradient(circle at 15% 15%, rgba(76, 123, 255, .28), transparent 30%),

                radial-gradient(circle at 90% 85%, rgba(58, 101, 238, .22), transparent 28%),

                linear-gradient(145deg, #0d1730 0%, #13244a 55%, #1a3470 100%);

        }

        .brand-panel::before {

            content: "";

            position: absolute;

            inset: 0;

            opacity: .14;

            background-image: linear-gradient(rgba(255,255,255,.12) 1px, transparent 1px),

                              linear-gradient(90deg, rgba(255,255,255,.12) 1px, transparent 1px);

            background-size: 46px 46px;

            mask-image: linear-gradient(to bottom right, black, transparent 82%);

            pointer-events: none;

        }

        .orb {

            position: absolute;

            width: 410px;

            height: 410px;

            right: -190px;

            top: 9%;

            border: 1px solid rgba(255,255,255,.12);

            border-radius: 50%;

            box-shadow: 0 0 0 38px rgba(255,255,255,.025), 0 0 0 78px rgba(255,255,255,.02);

            pointer-events: none;

        }

        .brand-inner { position: relative; z-index: 1; width: 100%; max-width: 590px; }

        .brand-lockup {

            display: inline-flex;

            align-items: center;

            gap: 12px;

            margin-bottom: clamp(58px, 10vh, 112px);

        }

        .brand-mark {

            width: 44px;

            height: 44px;

            display: grid;

            place-items: center;

            border: 1px solid rgba(255,255,255,.2);

            border-radius: 14px;

            color: #fff;

            background: linear-gradient(145deg, #4779ff, #2c55d8);

            box-shadow: 0 10px 28px rgba(0,0,0,.18);

            font-size: 19px;

        }

        .brand-name { font-size: 28px; font-weight: 800; letter-spacing: -1.2px; line-height: 1; }

        .brand-name span { color: #91b1ff; font-weight: 500; }

        .brand-kicker {

            display: inline-flex;

            align-items: center;

            gap: 9px;

            margin-bottom: 20px;

            color: #b9ccff;

            font-size: 11px;

            font-weight: 700;

            letter-spacing: 1.8px;

            text-transform: uppercase;

        }

        .brand-kicker::before { content: ""; width: 22px; height: 2px; background: #7fa2ff; }

        .brand-title {

            max-width: 540px;

            margin: 0 0 22px;

            font-size: clamp(38px, 4.2vw, 59px);

            line-height: 1.08;

            letter-spacing: -2.5px;

            font-weight: 800;

        }

        .brand-title span { color: #91b1ff; }

        .brand-description {

            max-width: 455px;

            margin: 0;

            color: rgba(235,241,255,.72);

            font-size: 15px;

            line-height: 1.9;

        }

        .feature-stack { display: grid; gap: 17px; margin-top: 42px; }

        .feature-row {

            display: flex;

            align-items: center;

            gap: 13px;

            color: rgba(247,249,255,.91);

            font-size: 13px;

            font-weight: 500;

        }

        .feature-icon {

            display: grid;

            place-items: center;

            width: 34px;

            height: 34px;

            flex: 0 0 34px;

            border: 1px solid rgba(255,255,255,.13);

            border-radius: 11px;

            color: #a8c0ff;

            background: rgba(255,255,255,.07);

        }

        .brand-bottom {

            position: absolute;

            z-index: 1;

            bottom: 30px;

            left: clamp(36px, 6vw, 88px);

            color: rgba(224,232,255,.48);

            font-size: 11px;

            letter-spacing: .2px;

        }

        /* Form panel */

        .form-panel {

            display: flex;

            align-items: center;

            justify-content: center;

            min-height: 100vh;

            padding: 48px clamp(28px, 5.4vw, 86px);

            background: #fff;

        }

        .auth-card { width: 100%; max-width: 430px; }

        .mobile-lockup { display: none; align-items: center; gap: 10px; margin-bottom: 42px; }

        .mobile-lockup .brand-mark { width: 39px; height: 39px; border-radius: 12px; }

        .mobile-lockup .brand-name { color: var(--navy); font-size: 25px; }

        .secure-pill {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding: 8px 11px;

            margin-bottom: 22px;

            border: 1px solid #e0e9ff;

            border-radius: 8px;

            color: #3159cb;

            background: #f4f7ff;

            font-size: 10px;

            font-weight: 800;

            letter-spacing: .8px;

        }

        .page-title { margin: 0 0 9px; color: #15213b; font-size: 31px; line-height: 1.2; letter-spacing: -1.1px; font-weight: 800; }

        .page-subtitle { margin: 0 0 30px; color: var(--muted); font-size: 13px; line-height: 1.8; }

        .progress-steps { display: flex; align-items: center; gap: 12px; margin-bottom: 30px; }

        .progress-step { display: flex; align-items: center; gap: 9px; white-space: nowrap; color: #98a1b2; font-size: 11px; font-weight: 700; }

        .step-badge { display: grid; place-items: center; width: 29px; height: 29px; border-radius: 9px; color: #8b95a7; background: #f0f2f7; font-size: 11px; }

        .progress-step.active { color: var(--blue); }

        .progress-step.active .step-badge { color: #fff; background: var(--blue); box-shadow: 0 5px 12px rgba(56,103,245,.2); }

        .progress-step.complete .step-badge { color: var(--success); background: #e6f8ed; }

        .progress-line { height: 1px; flex: 1; background: #e8ebf2; }

        .field-block { margin-bottom: 19px; }

        .form-label { display: block; margin-bottom: 8px; color: #344054; font-size: 12px; font-weight: 700; }

        .input-shell { position: relative; }

        .input-shell > .field-icon { position: absolute; z-index: 2; top: 50%; left: 15px; transform: translateY(-50%); color: #9aa4b5; font-size: 14px; pointer-events: none; }

        .form-control {

            width: 100%;

            height: 51px;

            padding: 12px 15px 12px 43px;

            border: 1px solid #e1e6ef;

            border-radius: 11px;

            color: #202b40;

            background: #fbfcfe;

            font-family: inherit;

            font-size: 13px;

            box-shadow: none;

            transition: border-color .2s, box-shadow .2s, *background* .2s;

        }

        .form-control::placeholder { color: #a4adbb; }

        .form-control:focus { border-color: #85a5ff; background: #fff; box-shadow: 0 0 0 4px rgba(56,103,245,.09); }

        .form-control.is-invalid { border-color: var(--danger); }

        .password-control { padding-right: 48px; }

        .password-toggle { position: absolute; z-index: 3; top: 50%; right: 11px; transform: translateY(-50%); padding: 7px; border: 0; color: #8e98aa; background: transparent; }

        .password-toggle:hover { color: var(--blue); }

        .helper-text { display: flex; align-items: flex-start; gap: 8px; margin-top: 10px; color: #8b95a6; font-size: 11px; line-height: 1.6; }

        .helper-text i { margin-top: 2px; color: #6c8df6; }

        .status-message { min-height: 19px; margin-top: 8px; font-size: 11px; font-weight: 600; }

        .login-fields { margin-top: 25px; padding-top: 24px; border-top: 1px solid #edf0f5; }

        .login-fields[hidden] { display: none !important; }

        .primary-button {

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 10px;

            width: 100%;

            min-height: 51px;

            margin-top: 23px;

            border: 0;

            border-radius: 11px;

            color: #fff;

            background: linear-gradient(105deg, #3867f5, #2d57e5);

            box-shadow: 0 8px 18px rgba(56,103,245,.16);

            font-family: inherit;

            font-size: 13px;

            font-weight: 750;

            transition: transform .2s, box-shadow .2s, *background* .2s;

        }

        .primary-button:hover:not(:disabled) { transform: translateY(-1px); background: linear-gradient(105deg, #2e5be7, #234bd2); box-shadow: 0 11px 22px rgba(56,103,245,.23); }

        .primary-button:disabled { cursor: not-allowed; opacity: .65; box-shadow: none; }

        .form-error { margin-top: 6px; color: var(--danger); font-size: 11px; }

        .top-error { padding: 12px 14px; margin-bottom: 19px; border: 1px solid #f6d4d8; border-radius: 10px; color: #a61e2d; background: #fff5f6; font-size: 12px; }

        .form-footer { margin-top: 38px; text-align: center; color: #a0a8b7; font-size: 10px; line-height: 1.8; }

        .form-footer img { display: block; max-width: 145px; height: 32px; object-fit: contain; margin: 0 auto 12px; }

        .footer-security { display: inline-flex; align-items: center; gap: 6px; color: #8c96a7; }

        @media (max-width: 1000px) {

            .auth-layout { grid-template-columns: minmax(0, .85fr) minmax(440px, 1.15fr); }

            .brand-panel { padding: 42px; }

            .brand-title { font-size: 43px; }

            .brand-bottom { left: 42px; }

            .form-panel { padding: 38px; }

        }

        @media (max-width: 760px) {

            .auth-layout { display: block; }

            .brand-panel { display: none; }

            .form-panel { min-height: 100vh; padding: 30px 23px; }

            .auth-card { max-width: 450px; }

            .mobile-lockup { display: flex; }

            .page-title { font-size: 29px; }

            .form-footer { margin-top: 32px; }

        }

        @media (max-width: 420px) {

            .form-panel { padding: 25px 19px; }

            .mobile-lockup { margin-bottom: 32px; }

            .page-title { font-size: 26px; }

            .progress-steps { gap: 8px; }

            .progress-step { gap: 7px; font-size: 10px; }

            .progress-line { min-width: 20px; margin: 0 2px; }

        }

        @media (prefers-reduced-motion: reduce) {

            *, *::before, *::after { transition: none !important; scroll-behavior: auto !important; }

        }

    </style>

</head>

<body>

@php

    $currentClientCode = strtolower(trim((string) ($clientCode ?? request()->route('customer_code', 'uni'))));

    $showLoginFields = $errors->has('email') || $errors->has('password');

@endphp

<div class="auth-layout">

    <aside class="brand-panel" aria-label="AttenZ workspace information">

        <div class="orb"></div>

        <div class="brand-inner">

            <div class="brand-lockup">

                <div class="brand-mark"><i class="fa-solid fa-layer-group"></i></div>

                <div class="brand-name">Atten<span>Z</span></div>

            </div>

            <div class="brand-kicker">Workforce management platform</div>

            <h1 class="brand-title">Everything at work.<br><span>Connected.</span></h1>

            <p class="brand-description">

                A simpler way to manage attendance, leave, timesheets and your everyday workforce operations — all in one secure workspace.

            </p>

            <div class="feature-stack">

                <div class="feature-row">

                    <span class="feature-icon"><i class="fa-solid fa-shield-halved"></i></span>

                    <span>Secure, organization-based access</span>

                </div>

                <div class="feature-row">

                    <span class="feature-icon"><i class="fa-solid fa-people-group"></i></span>

                    <span>One workspace for your team</span>

                </div>

                <div class="feature-row">

                    <span class="feature-icon"><i class="fa-regular fa-calendar-check"></i></span>

                    <span>Attendance, leave and timesheets together</span>

                </div>

            </div>

        </div>

        <div class="brand-bottom">Designed for productive teams · AttenZ</div>

    </aside>

    <main class="form-panel">

        <section class="auth-card">

            <div class="mobile-lockup">

                <div class="brand-mark"><i class="fa-solid fa-layer-group"></i></div>

                <div class="brand-name">Atten<span>Z</span></div>

            </div>

            <div class="secure-pill"><i class="fa-solid fa-lock"></i> SECURE WORKSPACE ACCESS</div>

            <h2 class="page-title">Welcome back</h2>

            <p class="page-subtitle">Sign in to your AttenZ account.</p>

            <div class="progress-steps" aria-label="Login steps">

                <div class="progress-step {{ $showLoginFields ? 'complete' : 'active' }}">

                    <span class="step-badge">{!! $showLoginFields ? '<i class="fa-solid fa-check"></i>' : '1' !!}</span>

                    <span>Organization</span>

                </div>

                <div class="progress-line"></div>

                <div class="progress-step {{ $showLoginFields ? 'active' : '' }}">

                    <span class="step-badge">2</span>

                    <span>Sign in</span>

                </div>

            </div>

            @if ($errors->has('client_code') || $errors->has('login'))

                <div class="top-error" role="alert">

                    <i class="fa-solid fa-circle-exclamation me-2"></i>

                    {{ $errors->first('client_code') ?: $errors->first('login') }}

                </div>

            @endif

            <div class="field-block">

                <label for="client_code" class="form-label">Client code</label>

                <div class="input-shell">

                    <i class="field-icon fa-regular fa-building"></i>

                    <input

                        type="text"

                        id="client_code"

                        class="form-control"

                        value="{{ old('client_code', $currentClientCode) }}"

                        placeholder="Enter your organization code"

                        autocomplete="organization"

                        autocapitalize="none"

                        spellcheck="false"

                        aria-describedby="clientCodeMessage"

                    >

                </div>

                <div class="helper-text">

                    <i class="fa-solid fa-circle-info"></i>

                    <span>Your client code connects you to the correct organization.</span>

                </div>

                <div id="clientCodeMessage" class="status-message" role="status" aria-live="polite"></div>

            </div>

            <form method="POST" id="loginForm" action="{{ route('login.authenticate', ['customer_code' => $currentClientCode]) }}" autocomplete="on">

                @csrf

                <div id="loginFields" class="login-fields" @if (!$showLoginFields) hidden @endif>

                    <div class="field-block">

                        <label for="email" class="form-label">Email Address</label>

                        <div class="input-shell">

                            <i class="field-icon fa-regular fa-envelope"></i>

                            <input type="email" id="email" name="email"

                                class="form-control @error('email') is-invalid @enderror"

                                value="{{ old('email') }}" placeholder="you@company.com"

                                autocomplete="username" {{ $showLoginFields ? '' : 'disabled' }} required>

                        </div>

                        @error('email')<div class="form-error">{{ $message }}</div>@enderror

                    </div>

                    <div class="field-block">

                        <label for="password" class="form-label">Password</label>

                        <div class="input-shell">

                            <i class="field-icon fa-solid fa-lock"></i>

                            <input type="password" id="password" name="password"

                                class="form-control password-control @error('password') is-invalid @enderror"

                                placeholder="Enter your password" autocomplete="current-password"

                                {{ $showLoginFields ? '' : 'disabled' }} required>

                            <button type="button" class="password-toggle" id="togglePassword" aria-label="Show password">

                                <i class="fa-regular fa-eye"></i>

                            </button>

                        </div>

                        @error('password')<div class="form-error">{{ $message }}</div>@enderror

                    </div>

                    <button type="submit" id="loginButton" class="primary-button" {{ $showLoginFields ? '' : 'disabled' }}>

                        <span>Sign in to AttenZ</span><i class="fa-solid fa-arrow-right-to-bracket"></i>

                    </button>

                </div>

            </form>

            <footer class="form-footer">

                <img src="{{ asset('assets/images/company-logo.png') }}" alt="UNIBS logo" onerror="this.style.display='none'">

                <div class="footer-security"><i class="fa-solid fa-shield-halved"></i> Your sign-in is protected.</div>

                <div class="mt-2">© {{ date('Y') }} AttenZ. All rights reserved.</div>

            </footer>

        </section>

    </main>

</div>

<script>

document.addEventListener('DOMContentLoaded', () => {

    const codeInput = document.getElementById('client_code');

    const message = document.getElementById('clientCodeMessage');

    const loginFields = document.getElementById('loginFields');

    const emailInput = document.getElementById('email');

    const passwordInput = document.getElementById('password');

    const loginButton = document.getElementById('loginButton');

    const loginForm = document.getElementById('loginForm');

    const togglePassword = document.getElementById('togglePassword');

    let verifiedCode = null;

    function setLoginEnabled(enabled) {

        loginFields.hidden = !enabled;

        emailInput.disabled = !enabled;

        passwordInput.disabled = !enabled;

        loginButton.disabled = !enabled;

    }

    function showMessage(text, success) {

        message.textContent = text;

        message.className = 'status-message ' + (success ? 'text-success' : 'text-danger');

    }

    // Keep credentials disabled until the server verifies the organization code.

    setLoginEnabled(false);

    async function verifyClientCode() {
        const code = codeInput.value.trim().toLowerCase();

        verifiedCode = null;
        setLoginEnabled(false);
        message.textContent = '';

        if (!code) {
            showMessage('Please enter your client code.', false);
            return;
        }

        showMessage('Verifying organization...', true);

        try {
            const response = await fetch(@json(route('client-code.verify')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ client_code: code })
            });

            const result = await response.json();

            if (!response.ok || !result.valid) {
                throw new Error(result.message || 'Invalid client code.');
            }

            // Do not enable fields if the code changed while the request was running.
            if (code !== codeInput.value.trim().toLowerCase()) return;

            verifiedCode = code;
            loginForm.action = @json(url('/login')) + '/' + encodeURIComponent(code) + '/form';
            setLoginEnabled(true);
            showMessage(result.message || 'Company code verified.', true);
            emailInput.focus();
        } catch (error) {
            verifiedCode = null;
            setLoginEnabled(false);
            showMessage(error.message || 'Verification failed. Please try again.', false);
        }
    }

    let verificationTimer = null;

    codeInput.addEventListener('input', () => {
        verifiedCode = null;
        setLoginEnabled(false);
        message.textContent = '';
        clearTimeout(verificationTimer);

        verificationTimer = setTimeout(() => {
            if (codeInput.value.trim()) {
                verifyClientCode();
            } else {
                showMessage('Please enter your client code.', false);
            }
        }, 400);
    });

    togglePassword.addEventListener('click', () => {

        const reveal = passwordInput.type === 'password';

        passwordInput.type = reveal ? 'text' : 'password';

        togglePassword.innerHTML = reveal

            ? '<i class="fa-regular fa-eye-slash"></i>'

            : '<i class="fa-regular fa-eye"></i>';

        togglePassword.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');

    });

    loginForm.addEventListener('submit', (event) => {

        // Only submit after the current code has been verified successfully.

        if (!verifiedCode || verifiedCode !== codeInput.value.trim().toLowerCase()) {

            event.preventDefault();

            setLoginEnabled(false);

            showMessage('Please wait for organization verification to complete.', false);

            return;

        }

        loginButton.disabled = true;

        loginButton.innerHTML = '<span>Signing in...</span><span class="spinner-border spinner-border-sm" aria-hidden="true"></span>';

    });

    // Automatically verify the code from the URL, e.g. /login/uni.

    const initialCode = codeInput.value.trim();

    if (initialCode) {

        verifyClientCode();

    }

});

</script>

</body>

</html>