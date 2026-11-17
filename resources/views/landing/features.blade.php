
@extends('layouts.frontend.app')

@section('title', 'AttenZ - Features')

@section('content')

<style>
    /* HERO */
    .ft-hero {
        position: relative;
        overflow: hidden;
        padding: 75px 6% 110px;
        text-align: center;
        color: #fff;
        background:
            radial-gradient(circle at 15% 20%, rgba(56,189,248,.18), transparent 28%),
            radial-gradient(circle at 85% 30%, rgba(99,102,241,.22), transparent 30%),
            linear-gradient(135deg, #020617, #0f172a 50%, #172554);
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
        padding: 7px 13px;
        border: 1px solid rgba(56,189,248,.3);
        border-radius: 50px;
        background: rgba(56,189,248,.08);
        color: #7dd3fc;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .ft-hero h1 {
        font-size: clamp(32px, 5vw, 52px);
        font-weight: 800;
        letter-spacing: -1.5px;
        line-height: 1.1;
        margin-bottom: 14px;
        color: #fff;
    }

    .ft-hero h1 span {
        background: linear-gradient(90deg, #38bdf8, #818cf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .ft-hero p {
        color: #cbd5e1;
        font-size: 16px;
        line-height: 1.6;
        max-width: 580px;
        margin: auto;
    }

    /* FEATURES SECTION */
    .ft-section {
        background: #f8fafc;
        padding: 0 6% 60px;
    }

    /* SLIDER */
    .ft-slider {
        position: relative;
        max-width: 1200px;
        margin: -58px auto 0;
        z-index: 3;
    }

    .ft-slider-wrapper {
        position: relative;
        width: 100%;
        overflow: visible;
    }

    .ft-slider-viewport {
        width: 100%;
        overflow: hidden;
        padding: 7px 0 14px;
    }

    .ft-grid {
        display: flex;
        gap: 20px;
        width: 100%;
        transition: transform 800ms cubic-bezier(.22,.61,.36,1);
        will-change: transform;
    }

    /* CARDS */
    .ft-card {
        display: block;
        position: relative;
        overflow: hidden;
        flex: 0 0 calc((100% - 60px) / 4);
        min-width: 0;
        padding: 27px 23px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 7px 22px rgba(15,23,42,.06);
        transition: transform .3s, border-color .3s, box-shadow .3s;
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
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background: #eff6ff;
        top: -38px;
        right: -38px;
        transition: transform .3s;
        pointer-events: none;
    }

    .ft-card:hover {
        transform: translateY(-5px);
        border-color: #bfdbfe;
        box-shadow: 0 14px 30px rgba(15,23,42,.11);
    }

    .ft-card:hover::after {
        transform: scale(1.4);
    }

    .ft-card:focus-visible {
        outline: 3px solid #38bdf8;
        outline-offset: 3px;
    }

    .ft-icon {
        position: relative;
        z-index: 2;
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        color: #fff;
        margin-bottom: 17px;
        background: linear-gradient(135deg, #38bdf8, #6366f1);
        box-shadow: 0 8px 18px rgba(56,189,248,.24);
    }

    .ft-card h3 {
        position: relative;
        z-index: 2;
        font-size: 17px;
        font-weight: 700;
        color: #0f172a !important;
        margin-bottom: 9px;
        line-height: 1.4;
        text-decoration: none !important;
    }

    .ft-card p {
        position: relative;
        z-index: 2;
        color: #64748b !important;
        font-size: 13.5px;
        line-height: 1.6;
        margin-bottom: 0;
        text-decoration: none !important;
    }

    /* SLIDER ARROWS */
    .ft-slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border: 0;
        border-radius: 50%;
        background: linear-gradient(135deg, #38bdf8, #6366f1);
        color: #fff;
        font-size: 15px;
        cursor: pointer;
        z-index: 20;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 18px rgba(15,23,42,.25);
        transition: background .25s, transform .25s, opacity .25s;
    }

    .ft-slider-btn:hover:not(:disabled) {
        background: linear-gradient(135deg, #0284c7, #4f46e5);
        transform: translateY(-50%) scale(1.08);
    }

    .ft-slider-prev {
        left: -21px;
    }

    .ft-slider-next {
        right: -21px;
    }

    .ft-slider-btn:disabled {
        opacity: .35;
        cursor: not-allowed;
    }

    /* DOTS */
    .ft-dots {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
    }

    .ft-dot {
        width: 9px;
        height: 9px;
        padding: 0;
        border: none;
        border-radius: 50px;
        background: #cbd5e1;
        cursor: pointer;
        transition: width .3s, background .3s;
    }

    .ft-dot.active {
        width: 24px;
        background: #4f46e5;
    }

    /* CTA */
    .ft-cta {
        max-width: 1200px;
        margin: 42px auto 0;
        padding: 38px 25px;
        text-align: center;
        border-radius: 18px;
        color: #fff;
        background:
            radial-gradient(circle at 80% 20%, rgba(99,102,241,.25), transparent 30%),
            linear-gradient(135deg, #0f172a, #1e3a8a);
    }

    .ft-cta h2 {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 10px;
        color: #fff;
    }

    .ft-cta p {
        color: #cbd5e1;
        max-width: 560px;
        margin: 0 auto 20px;
        font-size: 14px;
        line-height: 1.6;
    }

    .ft-cta a {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        text-decoration: none !important;
        color: #fff !important;
        font-weight: 700;
        font-size: 14px;
        padding: 11px 22px;
        border-radius: 50px;
        background: linear-gradient(135deg, #38bdf8, #6366f1);
        box-shadow: 0 8px 20px rgba(56,189,248,.25);
        transition: .25s;
    }

    .ft-cta a:hover {
        transform: translateY(-3px);
        color: #fff !important;
    }

    /* TABLET */
    @media (max-width: 950px) {
        .ft-card {
            flex: 0 0 calc((100% - 20px) / 2);
        }

        .ft-slider-prev {
            left: -16px;
        }

        .ft-slider-next {
            right: -16px;
        }
    }

    /* MOBILE */
    @media (max-width: 620px) {
        .ft-hero {
            padding: 85px 5% 85px;
        }

        .ft-hero p {
            font-size: 14px;
        }

        .ft-section {
            padding: 0 5% 45px;
        }

        .ft-card {
            flex: 0 0 100%;
            padding: 24px 22px;
        }

        .ft-slider-btn {
            width: 36px;
            height: 36px;
            font-size: 13px;
        }

        .ft-slider-prev {
            left: -11px;
        }

        .ft-slider-next {
            right: -11px;
        }

        .ft-cta {
            padding: 30px 18px;
            margin-top: 30px;
        }

        .ft-cta h2 {
            font-size: 23px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ft-grid {
            transition: none;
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

    <div class="ft-slider">

        <div class="ft-slider-wrapper">

            <div class="ft-slider-viewport" id="ftViewport">

                <div class="ft-grid" id="ftGrid">

                    {{-- Employee Management --}}
                    <a class="ft-card" href="{{ route('landing.attendance-management') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h3>Employee Management</h3>
                        <p>
                            Manage employee profiles, personal details, contact information, employee IDs, departments, designations, and reporting managers.
                        </p>
                    </a>

                    {{-- Geo Fencing --}}
                    <a class="ft-card" href="{{ route('landing.geo-fencing') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <h3>Geo Fencing</h3>
                        <p>
                            Ensures secure and accurate attendance management through GPS-based location verification, restricting employee check-ins and check-outs to authorized geographical boundaries.
                        </p>
                    </a>

                    {{-- Face Recognition --}}
                    <a class="ft-card" href="{{ route('landing.face-recognition') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-face-smile"></i>
                        </div>
                        <h3>Face Recognition</h3>
                        <p>
                            Enables secure and reliable employee attendance through facial verification, ensuring accurate identification and preventing proxy attendance during check-in and check-out.
                        </p>
                    </a>

                    {{-- Attendance History --}}
                    <a class="ft-card" href="{{ route('landing.attendance-history-reports') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h3>Attendance History</h3>
                        <p>
                            Maintains a centralized record of employee attendance, including present, absent, leave, WFH, Comp-Off, and on-duty records, with detailed check-in/check-out times and working hours.
                        </p>
                    </a>

                    {{-- HR Corner --}}
                    <a class="ft-card" href="{{ route('landing.employee-working-hours') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <h3>HR Corner</h3>
                        <p>
                            HR Corner provides a centralized platform to manage the complete employee lifecycle, from recruitment and onboarding to employee exit and offboarding.
                        </p>
                    </a>

                    {{-- Uniview --}}
                    <a class="ft-card" href="{{ route('landing.employee-working-hours') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <h3>Uniview</h3>
                        <p>
                            Enables real-time monitoring of employee activities, attendance, check-in/check-out status, working hours, and workforce availability through a centralized monitoring dashboard.
                        </p>
                    </a>

                    {{-- Service Desk --}}
                    <a class="ft-card" href="{{ route('landing.employee-working-hours') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h3>Service Desk</h3>
                        <p>
                            Streamlines support operations through email-based ticket creation, automatic ticket generation, SLA management, ticket assignment, priority-based tracking, escalation management, and resolution tracking.
                        </p>
                    </a>

                    {{-- Timesheet --}}
                    <a class="ft-card" href="{{ route('landing.employee-working-hours') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <h3>Timesheet</h3>
                        <p>
                            Enables employees to record daily working hours, task-wise time entries, and project activities, with manager approvals, timesheet tracking, submission reminders, and detailed reports.
                        </p>
                    </a>

                    {{-- Payroll --}}
                    <a class="ft-card" href="{{ route('landing.employee-payroll-management') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-money-check-dollar"></i>
                        </div>
                        <h3>Payroll Management</h3>
                        <p>
                            Simplifies salary administration by managing employee compensation, attendance-based calculations, allowances, deductions, and monthly payroll records to ensure accurate and timely salary processing.
                        </p>
                    </a>

                    {{-- Email Notifications --}}
                    <a class="ft-card" href="{{ route('landing.employee-attendance-email-notifications') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                          <h3>Performance Management</h3>
                        <p>
                            Streamlines employee performance tracking through KPI management, 
                            goal setting, periodic appraisals, performance reviews,
                            manager feedback, employee ratings, and improvement plans to evaluate productivity, 
                            track achievements, and support employee growth.
                        </p>
                    </a>
                     <a class="ft-card" href="{{ route('landing.attendance-management') }}">
                        <div class="ft-icon">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                    
                        <h3>Asset Management</h3>
                    
                        <p>
                            Manage company assets, track equipment allocation,
                            monitor availability, maintain asset records, and
                            improve resource utilization with an organized
                            asset management system.
                        </p>
                    </a>

                </div>
            </div>

            {{-- ARROWS: viewport ke bahar, isliye hide nahi honge --}}
            <button type="button"
                class="ft-slider-btn ft-slider-prev"
                id="ftPrev"
                aria-label="Previous features">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <button type="button"
                class="ft-slider-btn ft-slider-next"
                id="ftNext"
                aria-label="Next features">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

        </div>

        {{-- DOTS --}}
        <div class="ft-dots" id="ftDots"></div>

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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const grid = document.getElementById('ftGrid');
    const viewport = document.getElementById('ftViewport');
    const prevBtn = document.getElementById('ftPrev');
    const nextBtn = document.getElementById('ftNext');
    const dotsContainer = document.getElementById('ftDots');

    if (!grid || !viewport || !prevBtn || !nextBtn || !dotsContainer) {
        return;
    }

    const cards = Array.from(grid.querySelectorAll('.ft-card'));

    let currentPage = 0;
    let totalPages = 1;
    let resizeTimer;

    function getCardsPerPage() {
        if (window.innerWidth <= 620) return 1;
        if (window.innerWidth <= 950) return 2;
        return 4;
    }

    function updateSlider() {

        const cardsPerPage = getCardsPerPage();

        totalPages = Math.max(1, Math.ceil(cards.length / cardsPerPage));

        currentPage = Math.max(0, Math.min(currentPage, totalPages - 1));

        const offset = currentPage * viewport.clientWidth;

        grid.style.transform = `translate3d(-${offset}px, 0, 0)`;

        prevBtn.disabled = currentPage === 0;
        nextBtn.disabled = currentPage === totalPages - 1;

        dotsContainer.innerHTML = '';

        for (let i = 0; i < totalPages; i++) {

            const dot = document.createElement('button');

            dot.type = 'button';
            dot.className = 'ft-dot' + (i === currentPage ? ' active' : '');
            dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));

            dot.addEventListener('click', function () {
                currentPage = i;
                updateSlider();
            });

            dotsContainer.appendChild(dot);
        }
    }

    nextBtn.addEventListener('click', function () {
        if (currentPage < totalPages - 1) {
            currentPage++;
            updateSlider();
        }
    });

    prevBtn.addEventListener('click', function () {
        if (currentPage > 0) {
            currentPage--;
            updateSlider();
        }
    });

    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(function () {
            currentPage = 0;
            updateSlider();
        }, 200);
    });

    updateSlider();

});
</script>

@endsection