@extends('layouts.frontend.app')

@section('title', 'Request a Demo | AttenZ')

@section('meta_description')
    Request an AttenZ demo and explore powerful attendance and workforce management solutions for your organization.
@endsection

@section('content')

    <style>
        /* Sab classes `dm-` prefix ke saath hain, layout ke global styles se takrayengi nahi.
           Styles yahin hain kyunki layout mein @stack('styles') nahi hai. */

        /* =========================================================
           HERO + FORM (split layout: text left, form card right)
        ========================================================= */
        .dm-hero {
            position: relative;
            overflow: hidden;
            padding: 115px 6% 70px;
            color: #fff;
            background:
                radial-gradient(circle at 12% 20%, rgba(56, 189, 248, .18), transparent 30%),
                radial-gradient(circle at 88% 25%, rgba(99, 102, 241, .24), transparent 32%),
                linear-gradient(135deg, #020617 0%, #0f172a 50%, #172554 100%);
        }

        .dm-hero::before {
            content: "";
            position: absolute;
            width: 460px;
            height: 460px;
            border-radius: 50%;
            background: rgba(56, 189, 248, .08);
            filter: blur(90px);
            bottom: -160px;
            left: -120px;
        }

        .dm-hero-grid {
            position: relative;
            z-index: 2;
            max-width: 1250px;
            margin: auto;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 560px);
            gap: 60px;
            align-items: stretch;
        }

        /* LEFT TEXT */
        .dm-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border: 1px solid rgba(56, 189, 248, .3);
            border-radius: 50px;
            background: rgba(56, 189, 248, .08);
            color: #7dd3fc;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        /* Left text form ki height ke barabar failta hai:
           upar badge/heading form ke top se shuru, neeche chips form ke bottom tak */
        .dm-hero-text {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .dm-hero-text .dm-badge {
            align-self: flex-start;
        }

        .dm-hero-text .dm-chips {
            margin-top: auto;
            padding-top: 10px;
        }

        .dm-hero-text h1 {
            font-size: clamp(32px, 4.2vw, 54px);
            font-weight: 800;
            letter-spacing: -1.5px;
            line-height: 1.1;
            margin-bottom: 18px;
        }

        .dm-hero-text h1 span {
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .dm-hero-sub {
            font-size: 22px;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 26px;
            line-height: 1.35;
        }

        .dm-points {
            list-style: none;
            margin: 0 0 30px;
            padding: 0;
        }

        .dm-points li {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 14px;
            color: #cbd5e1;
            font-size: 17px;
            line-height: 1.5;
        }

        .dm-points li i {
            flex-shrink: 0;
            margin-top: 4px;
            font-size: 20px;
            color: #38bdf8;
        }

        .dm-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .dm-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 50px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .14);
            color: #e2e8f0;
            font-size: 13.5px;
            font-weight: 600;
        }

        .dm-chip i {
            color: #38bdf8;
            font-size: 13px;
        }

        /* =========================================================
           FORM CARD
        ========================================================= */
        .dm-form-card {
            position: relative;
            padding: 30px 34px 26px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            box-shadow: 0 30px 70px rgba(2, 6, 23, .45);
            overflow: hidden;
            scroll-margin-top: 90px;
            color: #0f172a;
        }

        .dm-form-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #38bdf8, #6366f1);
        }

        .dm-form-head {
            text-align: center;
            margin-bottom: 20px;
        }

        .dm-form-head h2 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.8px;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .dm-form-head p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
            margin: 0;
        }

        .dm-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 16px;
        }

        .dm-field {
            margin-bottom: 14px;
            min-width: 0;
        }

        .dm-field>label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-size: 13.5px;
            font-weight: 600;
        }

        .dm-field .required {
            color: #dc2626;
        }

        .dm-field input[type="text"],
        .dm-field input[type="email"],
        .dm-field input[type="date"],
        .dm-field select,
        .dm-field textarea {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            font-family: inherit;
            font-size: 14px;
            color: #0f172a;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            outline: none;
            transition: .2s;
        }

        .dm-field input::placeholder,
        .dm-field textarea::placeholder {
            color: #94a3b8;
        }

        .dm-field input:focus,
        .dm-field select:focus,
        .dm-field textarea:focus {
            background: #fff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, .12);
        }

        .dm-field textarea {
            height: 54px;
            min-height: 54px;
            max-height: 54px;
            padding: 8px 14px;
            line-height: 18px;
            resize: none;
            overflow: hidden;
            box-sizing: border-box;
            white-space: pre-wrap;
        }

        /* Validation messages */
        .dm-field .text-danger {
            display: block;
            margin-top: 5px;
            color: #dc2626;
            font-size: 12.5px;
            line-height: 1.4;
        }

        /* PRIMARY REQUIREMENT */
        .dm-requirement-field {
            grid-column: 1 / -1;
            min-width: 0;
        }

        .dm-requirement-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 8px;
        }

        .dm-requirement-option {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            margin: 0;
            padding: 11px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
            color: #475569;
            font-size: 13.5px;
            font-weight: 500;
            line-height: 1.4;
            cursor: pointer;
            transition: border-color .2s ease, background-color .2s ease;
        }

        .dm-requirement-option:hover {
            border-color: #818cf8;
            background: #f5f7ff;
        }

        .dm-requirement-option:has(input:checked) {
            border-color: #6366f1;
            background: #eef2ff;
            color: #0f172a;
            font-weight: 600;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
        }

        .dm-requirement-option input[type="radio"] {
            flex: 0 0 auto;
            width: 17px;
            height: 17px;
            margin: 0;
            accent-color: #6366f1;
            cursor: pointer;
        }

        .dm-requirement-option span {
            overflow-wrap: anywhere;
        }

        .dm-requirement-empty {
            grid-column: 1 / -1;
            margin: 0;
            color: #64748b;
        }

        /* SUBMIT */
        .dm-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            margin-top: 6px;
            padding: 15px 20px;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            box-shadow: 0 12px 30px rgba(56, 189, 248, .25);
            transition: .25s;
        }

        .dm-submit i {
            font-size: 13px;
            transition: transform .25s;
        }

        .dm-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 36px rgba(99, 102, 241, .35);
        }

        .dm-submit:hover i {
            transform: translateX(4px);
        }

        .dm-note {
            margin-top: 12px;
            text-align: center;
            color: #94a3b8;
            font-size: 12.5px;
        }

        .dm-note i {
            color: #22c55e;
            margin-right: 4px;
        }

        /* =========================================================
           WHY ATTENZ (niche, 4 cards)
        ========================================================= */
        .dm-why {
            background: #f8fafc;
            padding: 80px 6% 90px;
        }

        .dm-why-inner {
            max-width: 1250px;
            margin: auto;
        }

        .dm-why-head {
            max-width: 720px;
            margin: 0 auto 46px;
            text-align: center;
        }

        .dm-label {
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .dm-why-head h2 {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1.2px;
            line-height: 1.2;
            color: #0f172a;
            margin-bottom: 14px;
        }

        .dm-why-head p {
            color: #64748b;
            font-size: 16px;
            line-height: 1.7;
            margin: 0;
        }

        .dm-why-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .dm-benefit {
            padding: 26px 22px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            transition: .3s;
        }

        .dm-benefit:hover {
            transform: translateY(-6px);
            border-color: #bfdbfe;
            box-shadow: 0 18px 40px rgba(15, 23, 42, .09);
        }

        .dm-benefit-icon {
            width: 52px;
            height: 52px;
            margin-bottom: 18px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            box-shadow: 0 8px 20px rgba(56, 189, 248, .25);
        }

        .dm-benefit h3 {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .dm-benefit p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.65;
            margin: 0;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */
        @media (max-width: 1100px) {
            .dm-hero-grid {
                grid-template-columns: minmax(0, 1fr) minmax(0, 500px);
                gap: 40px;
            }

            .dm-why-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .dm-hero {
                padding: 100px 5% 55px;
            }

            .dm-hero-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .dm-hero-text {
                display: block;
                text-align: center;
            }

            .dm-hero-text h1 {
                font-size: clamp(28px, 7vw, 40px);
                margin-bottom: 12px;
            }

            .dm-hero-sub {
                font-size: 17px;
                margin-bottom: 0;
            }

            /* Mobile par form turant dikhe: lamba content chhupa do */
            .dm-points,
            .dm-chips {
                display: none;
            }

            .dm-form-card {
                max-width: 620px;
                margin: 0 auto;
                width: 100%;
            }
        }

        @media (max-width: 640px) {
            .dm-form-card {
                padding: 26px 18px 22px;
            }

            .dm-form-grid {
                grid-template-columns: 1fr;
            }

            .dm-requirement-options {
                grid-template-columns: 1fr;
            }

            .dm-why {
                padding: 55px 5% 65px;
            }

            .dm-why-head h2 {
                font-size: 28px;
            }

            .dm-why-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- HERO + FORM --}}
    <section class="dm-hero">
        <div class="dm-hero-grid">

            {{-- LEFT TEXT --}}
            <div class="dm-hero-text">
                <div class="dm-badge">
                    <i class="fa-solid fa-calendar-check"></i> Free Personalised Demo
                </div>

                <h1>Tired of Manual <span>Attendance &amp; Leave Tracking?</span></h1>

                <div class="dm-hero-sub">Unify everything with AttenZ Workforce Management!</div>

                <ul class="dm-points">
                    <li><i class="fa-solid fa-circle-check"></i> Accurate attendance records, every single day.</li>
                    <li><i class="fa-solid fa-circle-check"></i> Simple leave requests and quick approvals.</li>
                    <li><i class="fa-solid fa-circle-check"></i> Clear workforce insights in one place.</li>
                </ul>

                <div class="dm-chips">
                    <span class="dm-chip"><i class="fa-solid fa-gift"></i> Free Demo</span>
                    <span class="dm-chip"><i class="fa-solid fa-user-check"></i> Personalised Walkthrough</span>
                    <span class="dm-chip"><i class="fa-solid fa-lock"></i> No Spam</span>
                </div>
            </div>


            {{-- FORM CARD --}}
            <div class="dm-form-card" id="request-demo-form">

                <div class="dm-form-head">
                    <h2>Get Your Free Demo!</h2>
                    <p>Fill in the details below and our team will contact you shortly.</p>
                </div>

                {{-- REQUEST DEMO FORM --}}
                <form action="{{ route('landing.request-demo.submit') }}" method="POST" id="requestDemoForm">
                    @csrf

                    <div class="dm-form-grid">
                        
                        

                        {{-- CONTACT NAME --}}
                        <div class="dm-field">
                            <label for="name">Contact Name</label>

                            <input type="text" name="name" id="name" placeholder="Enter contact name"
                                value="{{ old('name') }}" maxlength="255">

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- COMPANY NAME --}}
                        <div class="dm-field">
                            <label for="company">Company Name</label>

                            <input type="text" name="company" id="company" placeholder="Enter company name"
                                value="{{ old('company') }}" maxlength="255">

                            @error('company')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- BUSINESS EMAIL --}}
                        <div class="dm-field">
                            <label for="email">Business Email</label>

                            <input type="email" name="email" id="email" placeholder="Enter business email"
                                value="{{ old('email') }}" maxlength="255">

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- MOBILE NUMBER --}}
                        <!--<div class="dm-field">-->
                        <!--    <label for="mobile">-->
                        <!--        Mobile Number <span class="required">*</span>-->
                        <!--    </label>-->

                        <!--    <input type="number" name="mobile" id="mobile" placeholder="Enter mobile number"-->
                        <!--        value="{{ old('mobile') }}" maxlength="20" required>-->

                        <!--    @error('mobile')-->
                        <!--        <small class="text-danger">{{ $message }}</small>-->
                        <!--    @enderror-->
                        <!--</div>-->
                        <style>
                            .dm-field input[type="number"] {
    display: block;
    width: 100%;
    height: 40px;
    padding: 0 12px;
    box-sizing: border-box;

    font-family: inherit;
    font-size: 14px;
    font-weight: 400;
    color: #334155;

    background-color: #f1f5f9;
    border: 1px solid #dbe5f1;
    border-radius: 9px;
    outline: none;
    box-shadow: none;
    appearance: textfield;
    -moz-appearance: textfield;
}

