 @extends('layouts.frontend.app')

@section('title', 'AttenZ - Features')

@section('content')

<style>
    /* All classes use ft- prefix */

    /* HERO */
    .ft-hero {
        position: relative;
        overflow: hidden;
        padding: 100px 6% 130px;
        text-align: center;
        color: #fff;
        background:
            radial-gradient(circle at 15% 20%, rgba(56, 189, 248, .18), transparent 28%),
            radial-gradient(circle at 85% 30%, rgba(99, 102, 241, .22), transparent 30%),
            linear-gradient(135deg, #020617 0%, #0f172a 50%, #172554 100%);
    }

    .ft-hero::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: rgba(56, 189, 248, .08);
        filter: blur(80px);
        top: 0;
        right: -120px;
        pointer-events: none;
    }

    .ft-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 760px;
        margin: auto;
    }

    .ft-badge {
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

    .ft-hero h1 {
        font-size: clamp(36px, 5vw, 60px);
        font-weight: 800;
        letter-spacing: -2px;
        line-height: 1.1;
        margin-bottom: 18px;
    }

    .ft-hero h1 span {
        background: linear-gradient(90deg, #38bdf8, #818cf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .ft-hero p {
        color: #cbd5e1;
        font-size: 18px;
        line-height: 1.7;
        max-width: 580px;
        margin: auto;
    }

    /* FEATURES GRID */
    .ft-section {
        background: #f8fafc;
        padding: 0 6% 90px;
    }

    .ft-grid {
        max-width: 1200px;
        margin: -60px auto 0;
        position: relative;
        z-index: 3;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    /* CLICKABLE CARD */
    .ft-card {
        display: block;
        position: relative;
        overflow: hidden;
        padding: 34px 30px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
        transition: transform .3s, border-color .3s, box-shadow .3s;

        /* Remove default anchor styling */
        text-decoration: none !important;
        color: inherit !important;
        cursor: pointer;
    }

    .ft-card:link,
    .ft-card:visited,
    .ft-card:hover,
    .ft-card:focus,
    .ft-card:active {
        text-decoration: none !important;
        color: inherit !important;
    }

    .ft-card::after {
        content: "";
        position: absolute;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: #eff6ff;
        top: -38px;
        right: -38px;
        transition: transform .3s;
        pointer-events: none;
    }

    .ft-card:hover {
        transform: translateY(-8px);
        border-color: #bfdbfe;
        box-shadow: 0 22px 45px rgba(15, 23, 42, .12);
    }

    .ft-card:hover::after {
        transform: scale(1.5);
    }

    .ft-card:focus-visible {
        outline: 3px solid #38bdf8;
        outline-offset: 4px;
    }

    .ft-icon {
        position: relative;
        z-index: 2;
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #fff;
        margin-bottom: 22px;
        background: linear-gradient(135deg, #38bdf8, #6366f1);
        box-shadow: 0 10px 24px rgba(56, 189, 248, .28);
    }

    .ft-card h3 {
        position: relative;
        z-index: 2;
        font-size: 19px;
        font-weight: 700;
        color: #0f172a !important;
        margin-bottom: 10px;
        text-decoration: none !important;
    }

    .ft-card p {
        position: relative;
        z-index: 2;
        color: #64748b !important;
        font-size: 14.5px;
        line-height: 1.7;
        margin-bottom: 0;
        text-decoration: none !important;
    }

    /* CTA */
    .ft-cta {
        max-width: 1200px;
        margin: 70px auto 0;
        padding: 55px 40px;
        text-align: center;
        border-radius: 24px;
        color: #fff;
        background:
            radial-gradient(circle at 80% 20%, rgba(99, 102, 241, .25), transparent 30%),
            linear-gradient(135deg, #0f172a, #1e3a8a);
    }

    .ft-cta h2 {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -1px;
        margin-bottom: 12px;
        color: #fff;
    }

    .ft-cta p {
        color: #cbd5e1;
        max-width: 560px;
        margin: 0 auto 26px;
        line-height: 1.7;
    }

    .ft-cta a {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none !important;
        color: #fff !important;
        font-weight: 700;
        padding: 14px 26px;
        border-radius: 50px;
        background: linear-gradient(135deg, #38bdf8, #6366f1);
        box-shadow: 0 12px 30px rgba(56, 189, 248, .25);
        transition: .25s;
    }

    .ft-cta a:hover {
        transform: translateY(-3px);
        color: #fff !important;
        text-decoration: none !important;
    }

    @media (max-width: 950px) {
        .ft-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 620px) {
        .ft-hero {
            padding: 125px 5% 105px;
        }

        .ft-hero p {
            font-size: 16px;
        }

        .ft-section {
            padding: 0 5% 70px;
        }

        .ft-grid {
            grid-template-columns: 1fr;
        }

        .ft-card {
            padding: 30px 25px;
        }

        .ft-cta {
            padding: 40px 22px;
        }

        .ft-cta h2 {
            font-size: 26px;
        }
    }
</style>

{{-- HERO --}}
<section class="ft-hero">
    <div class="ft-hero-inner">

        <div class="ft-badge">
            <i class="fa-solid fa-layer-group"></i>
            Everything in one platform
        </div>

        <h1>
            AttenZ <span>Features</span>
        </h1>

        <p>
            Everything you need to manage your workforce efficiently.
        </p>

    </div>
</section>

{{-- FEATURES --}}
<section class="ft-section">

    <div class="ft-grid">

        {{-- Employee Management --}}
        <a class="ft-card" href="{{route('landing.attendance-management')}}">
            <div class="ft-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <h3>Employee Management</h3>

            <p>
                Manage employee information, profiles, designations
                and organizational details.
            </p>
        </a>
        {{-- geo-fencing --}}
        <a class="ft-card" href="{{route('landing.geo-fencing')}}">
            <div class="ft-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <h3>Geo Fencing</h3>

            <p>
                Manage employee information, profiles, designations
                and organizational details.
            </p>
        </a>
        {{-- geo-fencing --}}
        <a class="ft-card" href="{{route('landing.face-recognition')}}">
            <div class="ft-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <h3>Face Recognition</h3>

            <p>
                Manage employee information, profiles, designations
                and organizational details.
            </p>
        </a>

        {{-- Attendance --}}
        <a class="ft-card" href="{{route('landing.attendance-history-reports')}}">
            <div class="ft-icon">
                <i class="fa-solid fa-calendar-check"></i>
            </div>

            <h3>Employee Attendance History </h3>

            <p>
                Manage employee attendance and workforce activity
                efficiently.
            </p>
        </a>

        {{-- Performance --}}
        <a class="ft-card" href="{{route('landing.employee-leave-management')}}">
            <div class="ft-icon">
                <i class="fa-solid fa-chart-line"></i>
            </div>

            <h3> Leave Management </h3>

            <p>
                Track KPIs, appraisals, ratings and employee performance.
            </p>
        </a>

        {{-- HR Management --}}
        <a class="ft-card" href="{{route('landing.employee-working-hours')}}">
            <div class="ft-icon">
                <i class="fa-solid fa-user-tie"></i>
            </div>

            <h3>Working-Hours Management</h3>

            <p>
                Simplify HR processes and employee lifecycle management.
            </p>
        </a>
        <a class="ft-card" href="{{route('landing.employee-payroll-management')}}">
            <div class="ft-icon">
                <i class="fa-solid fa-user-tie"></i>
            </div>

            <h3>Employee Payroll Management</h3>

            <p>
                Simplify HR processes and employee lifecycle management.
            </p>
        </a>
        <a class="ft-card" href="{{route('landing.employee-attendance-email-notifications')}}">
            <div class="ft-icon">
                <i class="fa-solid fa-user-tie"></i>
            </div>

            <h3>Employee Attendance Email Notifications</h3>

            <p>
                Simplify HR processes and employee lifecycle management.
            </p>
        </a>

      

    </div>

    {{-- CTA --}}
    <div class="ft-cta">

        <h2>See AttenZ in Action</h2>

        <p>
            Book a free demo and discover how AttenZ can simplify
            attendance and HR for your team.
        </p>

        <a href="{{ route('landing.request-demo') }}">
            Request a Demo
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>

</section>

@endsection