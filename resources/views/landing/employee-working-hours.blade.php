@extends('layouts.frontend.app')

@section('title', 'Employee Working-Hours Management Software | AttenZ')

@section('meta_description', 'Manage employee working hours with AttenZ. Review attendance records, working-time information, and attendance discrepancies through a digital attendance management system.')

@section('content')

<style>
    .ewh-page {
        --ewh-primary: #1769e0;
        --ewh-primary-dark: #104eb0;
        --ewh-dark: #15243a;
        --ewh-muted: #64748b;
        --ewh-light: #f4f8ff;
        --ewh-border: #e4ebf4;
        color: var(--ewh-dark);
        overflow: hidden;
    }

    .ewh-page * {
        box-sizing: border-box;
    }

    .ewh-container {
        width: 100%;
        max-width: 1160px;
        padding: 0 20px;
        margin: 0 auto;
    }

    .ewh-section {
        padding: 80px 0;
    }

    .ewh-section-light {
        background: var(--ewh-light);
    }

    .ewh-heading {
        max-width: 760px;
        margin: 0 auto 44px;
        text-align: center;
    }

    .ewh-eyebrow {
        display: inline-block;
        margin-bottom: 14px;
        color: var(--ewh-primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }

    .ewh-heading h2 {
        margin: 0 0 15px;
        color: var(--ewh-dark);
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 850;
        line-height: 1.25;
    }

    .ewh-heading p {
        margin: 0;
        color: var(--ewh-muted);
        font-size: 16px;
        line-height: 1.85;
    }

    .ewh-hero {
        padding: 90px 0;
        background:
            radial-gradient(circle at 85% 15%, rgba(73, 140, 255, .17), transparent 30%),
            linear-gradient(135deg, #f4f8ff, #fff 58%, #edf4ff);
    }

    .ewh-hero-grid {
        display: grid;
        grid-template-columns: 1.08fr .92fr;
        align-items: center;
        gap: 52px;
    }

    .ewh-hero h1 {
        margin: 0 0 22px;
        color: var(--ewh-dark);
        font-size: clamp(34px, 5vw, 53px);
        font-weight: 850;
        letter-spacing: -1.4px;
        line-height: 1.16;
    }

    .ewh-hero h1 span {
        color: var(--ewh-primary);
    }

    .ewh-hero-copy {
        margin: 0 0 16px;
        color: #52637a;
        font-size: 16px;
        line-height: 1.9;
    }

    .ewh-tagline {
        margin: 23px 0 28px;
        color: var(--ewh-dark);
        font-size: 15px;
        font-weight: 800;
        line-height: 1.8;
    }

    .ewh-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
    }

    .ewh-btn {
        display: inline-flex;
        min-height: 49px;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 22px;
        border: 2px solid var(--ewh-primary);
        border-radius: 8px;
        background: var(--ewh-primary);
        color: #fff !important;
        font-size: 14px;
        font-weight: 750;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .ewh-btn:hover {
        transform: translateY(-2px);
        border-color: var(--ewh-primary-dark);
        background: var(--ewh-primary-dark);
    }

    .ewh-btn-outline {
        background: transparent;
        color: var(--ewh-primary) !important;
    }

    .ewh-btn-outline:hover {
        background: #e8f1ff;
        color: var(--ewh-primary-dark) !important;
    }

    /* Illustrative dashboard */

    .ewh-dashboard {
        padding: 23px;
        border: 1px solid #e1e9f5;
        border-radius: 23px;
        background: rgba(255, 255, 255, .96);
        box-shadow: 0 24px 70px rgba(34, 77, 135, .12);
    }

    .ewh-dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
    }

    .ewh-dashboard-title {
        font-size: 17px;
        font-weight: 850;
    }

    .ewh-dashboard-label {
        padding: 7px 10px;
        border-radius: 7px;
        background: #eaf2ff;
        color: var(--ewh-primary);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .ewh-metric-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 18px;
    }

    .ewh-metric {
        padding: 17px;
        border: 1px solid var(--ewh-border);
        border-radius: 13px;
        background: #fff;
    }

    .ewh-metric-icon {
        display: flex;
        width: 39px;
        height: 39px;
        align-items: center;
        justify-content: center;
        margin-bottom: 13px;
        border-radius: 10px;
        background: #eaf2ff;
        color: var(--ewh-primary);
        font-size: 17px;
    }

    .ewh-metric:nth-child(2) .ewh-metric-icon {
        background: #e7f9ef;
        color: #15864c;
    }

    .ewh-metric:nth-child(3) .ewh-metric-icon {
        background: #fff2dd;
        color: #b9750c;
    }

    .ewh-metric:nth-child(4) .ewh-metric-icon {
        background: #f0eaff;
        color: #8155d8;
    }

    .ewh-metric strong {
        display: block;
        margin-bottom: 5px;
        color: var(--ewh-dark);
        font-size: 22px;
        font-weight: 850;
    }

    .ewh-metric span {
        color: var(--ewh-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .ewh-record-panel {
        padding: 17px;
        border: 1px solid var(--ewh-border);
        border-radius: 13px;
        background: #fff;
    }

    .ewh-record-title {
        margin-bottom: 14px;
        font-size: 14px;
        font-weight: 850;
    }

    .ewh-record {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px 0;
        border-bottom: 1px solid #edf1f6;
    }

    .ewh-record:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .ewh-record-icon {
        display: flex;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #eaf2ff;
        color: var(--ewh-primary);
        font-size: 13px;
    }

    .ewh-record-info {
        flex: 1;
        min-width: 0;
    }

    .ewh-record-info strong {
        display: block;
        margin-bottom: 4px;
        font-size: 12px;
    }

    .ewh-record-info small {
        color: var(--ewh-muted);
        font-size: 11px;
    }

    .ewh-record-status {
        padding: 6px 8px;
        border-radius: 6px;
        background: #e7f9ef;
        color: #15864c;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .ewh-record-status.review {
        background: #fff2dd;
        color: #a7670b;
    }

    /* Introduction */

    .ewh-intro-grid {
        display: grid;
        grid-template-columns: .85fr 1.15fr;
        align-items: start;
        gap: 52px;
    }

    .ewh-intro-card {
        padding: 30px;
        border: 1px solid #dce8fb;
        border-radius: 18px;
        background: linear-gradient(145deg, #edf4ff, #fff);
    }

    .ewh-intro-icon {
        display: flex;
        width: 56px;
        height: 56px;
        align-items: center;
        justify-content: center;
        margin-bottom: 21px;
        border-radius: 15px;
        background: var(--ewh-primary);
        color: #fff;
        font-size: 23px;
    }

    .ewh-intro-card h3 {
        margin: 0 0 13px;
        font-size: 23px;
        font-weight: 850;
        line-height: 1.4;
    }

    .ewh-intro-card p,
    .ewh-intro-content p {
        color: var(--ewh-muted);
        font-size: 15px;
        line-height: 1.9;
    }

    .ewh-intro-content p:first-child {
        margin-top: 0;
    }

    .ewh-check-list {
        display: grid;
        gap: 14px;
        margin: 22px 0 0;
        padding: 0;
        list-style: none;
    }

    .ewh-check-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #43546b;
        font-size: 14px;
        line-height: 1.8;
    }

    .ewh-check-list i {
        margin-top: 5px;
        color: #15864c;
    }

    /* Benefits */

    .ewh-benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .ewh-benefit-card {
        height: 100%;
        padding: 27px;
        border: 1px solid var(--ewh-border);
        border-radius: 16px;
        background: #fff;
        transition: transform .25s ease, box-shadow .25s ease,
                    border-color .25s ease;
    }

    .ewh-benefit-card:hover {
        transform: translateY(-5px);
        border-color: #c8dcff;
        box-shadow: 0 15px 35px rgba(34, 77, 135, .08);
    }

    .ewh-benefit-icon {
        display: flex;
        width: 52px;
        height: 52px;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        border-radius: 14px;
        background: #eaf2ff;
        color: var(--ewh-primary);
        font-size: 21px;
    }

    .ewh-benefit-card:nth-child(3n + 2) .ewh-benefit-icon {
        background: #e7f9ef;
        color: #15864c;
    }

    .ewh-benefit-card:nth-child(3n) .ewh-benefit-icon {
        background: #fff2dd;
        color: #b9750c;
    }

    .ewh-benefit-card h3 {
        margin: 0 0 12px;
        font-size: 19px;
        font-weight: 850;
        line-height: 1.5;
    }

    .ewh-benefit-card p {
        margin: 0;
        color: var(--ewh-muted);
        font-size: 14px;
        line-height: 1.85;
    }

    /* Process */

    .ewh-steps-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
    }

    .ewh-step {
        padding: 23px 18px;
        border: 1px solid var(--ewh-border);
        border-radius: 14px;
        background: #fff;
    }

    .ewh-step-number {
        display: flex;
        width: 43px;
        height: 43px;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        border-radius: 12px;
        background: var(--ewh-primary);
        color: #fff;
        font-size: 15px;
        font-weight: 850;
    }

    .ewh-step h3 {
        margin: 0 0 10px;
        font-size: 16px;
        font-weight: 850;
        line-height: 1.5;
    }

    .ewh-step p {
        margin: 0;
        color: var(--ewh-muted);
        font-size: 13px;
        line-height: 1.85;
    }

    .ewh-note {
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

    /* Industries */

    .ewh-audience-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .ewh-audience-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 19px;
        border: 1px solid var(--ewh-border);
        border-radius: 12px;
        background: #fff;
        color: var(--ewh-dark);
        font-size: 14px;
        font-weight: 750;
        line-height: 1.6;
    }

    .ewh-audience-item i {
        flex-shrink: 0;
        color: var(--ewh-primary);
        font-size: 18px;
    }

    /* Why AttenZ */

    .ewh-why-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 26px;
    }

    .ewh-why-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .ewh-why-icon {
        display: flex;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf2ff;
        color: var(--ewh-primary);
        font-size: 17px;
    }

    .ewh-why-item h3 {
        margin: 1px 0 8px;
        font-size: 17px;
        font-weight: 850;
        line-height: 1.5;
    }

    .ewh-why-item p {
        margin: 0;
        color: var(--ewh-muted);
        font-size: 14px;
        line-height: 1.85;
    }

    /* FAQs */

    .ewh-faq-list {
        max-width: 900px;
        margin: 0 auto;
    }

    .ewh-faq-item {
        margin-bottom: 14px;
        padding: 22px 24px;
        border: 1px solid var(--ewh-border);
        border-radius: 12px;
        background: #fff;
    }

    .ewh-faq-item h3 {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0 0 11px;
        font-size: 17px;
        font-weight: 850;
        line-height: 1.6;
    }

    .ewh-faq-item h3 i {
        margin-top: 5px;
        color: var(--ewh-primary);
    }

    .ewh-faq-item p {
        margin: 0 0 0 29px;
        color: var(--ewh-muted);
        font-size: 14px;
        line-height: 1.9;
    }

    /* CTA */

    .ewh-cta {
        padding: 76px 0;
        background: linear-gradient(120deg, #1257bd, #1769e0 65%, #3987f5);
        color: #fff;
    }

    .ewh-cta-content {
        max-width: 810px;
        margin: 0 auto;
        text-align: center;
    }

    .ewh-cta h2 {
        margin: 0 0 18px;
        color: #fff;
        font-size: clamp(28px, 4vw, 42px);
        font-weight: 850;
        line-height: 1.3;
    }

    .ewh-cta p {
        margin: 0 auto 27px;
        color: rgba(255, 255, 255, .91);
        font-size: 16px;
        line-height: 1.9;
    }

    .ewh-cta .ewh-btn {
        border-color: #fff;
        background: #fff;
        color: var(--ewh-primary) !important;
    }

    .ewh-cta .ewh-btn:hover {
        background: #eaf2ff;
    }

    .ewh-contact-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px 26px;
        margin-top: 30px;
    }

    .ewh-contact-row a {
        color: #fff !important;
        font-size: 14px;
        text-decoration: none !important;
    }

    .ewh-contact-row a:hover {
        text-decoration: underline !important;
    }

    .ewh-cta-tagline {
        margin-top: 30px !important;
        font-size: 13px !important;
        font-weight: 750;
    }

    @media (max-width: 991px) {
        .ewh-hero-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .ewh-hero-content {
            max-width: 720px;
        }

        .ewh-dashboard {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }

        .ewh-intro-grid {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .ewh-benefit-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ewh-steps-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .ewh-audience-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ewh-why-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .ewh-section {
            padding: 58px 0;
        }

        .ewh-hero {
            padding: 60px 0;
        }

        .ewh-container {
            padding: 0 17px;
        }

        .ewh-hero h1 {
            font-size: 35px;
            letter-spacing: -.7px;
        }

        .ewh-hero-copy {
            font-size: 15px;
        }

        .ewh-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .ewh-btn {
            width: 100%;
        }

        .ewh-dashboard {
            padding: 14px;
            border-radius: 17px;
        }

        .ewh-metric {
            padding: 13px;
        }

        .ewh-metric strong {
            font-size: 20px;
        }

        .ewh-benefit-grid,
        .ewh-steps-grid,
        .ewh-audience-grid,
        .ewh-why-grid {
            grid-template-columns: 1fr;
        }

        .ewh-benefit-card {
            padding: 23px;
        }

        .ewh-step {
            padding: 22px;
        }

        .ewh-faq-item {
            padding: 19px;
        }

        .ewh-faq-item h3 {
            font-size: 15px;
        }

        .ewh-faq-item p {
            margin-left: 0;
        }

        .ewh-cta {
            padding: 58px 0;
        }

        .ewh-contact-row {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
    }
</style>

<div class="ewh-page">

    {{-- Hero Section --}}
    <section class="ewh-hero">
        <div class="ewh-container">
            <div class="ewh-hero-grid">

                <div class="ewh-hero-content">
                    <span class="ewh-eyebrow">
                        Employee Working-Hours Management Software
                    </span>

                    <h1>
                        Manage Employee Working Hours More Efficiently
                        with <span>AttenZ</span>
                    </h1>

                    <p class="ewh-hero-copy">
                        Keeping track of employee working hours is an
                        important part of workforce management. Manual
                        calculations and scattered attendance records can
                        make it difficult for businesses to review working
                        time and maintain organized employee records.
                    </p>

                    <p class="ewh-hero-copy">
                        AttenZ helps organizations manage employee
                        attendance and review working-hours information
                        through a digital attendance management system.
                    </p>

                    <p class="ewh-hero-copy">
                        Whether you manage an office team, a growing
                        business, or a larger workforce, AttenZ can help
                        simplify your everyday attendance administration.
                    </p>

                    <p class="ewh-tagline">
                        Organize Working Hours. Review Attendance.
                        Simplify Workforce Management.
                    </p>

                    <div class="ewh-actions">
                        <a href="{{ route('landing.request-demo') }}"
                           class="ewh-btn">
                            <i class="fa-solid fa-calendar-check"></i>
                            Book a Demo
                        </a>

                        <a href="https://attenz.in/"
                           class="ewh-btn ewh-btn-outline">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            Explore AttenZ
                        </a>
                    </div>
                </div>

                {{-- Illustrative Working-Hours Dashboard --}}
                <div class="ewh-dashboard">

                    <div class="ewh-dashboard-header">
                        <div class="ewh-dashboard-title">
                            <i class="fa-solid fa-clock"
                               style="color:#1769e0;margin-right:8px;"></i>
                            Working Hours
                        </div>

                        <span class="ewh-dashboard-label">
                            Attendance Overview
                        </span>
                    </div>

                    <div class="ewh-metric-grid">

                        <div class="ewh-metric">
                            <div class="ewh-metric-icon">
                                <i class="fa-solid fa-right-to-bracket"></i>
                            </div>

                            <strong>01</strong>
                            <span>Punch-In Records</span>
                        </div>

                        <div class="ewh-metric">
                            <div class="ewh-metric-icon">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </div>

                            <strong>02</strong>
                            <span>Punch-Out Records</span>
                        </div>

                        <div class="ewh-metric">
                            <div class="ewh-metric-icon">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </div>

                            <strong>03</strong>
                            <span>Working-Time Review</span>
                        </div>

                        <div class="ewh-metric">
                            <div class="ewh-metric-icon">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>

                            <strong>04</strong>
                            <span>Attendance Records</span>
                        </div>

                    </div>

                    <div class="ewh-record-panel">
                        <div class="ewh-record-title">
                            Example Attendance Workflow
                        </div>

                        <div class="ewh-record">
                            <div class="ewh-record-icon">
                                <i class="fa-solid fa-fingerprint"></i>
                            </div>

                            <div class="ewh-record-info">
                                <strong>Employee Attendance</strong>
                                <small>Supported punch-in process</small>
                            </div>

                            <span class="ewh-record-status">
                                Recorded
                            </span>
                        </div>

                        <div class="ewh-record">
                            <div class="ewh-record-icon">
                                <i class="fa-solid fa-clock"></i>
                            </div>

                            <div class="ewh-record-info">
                                <strong>Working-Time Review</strong>
                                <small>Review available attendance data</small>
                            </div>

                            <span class="ewh-record-status review">
                                Review
                            </span>
                        </div>

                        <div class="ewh-record">
                            <div class="ewh-record-icon">
                                <i class="fa-solid fa-file-circle-check"></i>
                            </div>

                            <div class="ewh-record-info">
                                <strong>Attendance Verification</strong>
                                <small>Check records before use</small>
                            </div>

                            <span class="ewh-record-status">
                                Verify
                            </span>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- What Is Working-Hours Management --}}
    <section class="ewh-section">
        <div class="ewh-container">
            <div class="ewh-intro-grid">

                <div class="ewh-intro-card">
                    <div class="ewh-intro-icon">
                        <i class="fa-solid fa-business-time"></i>
                    </div>

                    <h3>
                        What Is Employee Working-Hours Management Software?
                    </h3>

                    <p>
                        It helps organizations review and manage the time
                        employees spend at work using attendance-related
                        information.
                    </p>
                </div>

                <div class="ewh-intro-content">
                    <span class="ewh-eyebrow">
                        Digital Working-Time Management
                    </span>

                    <p>
                        Employee working-hours management software can
                        support the review of punch-in and punch-out
                        records, working-time information, and
                        attendance-related discrepancies, depending on
                        the system's capabilities.
                    </p>

                    <p>
                        AttenZ combines attendance management with
                        working-hours tracking features to help businesses
                        organize their workforce information more
                        conveniently.
                    </p>

                    <ul class="ewh-check-list">
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Use recorded attendance information to
                                review employee working hours.
                            </span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Review available attendance records and
                                working-time information.
                            </span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Identify missing entries or inconsistencies
                                that require attention.
                            </span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Support routine HR administration using
                                organized attendance records.
                            </span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- Key Benefits --}}
    <section class="ewh-section ewh-section-light">
        <div class="ewh-container">

            <div class="ewh-heading">
                <span class="ewh-eyebrow">Key Benefits</span>

                <h2>
                    Key Benefits of AttenZ Working-Hours Management
                </h2>

                <p>
                    Make employee attendance information easier to review
                    and support a more organized approach to working-hours
                    administration.
                </p>
            </div>

            <div class="ewh-benefit-grid">

                <div class="ewh-benefit-card">
                    <div class="ewh-benefit-icon">
                        <i class="fa-solid fa-database"></i>
                    </div>

                    <h3>Digital Attendance Records</h3>

                    <p>
                        Use recorded attendance information as a basis
                        for reviewing employee working hours and
                        maintaining organized records.
                    </p>
                </div>

                <div class="ewh-benefit-card">
                    <div class="ewh-benefit-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <h3>Convenient Working-Time Review</h3>

                    <p>
                        Make it easier for authorized HR personnel and
                        managers to review available attendance and
                        working-hours information.
                    </p>
                </div>

                <div class="ewh-benefit-card">
                    <div class="ewh-benefit-icon">
                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                    </div>

                    <h3>Support for Attendance Monitoring</h3>

                    <p>
                        Review attendance records to help identify missing
                        entries or inconsistencies that may affect
                        working-hours calculations.
                    </p>
                </div>

                <div class="ewh-benefit-card">
                    <div class="ewh-benefit-icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>

                    <h3>Simplified HR Administration</h3>

                    <p>
                        Reduce the need to search through separate manual
                        registers and spreadsheets when reviewing employee
                        attendance information.
                    </p>
                </div>

                <div class="ewh-benefit-card">
                    <div class="ewh-benefit-icon">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>

                    <h3>Support for Payroll Workflows</h3>

                    <p>
                        Use verified working-hours and attendance
                        information to support relevant payroll
                        processes, subject to company rules and
                        applicable requirements.
                    </p>
                </div>

                <div class="ewh-benefit-card">
                    <div class="ewh-benefit-icon">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>

                    <h3>Better Workforce Visibility</h3>

                    <p>
                        Help managers and HR teams review available
                        attendance information when planning and managing
                        everyday workforce activities.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="ewh-section">
        <div class="ewh-container">

            <div class="ewh-heading">
                <span class="ewh-eyebrow">How It Works</span>

                <h2>
                    How Does Working-Hours Management Work with AttenZ?
                </h2>

                <p>
                    Follow an organized attendance workflow to review
                    employee working-time information and support routine
                    workforce administration.
                </p>
            </div>

            <div class="ewh-steps-grid">

                <div class="ewh-step">
                    <div class="ewh-step-number">01</div>

                    <h3>Record Employee Attendance</h3>

                    <p>
                        Employees record their attendance through the
                        supported AttenZ punch-in and punch-out process.
                    </p>
                </div>

                <div class="ewh-step">
                    <div class="ewh-step-number">02</div>

                    <h3>Maintain Attendance Information</h3>

                    <p>
                        The system maintains attendance records according
                        to its available features and configuration.
                    </p>
                </div>

                <div class="ewh-step">
                    <div class="ewh-step-number">03</div>

                    <h3>Review Working-Hours Information</h3>

                    <p>
                        Authorized users review available records to
                        understand employee attendance and working-time
                        information.
                    </p>
                </div>

                <div class="ewh-step">
                    <div class="ewh-step-number">04</div>

                    <h3>Resolve Attendance Discrepancies</h3>

                    <p>
                        Check missing punches or inconsistencies and
                        follow company procedures for corrections and
                        approvals.
                    </p>
                </div>

                <div class="ewh-step">
                    <div class="ewh-step-number">05</div>

                    <h3>Use Verified Records</h3>

                    <p>
                        Use reviewed information to support HR
                        administration and relevant payroll-related
                        workflows.
                    </p>
                </div>

            </div>

            <div class="ewh-note">
                <strong>Important:</strong>
                The exact calculation rules for breaks, overtime, shifts,
                late arrivals, and early departures should be confirmed
                with the AttenZ team before being described as supported
                features.
            </div>

        </div>
    </section>

    {{-- Who Can Benefit --}}
    <section class="ewh-section ewh-section-light">
        <div class="ewh-container">

            <div class="ewh-heading">
                <span class="ewh-eyebrow">Who Can Benefit?</span>

                <h2>
                    Who Can Benefit from Working-Hours Management?
                </h2>

                <p>
                    AttenZ working-hours management features may be useful
                    for businesses seeking more organized attendance
                    records and convenient workforce administration.
                </p>
            </div>

            <div class="ewh-audience-grid">

                <div class="ewh-audience-item">
                    <i class="fa-solid fa-building"></i>
                    <span>Small and Medium-Sized Businesses</span>
                </div>

                <div class="ewh-audience-item">
                    <i class="fa-solid fa-city"></i>
                    <span>Corporate Offices</span>
                </div>

                <div class="ewh-audience-item">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>HR and Administration Teams</span>
                </div>

                <div class="ewh-audience-item">
                    <i class="fa-solid fa-laptop-code"></i>
                    <span>IT and Technology Companies</span>
                </div>

                <div class="ewh-audience-item">
                    <i class="fa-solid fa-people-arrows-left-right"></i>
                    <span>Recruitment and Staffing Organizations</span>
                </div>

                <div class="ewh-audience-item">
                    <i class="fa-solid fa-business-time"></i>
                    <span>Businesses with Shift-Based Employees</span>
                </div>

                <div class="ewh-audience-item">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Organizations Reviewing Attendance Records</span>
                </div>

            </div>
        </div>
    </section>

    {{-- Why Choose AttenZ --}}
    <section class="ewh-section">
        <div class="ewh-container">

            <div class="ewh-heading">
                <span class="ewh-eyebrow">Why Choose AttenZ?</span>

                <h2>
                    A Practical Approach to Working-Hours Management
                </h2>

                <p>
                    Explore how digital attendance management can help
                    organize employee information and support everyday
                    workforce operations.
                </p>
            </div>

            <div class="ewh-why-grid">

                <div class="ewh-why-item">
                    <div class="ewh-why-icon">
                        <i class="fa-solid fa-laptop"></i>
                    </div>

                    <div>
                        <h3>Digital Attendance Management</h3>
                        <p>
                            Organize employee attendance information
                            through a digital system.
                        </p>
                    </div>
                </div>

                <div class="ewh-why-item">
                    <div class="ewh-why-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <div>
                        <h3>Working-Hours Tracking</h3>
                        <p>
                            Review available working-time records
                            according to the supported features.
                        </p>
                    </div>
                </div>

                <div class="ewh-why-item">
                    <div class="ewh-why-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <div>
                        <h3>Attendance History</h3>
                        <p>
                            Access available historical attendance
                            information for routine reviews.
                        </p>
                    </div>
                </div>

                <div class="ewh-why-item">
                    <div class="ewh-why-icon">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>

                    <div>
                        <h3>Payroll Workflow Support</h3>
                        <p>
                            Use verified records for relevant payroll
                            administration and review processes.
                        </p>
                    </div>
                </div>

                <div class="ewh-why-item">
                    <div class="ewh-why-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <div>
                        <h3>Easy-to-Use Approach</h3>
                        <p>
                            Simplify everyday attendance-related
                            processes with organized information.
                        </p>
                    </div>
                </div>

                <div class="ewh-why-item">
                    <div class="ewh-why-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <div>
                        <h3>Cost-Friendly Solution</h3>
                        <p>
                            Explore a practical option for your
                            workforce management needs.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Frequently Asked Questions --}}
    <section class="ewh-section ewh-section-light">
        <div class="ewh-container">

            <div class="ewh-heading">
                <span class="ewh-eyebrow">
                    Frequently Asked Questions
                </span>

                <h2>
                    Employee Working-Hours Management FAQs
                </h2>

                <p>
                    Find answers to common questions about working-hours
                    tracking and attendance management with AttenZ.
                </p>
            </div>

            <div class="ewh-faq-list">

                <div class="ewh-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        What is employee working-hours management software?
                    </h3>

                    <p>
                        It is software that helps organizations review
                        employee working time using attendance records
                        and other supported time-management information.
                    </p>
                </div>

                <div class="ewh-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does AttenZ support working-hours tracking?
                    </h3>

                    <p>
                        Yes, working-hours tracking is one of AttenZ's
                        stated features. The exact calculations and
                        available reports depend on the current product
                        configuration.
                    </p>
                </div>

                <div class="ewh-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can working-hours information help with payroll?
                    </h3>

                    <p>
                        Verified attendance and working-hours information
                        can support payroll workflows. Employers should
                        validate records and apply their own salary,
                        overtime, and attendance policies.
                    </p>
                </div>

                <div class="ewh-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can AttenZ calculate overtime automatically?
                    </h3>

                    <p>
                        Automatic overtime calculations should be
                        confirmed with the AttenZ team before relying
                        on this capability.
                    </p>
                </div>

                <div class="ewh-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can working-hours management help HR teams?
                    </h3>

                    <p>
                        Yes. Organized attendance information can help
                        HR teams review employee working time and
                        investigate discrepancies more conveniently.
                    </p>
                </div>

                <div class="ewh-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Is working-hours management useful for small businesses?
                    </h3>

                    <p>
                        Yes. It can help small businesses maintain more
                        organized attendance records and simplify routine
                        workforce administration.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="ewh-cta">
        <div class="ewh-container">
            <div class="ewh-cta-content">

                <span class="ewh-eyebrow"
                      style="color:#dceaff;">
                    Manage Working Hours More Efficiently
                </span>

                <h2>
                    Simplify Working-Hours Management with AttenZ
                </h2>

                <p>
                    Bring a more organized approach to employee attendance
                    and working-hours administration with AttenZ. Explore
                    how digital attendance records can help your business
                    manage its workforce more efficiently.
                </p>

                <a href="{{ route('landing.request-demo') }}"
                   class="ewh-btn">
                    <i class="fa-solid fa-calendar-check"></i>
                    Book Your AttenZ Demo Today
                </a>

                <div class="ewh-contact-row">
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

                <p class="ewh-cta-tagline">
                    AttenZ — Smart &amp; Simple Employee Attendance Management.
                </p>

            </div>
        </div>
    </section>

</div>

@endsection