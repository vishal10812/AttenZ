<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Client Verification - AttenZ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
        }

        .page-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* LEFT SIDE */

        .left-section {
            width: 52%;
            background: linear-gradient(135deg, #0d6efd 0%, #4f8dfd 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            color: white;
        }

        .left-section::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            top: -150px;
            left: -120px;
        }

        .left-section::after {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            bottom: -250px;
            right: -180px;
        }

        .left-content {
            max-width: 540px;
            position: relative;
            z-index: 2;
        }

        .brand {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 70px;
            letter-spacing: -1px;
        }

        .brand span {
            font-weight: 400;
        }

        .left-content h1 {
            font-size: 44px;
            line-height: 1.15;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .left-content p {
            font-size: 17px;
            line-height: 1.7;
            opacity: 0.9;
            max-width: 480px;
        }

        .feature-list {
            margin-top: 40px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 18px;
            font-size: 15px;
        }

        .feature-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        /* RIGHT SIDE */

        .right-section {
            width: 48%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #ffffff;
        }

        .login-box {
            width: 100%;
            max-width: 460px;
        }

        .mobile-brand {
            display: none;
        }

        .login-heading {
            margin-bottom: 8px;
            color: #172033;
            font-size: 30px;
            font-weight: 700;
        }

        .login-subheading {
            color: #7b8495;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .step-wrapper {
            display: flex;
            align-items: center;
            margin-bottom: 32px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            font-weight: 600;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9edf5;
            color: #8a93a3;
        }

        .step.active .step-number {
            background: #0d6efd;
            color: #fff;
        }

        .step.active {
            color: #0d6efd;
        }

        .step-line {
            height: 1px;
            background: #e4e8ef;
            flex: 1;
            margin: 0 12px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #30394a;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8a93a3;
            font-size: 16px;
        }

        .client-input {
            height: 54px;
            border: 1px solid #dfe4ec;
            border-radius: 10px;
            padding-left: 45px;
            padding-right: 15px;
            font-size: 15px;
            font-weight: 500;
            color: #202938;
            background: #fafbfc;
            transition: all 0.2s ease;
        }

        .client-input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.10);
            background: #fff;
        }

        .client-info {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            color: #7b8495;
            font-size: 12px;
        }

        .client-info svg {
            color: #0d6efd;
        }

        .continue-btn {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 10px;
            background: #0d6efd;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            margin-top: 28px;
            transition: all 0.2s ease;
        }

        .continue-btn:hover {
            background: #0b5ed7;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.20);
        }

        .back-login {
            text-align: center;
            margin-top: 22px;
        }

        .back-login a {
            color: #697386;
            text-decoration: none;
            font-size: 13px;
        }

        .back-login a:hover {
            color: #0d6efd;
        }

        .error-box {
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .footer-text {
            text-align: center;
            color: #a0a7b3;
            font-size: 11px;
            margin-top: 45px;
        }

        /* MOBILE */

        @media (max-width: 900px) {

            .page-wrapper {
                display: block;
            }

            .left-section {
                display: none;
            }

            .right-section {
                width: 100%;
                min-height: 100vh;
                padding: 30px 22px;
            }

            .mobile-brand {
                display: block;
                text-align: center;
                font-size: 28px;
                font-weight: 800;
                color: #0d6efd;
                margin-bottom: 45px;
            }

            .login-box {
                max-width: 500px;
            }
        }

        @media (max-width: 480px) {

            .right-section {
                padding: 25px 18px;
            }

            .login-heading {
                font-size: 26px;
            }

            .step-wrapper {
                margin-bottom: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="page-wrapper">

        <!-- LEFT SECTION -->

        <div class="left-section">

            <div class="left-content">

                <div class="brand">
                    Atten<span>Z</span>
                </div>

                <h1>
                    One more step to access your workspace.
                </h1>

                <p>
                    Select your organization using the Client Code to continue
                    securely to your AttenZ workspace.
                </p>

                <div class="feature-list">

                    <div class="feature-item">
                        <div class="feature-icon">✓</div>
                        <span>Secure organization access</span>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">✓</div>
                        <span>Centralized workforce management</span>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">✓</div>
                        <span>Attendance, Leave & HR management</span>
                    </div>

                </div>

            </div>

        </div>


        <!-- RIGHT SECTION -->

        <div class="right-section">

            <div class="login-box">

                <div class="mobile-brand">
                    AttenZ
                </div>

                <h2 class="login-heading">
                    Verify your organization
                </h2>

                <p class="login-subheading">
                    Enter your Client Code to continue to your workspace.
                </p>


                <!-- STEPS -->

                <div class="step-wrapper">

                    <div class="step">

                        <div class="step-number">
                            1
                        </div>

                        <span>Account</span>

                    </div>

                    <div class="step-line"></div>

                    <div class="step active">

                        <div class="step-number">
                            2
                        </div>

                        <span>Client Code</span>

                    </div>

                </div>


                <!-- ERRORS -->

                @if ($errors->any())
                    <div class="alert alert-danger error-box">

                        {{ $errors->first() }}

                    </div>
                @endif


                <!-- CLIENT CODE FORM -->

                <form method="POST" action="{{ route('login.client-code', ['customer_code' => $customerCode]) }}">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Client Code
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                #
                            </span>

                            {{-- <input type="text" name="client_code" class="form-control client-input"
                                value="{{ old('client_code', $customerCode) }}" placeholder="Enter Client Code"
                                autocomplete="off" required autofocus> --}}

                                <input type="text"
    name="client_code"
    class="form-control client-input"
    value="{{ $customerCode }}"
    readonly
    autocomplete="off"
    required>

                        </div>

                        <div class="client-info">

                            <span>
                                Your Client Code identifies your organization.
                            </span>

                        </div>

                    </div>


                    <button type="submit" class="continue-btn">
                        Continue
                    </button>

                </form>


                <div class="back-login">

                    <a href="{{ route('login', ['customer_code' => $customerCode]) }}">
                        ← Back to Login
                    </a>

                </div>


                <div class="footer-text">
                    © {{ date('Y') }} AttenZ. All rights reserved.
                </div>

            </div>

        </div>

    </div>

</body>

</html>