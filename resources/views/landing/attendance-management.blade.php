 @extends('layouts.frontend.app')

@section('title', 'Smart Employee Attendance Management Software - AttenZ')

@section('content')

<style>
    .att-wrap {
        max-width: 1200px;
        margin: auto;
    }

    .att-label {
        display: inline-block;
        color: #2563eb;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
    }

    /* HERO */
    .att-hero {
        position: relative;
        overflow: hidden;
        padding: 100px 6% 95px;
        text-align: center;
        color: #fff;
        background:
            radial-gradient(circle at 15% 20%, rgba(56,189,248,.18), transparent 28%),
            radial-gradient(circle at 85% 30%, rgba(99,102,241,.22), transparent 30%),
            linear-gradient(135deg, #020617 0%, #0f172a 50%, #172554 100%);
    }

    .att-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 920px;
        margin: auto;
    }

    .att-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border: 1px solid rgba(56,189,248,.3);
        border-radius: 50px;
        background: rgba(56,189,248,.08);
        color: #7dd3fc;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 24px;
    }

    .att-hero h1 {
        font-size: clamp(35px, 5vw, 62px);
        font-weight: 800;
        letter-spacing: -2px;
        line-height: 1.13;
        margin-bottom: 24px;
    }

    .att-hero h1 span {
        display: block;
        background: linear-gradient(90deg, #38bdf8, #818cf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .att-hero p {
        color: #cbd5e1;
        font-size: 17px;
        line-height: 1.85;
        max-width: 780px;
        margin: 0 auto 28px;
    }

    .att-hero-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 14px;
    }

    .att-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 25px;
        border-radius: 50px;
        text-decoration: none !important;
        font-size: 14px;
        font-weight: 700;
        transition: .25s;
    }

    .att-btn-primary {
        color: #fff !important;
        background: linear-gradient(135deg, #38bdf8, #6366f1);
        box-shadow: 0 12px 30px rgba(56,189,248,.22);
    }

    .att-btn-outline {
        color: #fff !important;
        border: 1px solid rgba(255,255,255,.3);
        background: rgba(255,255,255,.05);
    }

    .att-btn:hover {
        transform: translateY(-3px);
    }

    /* INTRO */
    .att-intro {
        padding: 85px 6%;
        background: #f8fafc;
    }

    .att-two {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 55px;
        align-items: center;
    }

    .att-intro h2,
    .att-section-title h2,
    .att-benefits h2 {
        font-size: clamp(29px, 4vw, 42px);
        font-weight: 800;
        letter-spacing: -1.2px;
        line-height: 1.2;
        color: #0f172a;
        margin-bottom: 20px;
    }

    .att-intro p,
    .att-section-title p,
    .att-benefits p {
        color: #64748b;
        font-size: 15px;
        line-height: 1.85;
        margin-bottom: 16px;
    }

    .att-intro-card {
        padding: 38px;
        border-radius: 22px;
        color: #fff;
        background:
            radial-gradient(circle at 85% 10%, rgba(99,102,241,.35), transparent 35%),
            linear-gradient(160deg, #0f172a, #1e3a8a);
        box-shadow: 0 25px 60px rgba(15,23,42,.17);
    }

    .att-icon {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 15px;
        color: #fff;
        font-size: 21px;
        background: linear-gradient(135deg, #38bdf8, #6366f1);
        margin-bottom: 20px;
    }

    .att-intro-card h3 {
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .att-intro-card p {
        color: #cbd5e1;
        line-height: 1.8;
    }

    .att-checks {
        display: flex;
        flex-direction: column;
        gap: 13px;
        margin-top: 20px;
    }

    .att-checks div {
        display: flex;
        gap: 11px;
        align-items: center;
        color: #e2e8f0;
        font-size: 14px;
    }

    .att-checks i {
        color: #38bdf8;
    }

    /* FEATURES */
    .att-features {
        padding: 90px 6%;
        background: #fff;
    }

    .att-section-title {
        max-width: 760px;
        text-align: center;
        margin: 0 auto 48px;
    }

    .att-feature-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }

    .att-feature {
        padding: 28px 24px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        transition: .3s;
    }

    .att-feature:hover {
        transform: translateY(-6px);
        background: #fff;
        border-color: #bfdbfe;
        box-shadow: 0 16px 36px rgba(15,23,42,.08);
    }

    .att-feature .att-icon {
        width: 50px;
        height: 50px;
        border-radius: 13px;
        font-size: 19px;
    }

    .att-feature h3 {
        font-size: 17px;
        font-weight: 750;
        line-height: 1.4;
        color: #0f172a;
        margin-bottom: 10px;
    }

    .att-feature p {
        color: #64748b;
        font-size: 13.5px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    /* BENEFITS */
    .att-benefits {
        padding: 90px 6%;
        background: #f8fafc;
    }

    .att-benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        margin-top: 38px;
    }

    .att-benefit {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 25px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 17px;
        transition: .3s;
    }

    .att-benefit:hover {
        transform: translateY(-4px);
        border-color: #bfdbfe;
        box-shadow: 0 12px 28px rgba(15,23,42,.06);
    }

    .att-benefit .att-icon {
        width: 45px;
        height: 45px;
        font-size: 17px;
        border-radius: 12px;
        margin: 0;
    }

    .att-benefit h3 {
        font-size: 17px;
        font-weight: 750;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .att-benefit p {
        font-size: 13.5px;
        line-height: 1.75;
        margin: 0;
    }

    /* AUDIENCE */
    .att-audience {
        padding: 85px 6%;
        background: #fff;
    }

    .att-audience-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .att-audience-item {
        padding: 24px 18px;
        text-align: center;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #f8fafc;
        transition: .3s;
    }

    .att-audience-item:hover {
        border-color: #93c5fd;
        transform: translateY(-4px);
    }

    .att-audience-item i {
        display: block;
        color: #2563eb;
        font-size: 25px;
        margin-bottom: 15px;
    }

    .att-audience-item h3 {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    /* HOW IT WORKS */
    .att-process {
        padding: 90px 6%;
        background: #f8fafc;
    }

    .att-process-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 18px;
    }

    .att-process-item {
        position: relative;
        padding: 26px 20px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 17px;
    }

    .att-step {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        color: #fff;
        font-weight: 800;
        border-radius: 12px;
        background: linear-gradient(135deg, #38bdf8, #6366f1);
        margin-bottom: 18px;
    }

    .att-process-item h3 {
        font-size: 16px;
        font-weight: 750;
        color: #0f172a;
        margin-bottom: 10px;
    }

    .att-process-item p {
        color: #64748b;
        font-size: 13.5px;
        line-height: 1.8;
        margin: 0;
    }

    /* FAQ */
    .att-faq {
        padding: 90px 6%;
        background: #fff;
    }

    .att-faq-list {
        max-width: 900px;
        margin: auto;
    }

    .att-faq-item {
        margin-bottom: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
    }

    .att-faq-item summary {
        position: relative;
        padding: 20px 50px 20px 22px;
        cursor: pointer;
        color: #0f172a;
        font-size: 15px;
        font-weight: 700;
        list-style: none;
    }

    .att-faq-item summary::-webkit-details-marker {
        display: none;
    }

    .att-faq-item summary::after {
        content: '+';
        position: absolute;
        right: 22px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 24px;
        font-weight: 400;
        color: #2563eb;
    }

    .att-faq-item[open] summary::after {
        content: '−';
    }

    .att-faq-answer {
        padding: 0 22px 20px;
        color: #64748b;
        font-size: 14px;
        line-height: 1.8;
    }

    /* CTA */
    .att-cta-section {
        padding: 0 6% 90px;
        background: #fff;
    }

    .att-cta {
        max-width: 1200px;
        margin: auto;
        padding: 55px 50px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        border-radius: 24px;
        color: #fff;
        background:
            radial-gradient(circle at 80% 20%, rgba(99,102,241,.25), transparent 30%),
            linear-gradient(135deg, #0f172a, #1e3a8a);
    }

    .att-cta .att-label {
        color: #7dd3fc;
    }

    .att-cta h2 {
        font-size: clamp(27px, 4vw, 38px);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 12px;
    }

    .att-cta p {
        max-width: 620px;
        color: #cbd5e1;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .att-cta-actions {
        display: flex;
        flex-direction: column;
        gap: 13px;
        flex-shrink: 0;
    }

    .att-contact {
        text-align: center;
        padding: 25px 15px 0;
        color: #64748b;
        font-size: 13.5px;
        line-height: 2;
    }

    .att-contact a {
        color: #2563eb;
        text-decoration: none;
    }

    /* RESPONSIVE */
    @media (max-width: 1050px) {
        .att-feature-grid,
        .att-audience-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .att-process-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .att-benefit-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .att-two {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .att-hero {
            padding: 80px 5%;
        }

        .att-intro,
        .att-features,
        .att-benefits,
        .att-audience,
        .att-process,
        .att-faq {
            padding: 65px 5%;
        }

        .att-cta {
            flex-direction: column;
            align-items: flex-start;
            padding: 38px 25px;
        }

        .att-cta-actions {
            width: 100%;
        }

        .att-cta-actions .att-btn {
            width: 100%;
            box-sizing: border-box;
        }
    }

    @media (max-width: 520px) {
        .att-hero h1 {
            letter-spacing: -1px;
        }

        .att-hero p {
            font-size: 15px;
        }

        .att-feature-grid,
        .att-benefit-grid,
        .att-audience-grid,
        .att-process-grid {
            grid-template-columns: 1fr;
        }

        .att-intro-card {
            padding: 28px 23px;
        }

        .att-section-title {
            margin-bottom: 32px;
        }

        .att-cta-section {
            padding: 0 5% 65px;
        }
    }
</style>

{{-- HERO --}}
<section class="att-hero">
    <div class="att-hero-inner">
        <div class="att-badge">
            <i class="fa-solid fa-calendar-check"></i>
            Smart Attendance Management
        </div>

        <h1>
            Smart Employee Attendance
            <span>Management Software</span>
        </h1>

        <p>
            Simplify employee punch-in and punch-out, organize attendance
            records, and support smarter workforce management with AttenZ.
            Explore digital attendance features designed for modern businesses.
        </p>

        <div class="att-hero-actions">
            <a href="{{ route('landing.request-demo') }}"
               class="att-btn att-btn-primary">
                Book a Free Demo
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <a href="#att-features" class="att-btn att-btn-outline">
                Explore Features
                <i class="fa-solid fa-chevron-down"></i>
            </a>
        </div>
    </div>
</section>

{{-- INTRO --}}
<section class="att-intro">
    <div class="att-wrap">
        <div class="att-two">

            <div>
                <span class="att-label">Smart Attendance with AttenZ</span>

                <h2>Simplify Employee Attendance. Save Valuable Time.</h2>

                <p>
                    Managing employee attendance manually can consume valuable
                    time and create unnecessary administrative work. AttenZ
                    helps businesses move towards a more organized digital
                    attendance process.
                </p>

                <p>
                    Whether you manage a startup, a small business, or a growing
                    organization, use supported attendance features to record
                    employee activity and review attendance information from
                    one convenient platform.
                </p>

                <p>
                    From digital punch-in and punch-out to location-based
                    verification and attendance history, AttenZ helps simplify
                    everyday workforce administration.
                </p>
            </div>

            <div class="att-intro-card">
                <div class="att-icon">
                    <i class="fa-solid fa-fingerprint"></i>
                </div>

                <h3>Attendance Made Smarter</h3>

                <p>
                    Bring essential attendance activities into a digital
                    workflow designed to help employees and administrators
                    manage daily attendance more conveniently.
                </p>

                <div class="att-checks">
                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Digital Punch-In and Punch-Out
                    </div>
                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Centralized Attendance History
                    </div>
                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Geo-Fencing Facility
                    </div>
                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Face Recognition Facility
                    </div>
                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Attendance Data for Payroll Workflows
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- FEATURES --}}
<section class="att-features" id="att-features">
    <div class="att-wrap">

        <div class="att-section-title">
            <span class="att-label">Powerful Features</span>
            <h2>Everything You Need for Attendance Management</h2>
            <p>
                Explore AttenZ features that help businesses organize
                attendance records, simplify routine administration, and
                improve workforce visibility.
            </p>
        </div>

        <div class="att-feature-grid">

            <div class="att-feature">
                <div class="att-icon">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </div>
                <h3>Digital Punch-In and Punch-Out</h3>
                <p>
                    Let employees record attendance through the supported
                    AttenZ interface and allow authorized administrators
                    to review available records.
                </p>
            </div>

            <div class="att-feature">
                <div class="att-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h3>Automated Attendance Recording</h3>
                <p>
                    Organize supported attendance events digitally and
                    reduce repetitive manual data entry in everyday
                    attendance processes.
                </p>
            </div>

            <div class="att-feature">
                <div class="att-icon">
                    <i class="fa-solid fa-database"></i>
                </div>
                <h3>Centralized Attendance History</h3>
                <p>
                    Keep attendance information organized in one place
                    for easier access, review, and routine HR administration.
                </p>
            </div>

            <div class="att-feature">
                <div class="att-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <h3>Location-Based Verification</h3>
                <p>
                    Use the geo-fencing facility, where enabled, to
                    support attendance verification within configured
                    workplace areas.
                </p>
            </div>

            <div class="att-feature">
                <div class="att-icon">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <h3>Face Recognition Facility</h3>
                <p>
                    Support employee identity verification during
                    attendance activities where face recognition is
                    available and enabled.
                </p>
            </div>

            <div class="att-feature">
                <div class="att-icon">
                    <i class="fa-solid fa-business-time"></i>
                </div>
                <h3>Working-Hours Management</h3>
                <p>
                    Review recorded attendance and working-hours
                    information to support scheduling and workforce
                    administration.
                </p>
            </div>

            <div class="att-feature">
                <div class="att-icon">
                    <i class="fa-solid fa-users-gear"></i>
                </div>
                <h3>Convenient HR Administration</h3>
                <p>
                    Help authorized HR teams review attendance
                    information and manage supported attendance-related
                    tasks more efficiently.
                </p>
            </div>

            <div class="att-feature">
                <div class="att-icon">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <h3>Payroll-Ready Attendance Data</h3>
                <p>
                    Use verified attendance and working-hours records
                    to support payroll-related workflows and reporting.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- BENEFITS --}}
<section class="att-benefits">
    <div class="att-wrap">

        <div class="att-section-title">
            <span class="att-label">Why Choose AttenZ?</span>
            <h2>Make Everyday Attendance Management Easier</h2>
            <p>
                Build a more organized attendance process and help your
                team spend less time on repetitive administrative tasks.
            </p>
        </div>

        <div class="att-benefit-grid">

            <div class="att-benefit">
                <div class="att-icon">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <div>
                    <h3>Reduce Manual Work</h3>
                    <p>
                        Reduce dependence on paper registers and repeated
                        spreadsheet updates.
                    </p>
                </div>
            </div>

            <div class="att-benefit">
                <div class="att-icon">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <div>
                    <h3>Organized Records</h3>
                    <p>
                        Keep attendance information structured and
                        available for authorized users.
                    </p>
                </div>
            </div>

            <div class="att-benefit">
                <div class="att-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div>
                    <h3>Better Attendance Visibility</h3>
                    <p>
                        Review recorded attendance and identify
                        discrepancies that need attention.
                    </p>
                </div>
            </div>

            <div class="att-benefit">
                <div class="att-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <h3>Simplified Processes</h3>
                    <p>
                        Bring supported attendance activities into a
                        convenient digital workflow.
                    </p>
                </div>
            </div>

            <div class="att-benefit">
                <div class="att-icon">
                    <i class="fa-solid fa-people-group"></i>
                </div>
                <div>
                    <h3>Support Growing Teams</h3>
                    <p>
                        Establish a more organized process as your
                        workforce and business needs grow.
                    </p>
                </div>
            </div>

            <div class="att-benefit">
                <div class="att-icon">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <div>
                    <h3>Practical HR Management</h3>
                    <p>
                        Explore a solution designed to simplify routine
                        attendance administration without unnecessary
                        complexity.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- WHO CAN BENEFIT --}}
<section class="att-audience">
    <div class="att-wrap">

        <div class="att-section-title">
            <span class="att-label">Who Can Benefit?</span>
            <h2>Designed for Different Types of Businesses</h2>
            <p>
                AttenZ can support organizations looking to make employee
                attendance more organized through digital processes.
            </p>
        </div>

        <div class="att-audience-grid">

            <div class="att-audience-item">
                <i class="fa-solid fa-rocket"></i>
                <h3>Startups and Small Businesses</h3>
            </div>

            <div class="att-audience-item">
                <i class="fa-solid fa-building"></i>
                <h3>Small and Medium Enterprises</h3>
            </div>

            <div class="att-audience-item">
                <i class="fa-solid fa-city"></i>
                <h3>Corporate Offices</h3>
            </div>

            <div class="att-audience-item">
                <i class="fa-solid fa-laptop-code"></i>
                <h3>IT and Technology Companies</h3>
            </div>

            <div class="att-audience-item">
                <i class="fa-solid fa-user-tie"></i>
                <h3>Recruitment and Staffing Teams</h3>
            </div>

            <div class="att-audience-item">
                <i class="fa-solid fa-route"></i>
                <h3>Sales and Field Teams</h3>
            </div>

            <div class="att-audience-item">
                <i class="fa-solid fa-users"></i>
                <h3>Growing Organizations</h3>
            </div>

            <div class="att-audience-item">
                <i class="fa-solid fa-map-location-dot"></i>
                <h3>Multiple-Location Businesses</h3>
            </div>

        </div>

        <p style="text-align:center; color:#64748b; font-size:13px; line-height:1.8; margin-top:25px;">
            Feature availability depends on the selected AttenZ plan,
            organizational configuration, and supported capabilities.
        </p>

    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="att-process">
    <div class="att-wrap">

        <div class="att-section-title">
            <span class="att-label">Simple Process</span>
            <h2>How Digital Attendance Management Works</h2>
            <p>
                Follow a structured process to configure attendance,
                record employee activity, and review attendance information.
            </p>
        </div>

        <div class="att-process-grid">

            <div class="att-process-item">
                <div class="att-step">01</div>
                <h3>Set Up Your Organization</h3>
                <p>
                    Configure your organization and add employee
                    information through the available administration
                    features.
                </p>
            </div>

            <div class="att-process-item">
                <div class="att-step">02</div>
                <h3>Configure Attendance Rules</h3>
                <p>
                    Set up relevant workplace details and attendance
                    options, including geo-fencing or face recognition
                    where supported.
                </p>
            </div>

            <div class="att-process-item">
                <div class="att-step">03</div>
                <h3>Record Attendance</h3>
                <p>
                    Employees use the supported AttenZ interface to
                    punch in and punch out according to company
                    procedures.
                </p>
            </div>

            <div class="att-process-item">
                <div class="att-step">04</div>
                <h3>Review Records</h3>
                <p>
                    Authorized administrators review attendance
                    records and investigate discrepancies.
                </p>
            </div>

            <div class="att-process-item">
                <div class="att-step">05</div>
                <h3>Use Attendance Data</h3>
                <p>
                    Use verified records for workforce reporting and
                    relevant payroll-related workflows.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="att-faq">
    <div class="att-wrap">

        <div class="att-section-title">
            <span class="att-label">Frequently Asked Questions</span>
            <h2>Everything You Need to Know</h2>
            <p>
                Find answers to common questions about AttenZ employee
                attendance management software.
            </p>
        </div>

        <div class="att-faq-list">

            <details class="att-faq-item">
                <summary>What is employee attendance management software?</summary>
                <div class="att-faq-answer">
                    Employee attendance management software helps businesses
                    record, organize, and review employee attendance digitally
                    instead of relying entirely on manual registers or
                    spreadsheets.
                </div>
            </details>

            <details class="att-faq-item">
                <summary>Can AttenZ manage punch-in and punch-out?</summary>
                <div class="att-faq-answer">
                    AttenZ provides punch-in and punch-out functionality
                    through its supported attendance system. Available
                    options may depend on the application and organizational
                    configuration.
                </div>
            </details>

            <details class="att-faq-item">
                <summary>Does AttenZ support geo-fencing?</summary>
                <div class="att-faq-answer">
                    Yes, AttenZ includes a geo-fencing facility that can
                    support location-based attendance verification when
                    configured and enabled.
                </div>
            </details>

            <details class="att-faq-item">
                <summary>Does AttenZ support face recognition?</summary>
                <div class="att-faq-answer">
                    AttenZ offers a face recognition facility where
                    supported and enabled. Its operation may depend on
                    device compatibility and configuration.
                </div>
            </details>

            <details class="att-faq-item">
                <summary>Can attendance records support payroll processing?</summary>
                <div class="att-faq-answer">
                    Attendance and working-hours information can support
                    payroll-related workflows. Organizations should verify
                    attendance records before using them for payroll
                    calculations or employment decisions.
                </div>
            </details>

            <details class="att-faq-item">
                <summary>Is AttenZ suitable for small businesses?</summary>
                <div class="att-faq-answer">
                    AttenZ can help startups, small businesses, and
                    growing teams organize employee attendance. Suitability
                    depends on your organization's requirements and
                    selected plan.
                </div>
            </details>

            <details class="att-faq-item">
                <summary>Can attendance be verified by workplace location?</summary>
                <div class="att-faq-answer">
                    Where geo-fencing is supported and enabled, organizations
                    can configure authorized workplace areas to help support
                    location-based attendance verification.
                </div>
            </details>

        </div>
    </div>
</section>

{{-- CTA --}}
<section class="att-cta-section">
    <div class="att-cta">

        <div>
            <span class="att-label">Get Started with AttenZ</span>

            <h2>Make Employee Attendance Easier</h2>

            <p>
                Simplify daily attendance administration with digital
                punch-in and punch-out, organized attendance history,
                and supported workforce management features.
                Discover how AttenZ can work for your organization.
            </p>
        </div>

        <div class="att-cta-actions">
            <a href="{{ route('landing.request-demo') }}"
               class="att-btn att-btn-primary">
                Book Your Free Demo
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <a href="https://attenz.in/"
               target="_blank"
               rel="noopener noreferrer"
               class="att-btn att-btn-outline">
                Explore AttenZ Website
                <i class="fa-solid fa-up-right-from-square"></i>
            </a>
        </div>

    </div>

    <!--<div class="att-contact">-->
    <!--    <strong>AttenZ — Smart &amp; Simple Employee Attendance Management</strong>-->
    <!--    <br>-->
    <!--    Website:-->
    <!--    <a href="https://attenz.in/" target="_blank" rel="noopener noreferrer">-->
    <!--        attenz.in-->
    <!--    </a>-->
    <!--    &nbsp; | &nbsp;-->
    <!--    Email:-->
    <!--    <a href="mailto:sales@unibs.in">sales@unibs.in</a>-->
    <!--    <br>-->
    <!--    Phone:-->
    <!--    <a href="tel:+918076363208">+91 8076363208</a>-->
    <!--    /-->
    <!--    <a href="tel:+911204007289">+91 120 4007289</a>-->
    <!--</div>-->
</section>

@endsection