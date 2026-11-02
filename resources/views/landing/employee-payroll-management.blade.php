@extends('layouts.frontend.app')

@section('title', 'Employee Payroll Management Software | AttenZ')

@section('meta_description', 'Explore AttenZ payroll management features alongside employee attendance and working-hours records. Organize employee information and support payroll administration.')

@section('content')

<style>
    .epm-page {
        --epm-primary: #1769e0;
        --epm-primary-dark: #104eb0;
        --epm-dark: #15243a;
        --epm-muted: #64748b;
        --epm-light: #f4f8ff;
        --epm-border: #e4ebf4;
        color: var(--epm-dark);
        overflow: hidden;
    }

    .epm-page * {
        box-sizing: border-box;
    }

    .epm-container {
        width: 100%;
        max-width: 1160px;
        padding: 0 20px;
        margin: 0 auto;
    }

    .epm-section {
        padding: 80px 0;
    }

    .epm-section-light {
        background: var(--epm-light);
    }

    .epm-heading {
        max-width: 760px;
        margin: 0 auto 44px;
        text-align: center;
    }

    .epm-eyebrow {
        display: inline-block;
        margin-bottom: 14px;
        color: var(--epm-primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }

    .epm-heading h2 {
        margin: 0 0 15px;
        color: var(--epm-dark);
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 850;
        line-height: 1.25;
    }

    .epm-heading p {
        margin: 0;
        color: var(--epm-muted);
        font-size: 16px;
        line-height: 1.85;
    }

    /* Hero */

    .epm-hero {
        padding: 90px 0;
        background:
            radial-gradient(circle at 85% 15%, rgba(73, 140, 255, .17), transparent 30%),
            linear-gradient(135deg, #f4f8ff, #fff 58%, #edf4ff);
    }

    .epm-hero-grid {
        display: grid;
        grid-template-columns: 1.08fr .92fr;
        align-items: center;
        gap: 52px;
    }

    .epm-hero h1 {
        margin: 0 0 22px;
        color: var(--epm-dark);
        font-size: clamp(34px, 5vw, 53px);
        font-weight: 850;
        letter-spacing: -1.4px;
        line-height: 1.16;
    }

    .epm-hero h1 span {
        color: var(--epm-primary);
    }

    .epm-hero-copy {
        margin: 0 0 16px;
        color: #52637a;
        font-size: 16px;
        line-height: 1.9;
    }

    .epm-tagline {
        margin: 23px 0 28px;
        color: var(--epm-dark);
        font-size: 15px;
        font-weight: 800;
        line-height: 1.8;
    }

    .epm-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
    }

    .epm-btn {
        display: inline-flex;
        min-height: 49px;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 22px;
        border: 2px solid var(--epm-primary);
        border-radius: 8px;
        background: var(--epm-primary);
        color: #fff !important;
        font-size: 14px;
        font-weight: 750;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .epm-btn:hover {
        transform: translateY(-2px);
        border-color: var(--epm-primary-dark);
        background: var(--epm-primary-dark);
    }

    .epm-btn-outline {
        background: transparent;
        color: var(--epm-primary) !important;
    }

    .epm-btn-outline:hover {
        background: #e8f1ff;
        color: var(--epm-primary-dark) !important;
    }

    /* Payroll dashboard illustration */

    .epm-dashboard {
        padding: 23px;
        border: 1px solid #e1e9f5;
        border-radius: 23px;
        background: rgba(255, 255, 255, .96);
        box-shadow: 0 24px 70px rgba(34, 77, 135, .12);
    }

    .epm-dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
    }

    .epm-dashboard-title {
        font-size: 17px;
        font-weight: 850;
    }

    .epm-dashboard-label {
        padding: 7px 10px;
        border-radius: 7px;
        background: #eaf2ff;
        color: var(--epm-primary);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .epm-metric-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 18px;
    }

    .epm-metric {
        padding: 17px;
        border: 1px solid var(--epm-border);
        border-radius: 13px;
        background: #fff;
    }

    .epm-metric-icon {
        display: flex;
        width: 39px;
        height: 39px;
        align-items: center;
        justify-content: center;
        margin-bottom: 13px;
        border-radius: 10px;
        background: #eaf2ff;
        color: var(--epm-primary);
        font-size: 17px;
    }

    .epm-metric:nth-child(2) .epm-metric-icon {
        background: #e7f9ef;
        color: #15864c;
    }

    .epm-metric:nth-child(3) .epm-metric-icon {
        background: #fff2dd;
        color: #b9750c;
    }

    .epm-metric:nth-child(4) .epm-metric-icon {
        background: #f0eaff;
        color: #8155d8;
    }

    .epm-metric strong {
        display: block;
        margin-bottom: 5px;
        color: var(--epm-dark);
        font-size: 21px;
        font-weight: 850;
    }

    .epm-metric span {
        color: var(--epm-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .epm-payroll-panel {
        padding: 17px;
        border: 1px solid var(--epm-border);
        border-radius: 13px;
        background: #fff;
    }

    .epm-payroll-title {
        margin-bottom: 14px;
        font-size: 14px;
        font-weight: 850;
    }

    .epm-payroll-row {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px 0;
        border-bottom: 1px solid #edf1f6;
    }

    .epm-payroll-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .epm-payroll-icon {
        display: flex;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #eaf2ff;
        color: var(--epm-primary);
        font-size: 13px;
    }

    .epm-payroll-info {
        flex: 1;
        min-width: 0;
    }

    .epm-payroll-info strong {
        display: block;
        margin-bottom: 4px;
        font-size: 12px;
    }

    .epm-payroll-info small {
        color: var(--epm-muted);
        font-size: 11px;
    }

    .epm-status {
        padding: 6px 8px;
        border-radius: 6px;
        background: #e7f9ef;
        color: #15864c;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .epm-status.review {
        background: #fff2dd;
        color: #a7670b;
    }

    /* Introduction */

    .epm-intro-grid {
        display: grid;
        grid-template-columns: .85fr 1.15fr;
        align-items: start;
        gap: 52px;
    }

    .epm-intro-card {
        padding: 30px;
        border: 1px solid #dce8fb;
        border-radius: 18px;
        background: linear-gradient(145deg, #edf4ff, #fff);
    }

    .epm-intro-icon {
        display: flex;
        width: 56px;
        height: 56px;
        align-items: center;
        justify-content: center;
        margin-bottom: 21px;
        border-radius: 15px;
        background: var(--epm-primary);
        color: #fff;
        font-size: 23px;
    }

    .epm-intro-card h3 {
        margin: 0 0 13px;
        font-size: 23px;
        font-weight: 850;
        line-height: 1.4;
    }

    .epm-intro-card p,
    .epm-intro-content p {
        color: var(--epm-muted);
        font-size: 15px;
        line-height: 1.9;
    }

    .epm-intro-content p:first-child {
        margin-top: 0;
    }

    .epm-check-list {
        display: grid;
        gap: 14px;
        margin: 22px 0 0;
        padding: 0;
        list-style: none;
    }

    .epm-check-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #43546b;
        font-size: 14px;
        line-height: 1.8;
    }

    .epm-check-list i {
        margin-top: 5px;
        color: #15864c;
    }

    /* Benefits */

    .epm-benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .epm-benefit-card {
        height: 100%;
        padding: 27px;
        border: 1px solid var(--epm-border);
        border-radius: 16px;
        background: #fff;
        transition: transform .25s ease, box-shadow .25s ease,
                    border-color .25s ease;
    }

    .epm-benefit-card:hover {
        transform: translateY(-5px);
        border-color: #c8dcff;
        box-shadow: 0 15px 35px rgba(34, 77, 135, .08);
    }

    .epm-benefit-icon {
        display: flex;
        width: 52px;
        height: 52px;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        border-radius: 14px;
        background: #eaf2ff;
        color: var(--epm-primary);
        font-size: 21px;
    }

    .epm-benefit-card:nth-child(3n + 2) .epm-benefit-icon {
        background: #e7f9ef;
        color: #15864c;
    }

    .epm-benefit-card:nth-child(3n) .epm-benefit-icon {
        background: #fff2dd;
        color: #b9750c;
    }

    .epm-benefit-card h3 {
        margin: 0 0 12px;
        font-size: 19px;
        font-weight: 850;
        line-height: 1.5;
    }

    .epm-benefit-card p {
        margin: 0;
        color: var(--epm-muted);
        font-size: 14px;
        line-height: 1.85;
    }

    /* Workflow */

    .epm-steps-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
    }

    .epm-step {
        padding: 23px 18px;
        border: 1px solid var(--epm-border);
        border-radius: 14px;
        background: #fff;
    }

    .epm-step-number {
        display: flex;
        width: 43px;
        height: 43px;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        border-radius: 12px;
        background: var(--epm-primary);
        color: #fff;
        font-size: 15px;
        font-weight: 850;
    }

    .epm-step h3 {
        margin: 0 0 10px;
        font-size: 16px;
        font-weight: 850;
        line-height: 1.5;
    }

    .epm-step p {
        margin: 0;
        color: var(--epm-muted);
        font-size: 13px;
        line-height: 1.85;
    }

    .epm-note {
        max-width: 920px;
        margin: 25px auto 0;
        padding: 16px 19px;
        border-left: 4px solid #e2a23c;
        border-radius: 5px;
        background: #fff8eb;
        color: #76541c;
        font-size: 13px;
        line-height: 1.8;
    }

    /* Audience */

    .epm-audience-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .epm-audience-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 19px;
        border: 1px solid var(--epm-border);
        border-radius: 12px;
        background: #fff;
        color: var(--epm-dark);
        font-size: 14px;
        font-weight: 750;
        line-height: 1.6;
    }

    .epm-audience-item i {
        flex-shrink: 0;
        color: var(--epm-primary);
        font-size: 18px;
    }

    /* Why AttenZ */

    .epm-why-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 26px;
    }

    .epm-why-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .epm-why-icon {
        display: flex;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf2ff;
        color: var(--epm-primary);
        font-size: 17px;
    }

    .epm-why-item h3 {
        margin: 1px 0 8px;
        font-size: 17px;
        font-weight: 850;
        line-height: 1.5;
    }

    .epm-why-item p {
        margin: 0;
        color: var(--epm-muted);
        font-size: 14px;
        line-height: 1.85;
    }

    /* FAQs */

    .epm-faq-list {
        max-width: 900px;
        margin: 0 auto;
    }

    .epm-faq-item {
        margin-bottom: 14px;
        padding: 22px 24px;
        border: 1px solid var(--epm-border);
        border-radius: 12px;
        background: #fff;
    }

    .epm-faq-item h3 {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0 0 11px;
        font-size: 17px;
        font-weight: 850;
        line-height: 1.6;
    }

    .epm-faq-item h3 i {
        margin-top: 5px;
        color: var(--epm-primary);
    }

    .epm-faq-item p {
        margin: 0 0 0 29px;
        color: var(--epm-muted);
        font-size: 14px;
        line-height: 1.9;
    }

    /* CTA */

    .epm-cta {
        padding: 76px 0;
        background: linear-gradient(120deg, #1257bd, #1769e0 65%, #3987f5);
        color: #fff;
    }

    .epm-cta-content {
        max-width: 810px;
        margin: 0 auto;
        text-align: center;
    }

    .epm-cta h2 {
        margin: 0 0 18px;
        color: #fff;
        font-size: clamp(28px, 4vw, 42px);
        font-weight: 850;
        line-height: 1.3;
    }

    .epm-cta p {
        margin: 0 auto 27px;
        color: rgba(255, 255, 255, .91);
        font-size: 16px;
        line-height: 1.9;
    }

    .epm-cta .epm-btn {
        border-color: #fff;
        background: #fff;
        color: var(--epm-primary) !important;
    }

    .epm-cta .epm-btn:hover {
        background: #eaf2ff;
    }

    .epm-contact-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px 26px;
        margin-top: 30px;
    }

    .epm-contact-row a {
        color: #fff !important;
        font-size: 14px;
        text-decoration: none !important;
    }

    .epm-contact-row a:hover {
        text-decoration: underline !important;
    }

    .epm-cta-tagline {
        margin-top: 30px !important;
        font-size: 13px !important;
        font-weight: 750;
    }

    @media (max-width: 991px) {
        .epm-hero-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .epm-hero-content {
            max-width: 720px;
        }

        .epm-dashboard {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }

        .epm-intro-grid {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .epm-benefit-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .epm-steps-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .epm-audience-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .epm-why-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .epm-section {
            padding: 58px 0;
        }

        .epm-hero {
            padding: 60px 0;
        }

        .epm-container {
            padding: 0 17px;
        }

        .epm-hero h1 {
            font-size: 35px;
            letter-spacing: -.7px;
        }

        .epm-hero-copy {
            font-size: 15px;
        }

        .epm-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .epm-btn {
            width: 100%;
        }

        .epm-dashboard {
            padding: 14px;
            border-radius: 17px;
        }

        .epm-metric {
            padding: 13px;
        }

        .epm-metric strong {
            font-size: 19px;
        }

        .epm-benefit-grid,
        .epm-steps-grid,
        .epm-audience-grid,
        .epm-why-grid {
            grid-template-columns: 1fr;
        }

        .epm-benefit-card {
            padding: 23px;
        }

        .epm-step {
            padding: 22px;
        }

        .epm-faq-item {
            padding: 19px;
        }

        .epm-faq-item h3 {
            font-size: 15px;
        }

        .epm-faq-item p {
            margin-left: 0;
        }

        .epm-cta {
            padding: 58px 0;
        }

        .epm-contact-row {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
    }
</style>

<div class="epm-page">

    {{-- Hero Section --}}
    <section class="epm-hero">
        <div class="epm-container">
            <div class="epm-hero-grid">

                <div class="epm-hero-content">
                    <span class="epm-eyebrow">
                        Employee Payroll Management Software
                    </span>

                    <h1>
                        Simplify Payroll Management with
                        <span>AttenZ</span>
                    </h1>

                    <p class="epm-hero-copy">
                        Managing employee payroll requires organized
                        employee information and careful attention to
                        attendance, working hours, and salary-related
                        records. When these details are maintained
                        manually across different systems, routine
                        payroll administration can become time-consuming.
                    </p>

                    <p class="epm-hero-copy">
                        AttenZ includes a payroll facility alongside its
                        employee attendance management features, helping
                        businesses explore a more organized approach to
                        workforce and payroll administration.
                    </p>

                    <p class="epm-hero-copy">
                        Whether you manage a small business or a growing
                        organization, AttenZ can support your efforts to
                        simplify everyday employee management.
                    </p>

                    <p class="epm-tagline">
                        Organize Employee Information. Support Payroll
                        Processes. Manage Your Workforce Smarter.
                    </p>

                    <div class="epm-actions">
                        <a href="{{ route('landing.request-demo') }}"
                           class="epm-btn">
                            <i class="fa-solid fa-calendar-check"></i>
                            Book a Demo
                        </a>

                        <a href="https://attenz.in/"
                           class="epm-btn epm-btn-outline">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            Explore AttenZ
                        </a>
                    </div>
                </div>

                {{-- Illustrative Payroll Dashboard --}}
                <div class="epm-dashboard">

                    <div class="epm-dashboard-header">
                        <div class="epm-dashboard-title">
                            <i class="fa-solid fa-money-check-dollar"
                               style="color:#1769e0;margin-right:8px;"></i>
                            Payroll Overview
                        </div>

                        <span class="epm-dashboard-label">
                            Payroll Facility
                        </span>
                    </div>

                    <div class="epm-metric-grid">

                        <div class="epm-metric">
                            <div class="epm-metric-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <strong>01</strong>
                            <span>Employee Information</span>
                        </div>

                        <div class="epm-metric">
                            <div class="epm-metric-icon">
                                <i class="fa-solid fa-calendar-check"></i>
                            </div>

                            <strong>02</strong>
                            <span>Attendance Records</span>
                        </div>

                        <div class="epm-metric">
                            <div class="epm-metric-icon">
                                <i class="fa-solid fa-clock"></i>
                            </div>

                            <strong>03</strong>
                            <span>Working-Hours Review</span>
                        </div>

                        <div class="epm-metric">
                            <div class="epm-metric-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>

                            <strong>04</strong>
                            <span>Payroll Administration</span>
                        </div>

                    </div>

                    <div class="epm-payroll-panel">
                        <div class="epm-payroll-title">
                            Example Payroll Workflow
                        </div>

                        <div class="epm-payroll-row">
                            <div class="epm-payroll-icon">
                                <i class="fa-solid fa-id-card"></i>
                            </div>

                            <div class="epm-payroll-info">
                                <strong>Employee Information</strong>
                                <small>Review relevant employee records</small>
                            </div>

                            <span class="epm-status">
                                Review
                            </span>
                        </div>

                        <div class="epm-payroll-row">
                            <div class="epm-payroll-icon">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>

                            <div class="epm-payroll-info">
                                <strong>Attendance Verification</strong>
                                <small>Check available attendance data</small>
                            </div>

                            <span class="epm-status review">
                                Verify
                            </span>
                        </div>

                        <div class="epm-payroll-row">
                            <div class="epm-payroll-icon">
                                <i class="fa-solid fa-file-circle-check"></i>
                            </div>

                            <div class="epm-payroll-info">
                                <strong>Payroll Record Review</strong>
                                <small>Follow your payroll procedures</small>
                            </div>

                            <span class="epm-status">
                                Review
                            </span>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- What Is Payroll Management --}}
    <section class="epm-section">
        <div class="epm-container">
            <div class="epm-intro-grid">

                <div class="epm-intro-card">
                    <div class="epm-intro-icon">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>

                    <h3>
                        What Is Employee Payroll Management Software?
                    </h3>

                    <p>
                        Payroll management software helps organizations
                        manage payroll-related information and processes
                        associated with employee compensation.
                    </p>
                </div>

                <div class="epm-intro-content">
                    <span class="epm-eyebrow">
                        Organized Payroll Administration
                    </span>

                    <p>
                        Depending on the system's capabilities, payroll
                        solutions may support employee salary records,
                        attendance-related information, payroll
                        calculations, and other salary administration
                        activities.
                    </p>

                    <p>
                        AttenZ offers a payroll facility as part of its
                        employee management solution. Businesses can
                        explore how its available payroll features fit
                        into their existing HR and salary administration
                        workflows.
                    </p>

                    <ul class="epm-check-list">
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Organize supported payroll-related
                                activities digitally.
                            </span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Review relevant attendance and
                                working-hours information.
                            </span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Maintain relevant employee information
                                using available system functionality.
                            </span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Support routine HR and salary
                                administration workflows.
                            </span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- Key Benefits --}}
    <section class="epm-section epm-section-light">
        <div class="epm-container">

            <div class="epm-heading">
                <span class="epm-eyebrow">Key Benefits</span>

                <h2>
                    Key Benefits of AttenZ Payroll Management
                </h2>

                <p>
                    Explore how AttenZ payroll and attendance features
                    can support a more organized approach to employee
                    information and payroll administration.
                </p>
            </div>

            <div class="epm-benefit-grid">

                <div class="epm-benefit-card">
                    <div class="epm-benefit-icon">
                        <i class="fa-solid fa-laptop-file"></i>
                    </div>

                    <h3>Digital Payroll Management</h3>

                    <p>
                        Use supported payroll functionality to organize
                        payroll-related activities and employee
                        information within a digital environment.
                    </p>
                </div>

                <div class="epm-benefit-card">
                    <div class="epm-benefit-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <h3>Attendance and Payroll Coordination</h3>

                    <p>
                        Use relevant attendance and working-hours
                        information to support payroll administration,
                        subject to available product features and your
                        organization's payroll policies.
                    </p>
                </div>

                <div class="epm-benefit-card">
                    <div class="epm-benefit-icon">
                        <i class="fa-solid fa-address-card"></i>
                    </div>

                    <h3>Organized Employee Information</h3>

                    <p>
                        Maintain relevant employee information through
                        the supported system to help make routine
                        administration more convenient.
                    </p>
                </div>

                <div class="epm-benefit-card">
                    <div class="epm-benefit-icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>

                    <h3>Simplified Administrative Processes</h3>

                    <p>
                        Reduce dependence on scattered manual records
                        by bringing supported employee management
                        activities into a more organized workflow.
                    </p>
                </div>

                <div class="epm-benefit-card">
                    <div class="epm-benefit-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                    <h3>Support for Growing Businesses</h3>

                    <p>
                        Explore a digital solution for organizations
                        looking to improve employee attendance and
                        payroll-related processes as their teams grow.
                    </p>
                </div>

                <div class="epm-benefit-card">
                    <div class="epm-benefit-icon">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>

                    <h3>Better Record Review</h3>

                    <p>
                        Help authorized personnel review relevant
                        employee and payroll information according
                        to assigned responsibilities and company
                        procedures.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- How AttenZ Supports Payroll --}}
    <section class="epm-section">
        <div class="epm-container">

            <div class="epm-heading">
                <span class="epm-eyebrow">How It Works</span>

                <h2>
                    How Can AttenZ Support Payroll Management?
                </h2>

                <p>
                    Follow an organized approach to employee information,
                    attendance review, and payroll-related administration
                    using your configured AttenZ workflow.
                </p>
            </div>

            <div class="epm-steps-grid">

                <div class="epm-step">
                    <div class="epm-step-number">01</div>

                    <h3>Organize Employee Information</h3>

                    <p>
                        Maintain relevant employee information using
                        the available AttenZ functionality.
                    </p>
                </div>

                <div class="epm-step">
                    <div class="epm-step-number">02</div>

                    <h3>Review Attendance Records</h3>

                    <p>
                        Check available attendance and working-hours
                        information that may be relevant to your
                        payroll process.
                    </p>
                </div>

                <div class="epm-step">
                    <div class="epm-step-number">03</div>

                    <h3>Verify Payroll Information</h3>

                    <p>
                        Review salary-related records and confirm that
                        the information used for payroll administration
                        is accurate.
                    </p>
                </div>

                <div class="epm-step">
                    <div class="epm-step-number">04</div>

                    <h3>Follow Your Payroll Process</h3>

                    <p>
                        Use supported AttenZ payroll functionality
                        according to your organization's configuration
                        and procedures.
                    </p>
                </div>

                <div class="epm-step">
                    <div class="epm-step-number">05</div>

                    <h3>Review and Resolve Discrepancies</h3>

                    <p>
                        Investigate missing or inconsistent information
                        and follow your established approval and
                        correction process.
                    </p>
                </div>

            </div>

            <div class="epm-note">
                <strong>Important:</strong>
                Automatic salary calculations, payslip generation,
                tax deductions, statutory compliance features, and bank
                payment processing should be confirmed with the AttenZ
                team before implementation.
            </div>

        </div>
    </section>

    {{-- Who Can Benefit --}}
    <section class="epm-section epm-section-light">
        <div class="epm-container">

            <div class="epm-heading">
                <span class="epm-eyebrow">Who Can Benefit?</span>

                <h2>
                    Who Can Benefit from Payroll Management Software?
                </h2>

                <p>
                    AttenZ's payroll facility may be relevant for
                    organizations looking to organize employee
                    information and supported payroll processes.
                </p>
            </div>

            <div class="epm-audience-grid">

                <div class="epm-audience-item">
                    <i class="fa-solid fa-rocket"></i>
                    <span>Startups and Small Businesses</span>
                </div>

                <div class="epm-audience-item">
                    <i class="fa-solid fa-building"></i>
                    <span>Small and Medium-Sized Enterprises</span>
                </div>

                <div class="epm-audience-item">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>HR and Administration Teams</span>
                </div>

                <div class="epm-audience-item">
                    <i class="fa-solid fa-briefcase"></i>
                    <span>Corporate Offices</span>
                </div>

                <div class="epm-audience-item">
                    <i class="fa-solid fa-laptop-code"></i>
                    <span>IT and Technology Companies</span>
                </div>

                <div class="epm-audience-item">
                    <i class="fa-solid fa-people-arrows-left-right"></i>
                    <span>Recruitment and Staffing Organizations</span>
                </div>

                <div class="epm-audience-item">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>Businesses Organizing Employee Processes</span>
                </div>

            </div>

            <div class="epm-note">
                <strong>Choose the right setup:</strong>
                Your payroll requirements depend on employee structure,
                salary policies, statutory obligations, and the features
                supported by your selected AttenZ configuration.
            </div>

        </div>
    </section>

    {{-- Why Explore AttenZ --}}
    <section class="epm-section">
        <div class="epm-container">

            <div class="epm-heading">
                <span class="epm-eyebrow">Why Explore AttenZ?</span>

                <h2>
                    Support Your Employee and Payroll Administration
                </h2>

                <p>
                    Discover how available AttenZ features can support
                    employee attendance management and help organize
                    payroll-related workflows.
                </p>
            </div>

            <div class="epm-why-grid">

                <div class="epm-why-item">
                    <div class="epm-why-icon">
                        <i class="fa-solid fa-money-check-dollar"></i>
                    </div>

                    <div>
                        <h3>Payroll Facility</h3>
                        <p>
                            Explore the payroll functionality offered
                            by AttenZ for supported administrative needs.
                        </p>
                    </div>
                </div>

                <div class="epm-why-item">
                    <div class="epm-why-icon">
                        <i class="fa-solid fa-fingerprint"></i>
                    </div>

                    <div>
                        <h3>Attendance Management</h3>
                        <p>
                            Manage employee attendance through the
                            supported digital attendance system.
                        </p>
                    </div>
                </div>

                <div class="epm-why-item">
                    <div class="epm-why-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <div>
                        <h3>Working-Hours Information</h3>
                        <p>
                            Review available attendance-related
                            working-time records.
                        </p>
                    </div>
                </div>

                <div class="epm-why-item">
                    <div class="epm-why-icon">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>

                    <div>
                        <h3>Organized Administration</h3>
                        <p>
                            Support a more structured employee
                            management workflow.
                        </p>
                    </div>
                </div>

                <div class="epm-why-item">
                    <div class="epm-why-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <div>
                        <h3>Cost-Friendly Approach</h3>
                        <p>
                            Explore a solution suited to your
                            organization's workforce management needs.
                        </p>
                    </div>
                </div>

                <div class="epm-why-item">
                    <div class="epm-why-icon">
                        <i class="fa-solid fa-people-group"></i>
                    </div>

                    <div>
                        <h3>Integrated Workforce Management</h3>
                        <p>
                            Discover how available AttenZ features can
                            support your HR and employee administration
                            processes.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- FAQs --}}
    <section class="epm-section epm-section-light">
        <div class="epm-container">

            <div class="epm-heading">
                <span class="epm-eyebrow">
                    Frequently Asked Questions
                </span>

                <h2>
                    Employee Payroll Management FAQs
                </h2>

                <p>
                    Find answers to common questions about payroll
                    administration and the payroll facility in AttenZ.
                </p>
            </div>

            <div class="epm-faq-list">

                <div class="epm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        What is employee payroll management software?
                    </h3>

                    <p>
                        It is software designed to help businesses
                        organize and manage employee payroll-related
                        information and processes.
                    </p>
                </div>

                <div class="epm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does AttenZ include a payroll feature?
                    </h3>

                    <p>
                        Yes, payroll is one of AttenZ's stated features.
                        The exact payroll functions available depend on
                        the current product version and configuration.
                    </p>
                </div>

                <div class="epm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can attendance records be used for payroll?
                    </h3>

                    <p>
                        Attendance and working-hours records can support
                        payroll administration where relevant. Employers
                        should verify the information and apply their
                        salary policies before finalizing payroll.
                    </p>
                </div>

                <div class="epm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does AttenZ automatically calculate salaries?
                    </h3>

                    <p>
                        Automatic salary calculation should be confirmed
                        with the AttenZ team. The available functionality
                        may depend on the current product configuration.
                    </p>
                </div>

                <div class="epm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does AttenZ generate payslips?
                    </h3>

                    <p>
                        Please confirm payslip generation and related
                        payroll documentation capabilities with the
                        AttenZ team before relying on these features.
                    </p>
                </div>

                <div class="epm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Is payroll management software useful for small businesses?
                    </h3>

                    <p>
                        Digital payroll management can help small
                        businesses organize employee information and
                        simplify supported administrative processes.
                        Businesses should choose a solution that meets
                        their payroll and compliance requirements.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="epm-cta">
        <div class="epm-container">
            <div class="epm-cta-content">

                <span class="epm-eyebrow"
                      style="color:#dceaff;">
                    Simplify Employee Administration
                </span>

                <h2>
                    Make Employee Management More Organized with AttenZ
                </h2>

                <p>
                    Explore a practical way to manage employee attendance
                    and payroll-related activities through AttenZ. See
                    how its available features can support your
                    organization's employee management processes.
                </p>

                <a href="{{ route('landing.request-demo') }}"
                   class="epm-btn">
                    <i class="fa-solid fa-calendar-check"></i>
                    Book Your AttenZ Demo Today
                </a>

                <div class="epm-contact-row">

                    <a href="https://attenz.in/"
                       target="_blank"
                       rel="noopener noreferrer">
                        <i class="fa-solid fa-globe"></i>
                        https://attenz.in/
                    </a>

                    <a href="mailto:sales@attenz.in">
                        <i class="fa-solid fa-envelope"></i>
                        sales@attenz.in
                    </a>

                    <a href="tel:+918076363208">
                        <i class="fa-solid fa-phone"></i>
                        +91 8076363208
                    </a>

                    <a href="tel:+911204007289">
                        <i class="fa-solid fa-phone"></i>
                        +91 120 4007289
                    </a>

                </div>

                <p class="epm-cta-tagline">
                    AttenZ — Smart &amp; Simple Employee Attendance Management.
                </p>

            </div>
        </div>
    </section>

</div>

@endsection