.dm-field input[type="number"]::-webkit-inner-spin-button,
.dm-field input[type="number"]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.dm-field input[type="number"]:focus {
    border-color: #6366ff;
    box-shadow: 0 0 0 3px rgba(99, 102, 255, 0.12);
}
                        </style>
                        <div class="dm-field">
                            <label for="mobile">
                                Mobile Number <span class="required">*</span>
                            </label>
                        
                          
<input type="number"
       name="mobile"
       id="mobile"
       placeholder="Enter mobile number"
       value="{{ old('mobile') }}"
       required
       aria-describedby="mobile-error">

<span id="mobile-error" class="text-danger" role="alert" style="display: none;">
    Please fill in your mobile number.
</span>

                        
                            @error('mobile')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- NUMBER OF EMPLOYEES --}}
                        <div class="dm-field">
                            <label for="employees">Number of Employees</label>

                            <select name="employees" id="employees" required>

                                @foreach (['1-25', '26-50', '51-100', '101-250', '251-500', '501-1000', '1000+'] as $employeeRange)
                                    <option value="{{ $employeeRange }}"
                                        {{ old('employees') === $employeeRange ? 'selected' : '' }}>
                                        {{ $employeeRange }}
                                    </option>
                                @endforeach
                            </select>

                            @error('employees')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- CURRENT HRMS / PRODUCT --}}
                        <div class="dm-field">
                            <label for="current_product">Current HRMS / Product</label>

                            <input type="text" name="current_product" id="current_product"
                                placeholder="Enter current HRMS or product" value="{{ old('current_product') }}"
                                maxlength="255">

                            @error('current_product')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- PRIMARY REQUIREMENT --}}
                        <div class="dm-field dm-requirement-field">
                            <label>
                                Primary Requirement <span class="required">*</span>
                            </label>

                            <div class="dm-requirement-options">
                                @forelse ($requirements as $index => $requirement)
                                    <label class="dm-requirement-option" for="requirement_{{ $requirement['id'] }}">
                                        <input type="radio" name="primary_requirement"
                                            id="requirement_{{ $requirement['id'] }}"
                                            value="{{ $requirement['requirement_name'] }}"
                                            {{ old('primary_requirement', $index === 0 ? $requirement['requirement_name'] : '') === $requirement['requirement_name'] ? 'checked' : '' }}
                                            required>

                                        <span>{{ $requirement['requirement_name'] }}</span>
                                    </label>
                                @empty
                                    <p class="dm-requirement-empty">
                                        No requirements available. Please try again later.
                                    </p>
                                @endforelse
                            </div>

                            @error('primary_requirement')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- PREFERRED DEMO DATE --}}
                        <div class="dm-field">
                            <label for="demo_date">Preferred Demo Date</label>

                            <input type="date" name="demo_date" id="demo_date" value="{{ old('demo_date') }}"
                                min="{{ date('Y-m-d') }}">

                            @error('demo_date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- COMMENTS --}}
                        <div class="dm-field">
                            <label for="message">Comments</label>

                            <textarea name="message" id="message" rows="1" placeholder="Tell us about your requirements...">{{ old('message') }}</textarea>

                            @error('message')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    {{-- SUBMIT BUTTON --}}
                    <button type="submit" class="dm-submit">
                        <span>Schedule Free Demo</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    {{-- PRIVACY NOTE --}}
                    <div class="dm-note">
                        <i class="fa-solid fa-lock"></i>
                        Your details are safe with us. No spam, ever.
                    </div>

                </form>

            </div>

        </div>
    </section>


    {{-- WHY ATTENZ (niche) --}}
    <section class="dm-why">
        <div class="dm-why-inner">

            <div class="dm-why-head">
                <div class="dm-label">Why AttenZ</div>

                <h2>A Smarter Way to Manage Your Workforce</h2>

                <p>
                    AttenZ helps organizations manage attendance, leave, employee tracking, shifts and workforce
                    activities through one centralized platform.
                </p>
            </div>

            <div class="dm-why-grid">

                <div class="dm-benefit">
                    <div class="dm-benefit-icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <h3>Attendance Management</h3>
                    <p>
                        Manage employee attendance, punch in/out, working hours and attendance records from one
                        centralized platform.
                    </p>
                </div>

                <div class="dm-benefit">
                    <div class="dm-benefit-icon"><i class="fa-solid fa-users"></i></div>
                    <h3>Employee Management</h3>
                    <p>
                        Manage employee information, departments, managers, designations and workforce details
                        efficiently.
                    </p>
                </div>

                <div class="dm-benefit">
                    <div class="dm-benefit-icon"><i class="fa-solid fa-calendar-days"></i></div>
                    <h3>Leave Management</h3>
                    <p>
                        Simplify leave requests, approvals, leave balances and employee leave tracking with an
                        organized workflow.
                    </p>
                </div>

                <div class="dm-benefit">
                    <div class="dm-benefit-icon"><i class="fa-solid fa-chart-line"></i></div>
                    <h3>Workforce Insights</h3>
                    <p>
                        Get meaningful insights into attendance, working hours, leave patterns and overall
                        workforce activities.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Submit ke baad (error ya success) page form par hi khule --}}
    @if ($errors->any() || session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var form = document.getElementById('request-demo-form');

                if (form) {
                    form.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        </script>
    @endif


    {{-- Request Demo success/error popup --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Request sent successfully',
                    text: 'Thank you for your request. Our team will contact you shortly.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#159b91',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    customClass: {
                        popup: 'demo-success-popup',
                        confirmButton: 'demo-success-button'
                    }
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Request Failed',
                    text: @json(session('error')),
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#159b91'
                });
            });
        </script>
    @endif

    <style>
        .demo-success-popup {
            border-radius: 16px !important;
            padding: 25px !important;
        }

        .demo-success-button {
            min-width: 48px !important;
            border-radius: 8px !important;
            padding: 10px 22px !important;
            font-weight: 600 !important;
        }

        .swal2-title {
            font-size: 20px !important;
            color: #24364b !important;
        }

        .swal2-html-container {
            font-size: 13px !important;
            color: #8290a3 !important;
        }

        #mobile-error {
            display: block;
            margin-top: 5px;
            color: #dc2626;
            font-size: 12.5px;
            line-height: 1.4;
        }
    </style>


    {{-- Mobile required-field validation --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('requestDemoForm');
            const mobile = document.getElementById('mobile');
            const mobileError = document.getElementById('mobile-error');

            if (!form || !mobile || !mobileError) {
                return;
            }

            function validateMobile() {
                if (mobile.value.trim() === '') {
                    mobileError.textContent = 'Please fill in your mobile number.';
                    mobileError.style.display = 'block';
                    mobile.setAttribute('aria-invalid', 'true');
                    return false;
                }

                mobileError.style.display = 'none';
                mobile.setAttribute('aria-invalid', 'false');
                return true;
            }

            form.addEventListener('submit', function (event) {
                if (!validateMobile()) {
                    event.preventDefault();
                    mobile.focus();
                    mobile.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            });

            mobile.addEventListener('input', function () {
                if (mobile.value.trim() !== '') {
                    mobileError.style.display = 'none';
                    mobile.setAttribute('aria-invalid', 'false');
                }
            });

            mobile.addEventListener('blur', function () {
                if (mobile.value.trim() === '') {
                    mobileError.style.display = 'block';
                }
            });
        });
    </script>

@endsection