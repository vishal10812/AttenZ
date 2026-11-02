@extends('layouts.frontend.app')

@section('title', 'Employee Attendance History & Reports Software | AttenZ')

@section('meta_description', 'Manage employee attendance history and digital records with AttenZ. Simplify attendance reviews, working-hours administration and payroll-related workflows.')

@section('content')

<style>
    .ahr-page {
        --ahr-primary: #2563eb;
        --ahr-primary-dark: #1d4ed8;
        --ahr-dark: #10213b;
        --ahr-text: #526176;
        --ahr-light: #f4f8ff;
        --ahr-border: #e3eaf4;
        color: var(--ahr-dark);
        overflow: hidden;
    }

    .ahr-page *,
    .ahr-page *::before,
    .ahr-page *::after {
        box-sizing: border-box;
    }

    .ahr-page a {
        text-decoration: none !important;
    }

    .ahr-container {
        width: 100%;
        max-width: 1180px;
        padding: 0 20px;
        margin: 0 auto;
    }

    .ahr-section {
        padding: 80px 0;
    }

    .ahr-light {
        background: var(--ahr-light);
    }

    .ahr-heading {
        max-width: 760px;
        text-align: center;
        margin: 0 auto 44px;
    }

    .ahr-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 30px;
        background: #eaf1ff;
        color: var(--ahr-primary);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .ahr-heading h2 {
        font-size: clamp(28px, 4vw, 40px);
        line-height: 1.25;
        font-weight: 800;
        margin: 0 0 15px;
        color: var(--ahr-dark);
    }

    .ahr-heading p {
        color: var(--ahr-text);
        font-size: 16px;
        line-height: 1.8;
        margin: 0;
    }

    /* Hero */
    .ahr-hero {
        padding: 88px 0;
        background:
            radial-gradient(circle at 85% 15%, rgba(96, 165, 250, .18), transparent 28%),
            linear-gradient(135deg, #f4f8ff 0%, #ffffff 55%, #edf4ff 100%);
    }

    .ahr-hero-grid {
        display: grid;
        grid-template-columns: 1.08fr .92fr;
        gap: 55px;
        align-items: center;
    }

    .ahr-hero-content h1 {
        font-size: clamp(34px, 4.5vw, 54px);
        line-height: 1.16;
        font-weight: 850;
        letter-spacing: -1px;
        color: var(--ahr-dark);
        margin: 0 0 22px;
    }

    .ahr-hero-content h1 span {
        color: var(--ahr-primary);
    }

    .ahr-hero-content > p {
        color: var(--ahr-text);
        font-size: 17px;
        line-height: 1.85;
        margin: 0 0 17px;
    }

    .ahr-hero-highlight {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 24px 0 29px;
        font-size: 15px;
        line-height: 1.75;
        font-weight: 650;
    }

    .ahr-hero-highlight i {
        color: var(--ahr-primary);
        margin-top: 5px;
    }

    .ahr-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
    }

    .ahr-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 51px;
        padding: 14px 23px;
        border-radius: 10px;
        border: 1px solid transparent;
        font-size: 15px;
        font-weight: 700;
        transition: all .25s ease;
    }

    .ahr-btn-primary {
        color: #fff !important;
        background: var(--ahr-primary);
        box-shadow: 0 8px 20px rgba(37, 99, 235, .18);
    }

    .ahr-btn-primary:hover {
        color: #fff !important;
        background: var(--ahr-primary-dark);
        transform: translateY(-2px);
    }

    .ahr-btn-outline {
        color: var(--ahr-primary) !important;
        background: #fff;
        border-color: #cbdaf7;
    }

    .ahr-btn-outline:hover {
        color: var(--ahr-primary-dark) !important;
        border-color: var(--ahr-primary);
        background: #f5f8ff;
        transform: translateY(-2px);
    }

    /* Hero illustration */
    .ahr-visual {
        min-height: 380px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ahr-dashboard {
        width: 100%;
        max-width: 460px;
        padding: 26px;
        border: 1px solid #dce7f7;
        border-radius: 25px;
        background: #fff;
        box-shadow: 0 24px 65px rgba(31, 73, 130, .13);
        position: relative;
    }

    .ahr-dashboard-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 20px;
        border-bottom: 1px solid #edf1f7;
    }

    .ahr-dashboard-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ahr-dashboard-logo {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #fff;
        background: var(--ahr-primary);
        font-size: 18px;
    }

    .ahr-dashboard-title strong {
        display: block;
        font-size: 14px;
        color: var(--ahr-dark);
    }

    .ahr-dashboard-title small {
        display: block;
        margin-top: 4px;
        font-size: 11px;
        color: #7b8aa1;
    }

    .ahr-dashboard-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 9px;
        background: #eafaf1;
        border-radius: 20px;
        color: #168451;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ahr-report-title {
        font-size: 15px;
        font-weight: 750;
        margin: 22px 0 15px;
    }

    .ahr-report-row {
        display: grid;
        grid-template-columns: 1fr auto;
        align-items: center;
        gap: 12px;
        padding: 15px 0;
        border-bottom: 1px solid #edf1f7;
    }

    .ahr-report-person {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .ahr-avatar {
        flex: 0 0 37px;
        width: 37px;
        height: 37px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--ahr-primary);
        background: #eaf1ff;
        font-size: 13px;
    }

    .ahr-report-person strong {
        display: block;
        font-size: 12px;
        color: var(--ahr-dark);
    }

    .ahr-report-person small {
        display: block;
        margin-top: 4px;
        font-size: 10px;
        color: #7b8aa1;
    }

    .ahr-report-time {
        font-size: 11px;
        font-weight: 700;
        color: #168451;
        white-space: nowrap;
    }

    .ahr-dashboard-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-top: 19px;
        color: #687990;
        font-size: 11px;
    }

    .ahr-dashboard-footer i {
        color: var(--ahr-primary);
        margin-right: 5px;
    }

    /* Definition */
    .ahr-definition-grid {
        display: grid;
        grid-template-columns: .9fr 1.1fr;
        gap: 55px;
        align-items: center;
    }

    .ahr-definition-visual {
        min-height: 330px;
        padding: 30px;
        background: linear-gradient(145deg, #e5efff, #f7faff);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ahr-definition-icon {
        width: 215px;
        height: 215px;
        border-radius: 30px;
        background: rgba(37, 99, 235, .08);
        border: 1px solid #bfd3fb;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .ahr-definition-icon i {
        width: 120px;
        height: 120px;
        border-radius: 25px;
        background: var(--ahr-primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 53px;
        box-shadow: 0 16px 35px rgba(37, 99, 235, .25);
    }

    .ahr-definition-content h2 {
        font-size: clamp(27px, 3.4vw, 38px);
        line-height: 1.25;
        font-weight: 800;
        margin: 0 0 20px;
    }

    .ahr-definition-content p {
        color: var(--ahr-text);
        font-size: 15px;
        line-height: 1.9;
        margin: 0 0 15px;
    }

    .ahr-check-list {
        list-style: none;
        padding: 0;
        margin: 23px 0 0;
    }

    .ahr-check-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
        font-size: 14px;
        line-height: 1.7;
    }

    .ahr-check-list i {
        color: #16a36a;
        margin-top: 4px;
    }

    /* Benefits */
    .ahr-benefits-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .ahr-benefit-card {
        height: 100%;
        padding: 29px 25px;
        border: 1px solid var(--ahr-border);
        background: #fff;
        border-radius: 17px;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .ahr-benefit-card:hover {
        transform: translateY(-5px);
        border-color: #bfd3fb;
        box-shadow: 0 16px 35px rgba(30, 64, 120, .08);
    }

    .ahr-icon-box {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1ff;
        color: var(--ahr-primary);
        border-radius: 15px;
        font-size: 23px;
        margin-bottom: 21px;
    }

    .ahr-benefit-card h3 {
        color: var(--ahr-dark);
        font-size: 19px;
        font-weight: 750;
        line-height: 1.4;
        margin: 0 0 12px;
    }

    .ahr-benefit-card p {
        color: var(--ahr-text);
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    /* Steps */
    .ahr-steps-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .ahr-step-card {
        padding: 27px 23px;
        background: #fff;
        border: 1px solid var(--ahr-border);
        border-radius: 16px;
        height: 100%;
    }

    .ahr-step-number {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: var(--ahr-primary);
        color: #fff;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 21px;
    }

    .ahr-step-card h3 {
        font-size: 17px;
        line-height: 1.45;
        font-weight: 750;
        margin: 0 0 12px;
    }

    .ahr-step-card p {
        color: var(--ahr-text);
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    .ahr-step-note {
        max-width: 850px;
        margin: 25px auto 0;
        padding: 16px 20px;
        border: 1px solid #d8e6ff;
        border-radius: 12px;
        background: #f5f8ff;
        color: #415676;
        font-size: 13px;
        line-height: 1.8;
    }

    .ahr-step-note i {
        color: var(--ahr-primary);
        margin-right: 7px;
    }

    /* Audience */
    .ahr-audience-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
    }

    .ahr-audience-item {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 82px;
        padding: 19px;
        background: #fff;
        border: 1px solid var(--ahr-border);
        border-radius: 13px;
    }

    .ahr-audience-item i {
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #eaf1ff;
        color: var(--ahr-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .ahr-audience-item span {
        color: var(--ahr-dark);
        font-size: 14px;
        line-height: 1.5;
        font-weight: 650;
    }

    /* Why choose */
    .ahr-why-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .ahr-why-item {
        display: flex;
        align-items: flex-start;
        gap: 17px;
        padding: 24px;
        background: #fff;
        border: 1px solid var(--ahr-border);
        border-radius: 15px;
    }

    .ahr-why-item > i {
        flex: 0 0 45px;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1ff;
        color: var(--ahr-primary);
        border-radius: 12px;
        font-size: 19px;
    }

    .ahr-why-item h3 {
        font-size: 17px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .ahr-why-item p {
        color: var(--ahr-text);
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    /* FAQ */
    .ahr-faq-list {
        max-width: 900px;
        margin: 0 auto;
    }

    .ahr-faq-item {
        padding: 23px 25px;
        background: #fff;
        border: 1px solid var(--ahr-border);
        border-radius: 14px;
        margin-bottom: 14px;
    }

    .ahr-faq-item h3 {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: var(--ahr-dark);
        font-size: 17px;
        line-height: 1.5;
        font-weight: 750;
        margin: 0 0 10px;
    }

    .ahr-faq-item h3 i {
        color: var(--ahr-primary);
        margin-top: 4px;
    }

    .ahr-faq-item p {
        padding-left: 29px;
        color: var(--ahr-text);
        font-size: 14px;
        line-height: 1.85;
        margin: 0;
    }

    /* CTA */
    .ahr-cta-wrap {
        padding: 0 0 80px;
    }

    .ahr-cta {
        position: relative;
        overflow: hidden;
        padding: 58px 35px;
        border-radius: 25px;
        text-align: center;
        color: #fff;
        background: linear-gradient(125deg, #1745a5 0%, #2563eb 60%, #4088fa 100%);
    }

    .ahr-cta::before,
    .ahr-cta::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        pointer-events: none;
    }

    .ahr-cta::before {
        width: 300px;
        height: 300px;
        top: -180px;
        left: -80px;
    }

    .ahr-cta::after {
        width: 350px;
        height: 350px;
        bottom: -240px;
        right: -50px;
    }

    .ahr-cta-content {
        position: relative;
        z-index: 1;
        max-width: 780px;
        margin: 0 auto;
    }

    .ahr-cta h2 {
        color: #fff;
        font-size: clamp(28px, 4vw, 40px);
        line-height: 1.25;
        font-weight: 800;
        margin: 0 0 17px;
    }

    .ahr-cta p {
        color: rgba(255,255,255,.88);
        font-size: 16px;
        line-height: 1.85;
        margin: 0 auto 27px;
    }

    .ahr-cta .ahr-btn-primary {
        color: var(--ahr-primary) !important;
        background: #fff;
        box-shadow: none;
    }

    .ahr-cta .ahr-btn-primary:hover {
        color: var(--ahr-primary-dark) !important;
        background: #eef4ff;
    }

    .ahr-contact {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 17px 27px;
        margin-top: 27px;
        font-size: 14px;
    }

    .ahr-contact a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #fff !important;
        opacity: .95;
    }

    .ahr-contact a:hover {
        opacity: 1;
    }

    .ahr-tagline {
        margin-top: 26px;
        font-size: 13px;
        letter-spacing: .3px;
        color: rgba(255,255,255,.85);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .ahr-section {
            padding: 65px 0;
        }

        .ahr-hero {
            padding: 65px 0;
        }

        .ahr-hero-grid,
        .ahr-definition-grid {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .ahr-hero-content {
            text-align: center;
        }

        .ahr-hero-highlight {
            justify-content: center;
            text-align: left;
        }

        .ahr-actions {
            justify-content: center;
        }

        .ahr-visual {
            min-height: 340px;
        }

        .ahr-benefits-grid,
        .ahr-audience-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ahr-steps-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575px) {
        .ahr-container {
            padding: 0 16px;
        }

        .ahr-section {
            padding: 52px 0;
        }

        .ahr-hero {
            padding: 48px 0;
        }

        .ahr-hero-content h1 {
            font-size: 34px;
            letter-spacing: -.6px;
        }

        .ahr-hero-content > p {
            font-size: 15px;
        }

        .ahr-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .ahr-btn {
            width: 100%;
        }

        .ahr-dashboard {
            padding: 18px;
            border-radius: 19px;
        }

        .ahr-visual {
            min-height: 300px;
        }

        .ahr-dashboard-status {
            font-size: 9px;
            padding: 6px 7px;
        }

        .ahr-dashboard-title strong {
            font-size: 12px;
        }

        .ahr-dashboard-title small {
            font-size: 10px;
        }

        .ahr-benefits-grid,
        .ahr-steps-grid,
        .ahr-audience-grid,
        .ahr-why-grid {
            grid-template-columns: 1fr;
        }

        .ahr-heading {
            margin-bottom: 30px;
        }

        .ahr-heading h2,
        .ahr-definition-content h2 {
            font-size: 29px;
        }

        .ahr-benefit-card {
            padding: 25px 22px;
        }

        .ahr-definition-visual {
            min-height: 250px;
            padding: 20px;
        }

        .ahr-definition-icon {
            width: 180px;
            height: 180px;
        }

        .ahr-definition-icon i {
            width: 100px;
            height: 100px;
            font-size: 43px;
        }

        .ahr-faq-item {
            padding: 20px 17px;
        }

        .ahr-faq-item h3 {
            font-size: 15px;
        }

        .ahr-faq-item p {
            padding-left: 0;
            font-size: 13px;
        }

        .ahr-cta-wrap {
            padding-bottom: 50px;
        }

        .ahr-cta {
            padding: 42px 20px;
            border-radius: 19px;
        }

        .ahr-cta h2 {
            font-size: 29px;
        }

        .ahr-cta p {
            font-size: 14px;
        }

        .ahr-contact {
            flex-direction: column;
            align-items: center;
            gap: 13px;
        }
    }
</style>

<div class="ahr-page">

    {{-- Hero Section --}}
    <section class="ahr-hero">
        <div class="ahr-container">
            <div class="ahr-hero-grid">

                <div class="ahr-hero-content">
                    <div class="ahr-eyebrow">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Digital Attendance Records
                    </div>

                    <h1>
                        Employee Attendance <span>History &amp; Reports Software</span>
                    </h1>

                    <p>
                        Keep employee attendance records organized with AttenZ.
                        Review available attendance history, support routine HR
                        administration and make everyday workforce record management
                        more convenient.
                    </p>

                    <div class="ahr-hero-highlight">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>
                            Organize attendance records. Review attendance history.
                            Simplify HR management.
                        </span>
                    </div>

                    <div class="ahr-actions">
                        <a href="{{ route('landing.request-demo') }}"
                           class="ahr-btn ahr-btn-primary">
                            Book a Demo
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="#ahr-benefits" class="ahr-btn ahr-btn-outline">
                            Explore AttenZ
                            <i class="fa-solid fa-angle-down"></i>
                        </a>
                    </div>
                </div>

                <div class="ahr-visual">
                    <div class="ahr-dashboard">

                        <div class="ahr-dashboard-top">
                            <div class="ahr-dashboard-title">
                                <div class="ahr-dashboard-logo">
                                    <i class="fa-solid fa-clipboard-list"></i>
                                </div>
                                <div>
                                    <strong>Attendance History</strong>
                                    <small>Employee attendance records</small>
                                </div>
                            </div>

                            <span class="ahr-dashboard-status">
                                <i class="fa-solid fa-circle-check"></i>
                                Records
                            </span>
                        </div>

                        <div class="ahr-report-title">
                            Attendance Overview
                        </div>

                        <div class="ahr-report-row">
                            <div class="ahr-report-person">
                                <div class="ahr-avatar">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <div>
                                    <strong>Employee Record</strong>
                                    <small>Attendance history</small>
                                </div>
                            </div>
                            <span class="ahr-report-time">Available</span>
                        </div>

                        <div class="ahr-report-row">
                            <div class="ahr-report-person">
                                <div class="ahr-avatar">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <div>
                                    <strong>Working Hours</strong>
                                    <small>Attendance review</small>
                                </div>
                            </div>
                            <span class="ahr-report-time">Review</span>
                        </div>

                        <div class="ahr-report-row">
                            <div class="ahr-report-person">
                                <div class="ahr-avatar">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </div>
                                <div>
                                    <strong>Payroll Workflow</strong>
                                    <small>Verified information</small>
                                </div>
                            </div>
                            <span class="ahr-report-time">Support</span>
                        </div>

                        <div class="ahr-dashboard-footer">
                            <span>
                                <i class="fa-solid fa-shield-halved"></i>
                                Authorized access
                            </span>
                            <span>
                                <i class="fa-solid fa-list-check"></i>
                                Digital records
                            </span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- What Is Attendance History Software --}}
    <section class="ahr-section">
        <div class="ahr-container">
            <div class="ahr-definition-grid">

                <div class="ahr-definition-visual">
                    <div class="ahr-definition-icon">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                </div>

                <div class="ahr-definition-content">
                    <div class="ahr-eyebrow">
                        <i class="fa-solid fa-circle-info"></i>
                        Understanding Attendance Reports
                    </div>

                    <h2>What Is Attendance History &amp; Reporting Software?</h2>

                    <p>
                        Attendance history and reporting software helps businesses
                        maintain and review employee attendance information over time.
                    </p>

                    <p>
                        Instead of relying entirely on manual registers, organizations
                        can use digital records to review attendance activities,
                        identify discrepancies and support routine HR administration.
                    </p>

                    <p>
                        AttenZ helps bring employee attendance information into a
                        digital workflow, making it easier for authorized users
                        to review the records available in the system.
                    </p>

                    <ul class="ahr-check-list">
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Maintain attendance information in a digital workflow.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Review available historical attendance records.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Support attendance-related HR and administrative processes.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- Key Benefits --}}
    <section class="ahr-section ahr-light" id="ahr-benefits">
        <div class="ahr-container">

            <div class="ahr-heading">
                <div class="ahr-eyebrow">
                    <i class="fa-solid fa-star"></i>
                    Key Benefits
                </div>

                <h2>Key Benefits of AttenZ Attendance History</h2>

                <p>
                    Make attendance administration more organized with digital
                    records and convenient access to available attendance information.
                </p>
            </div>

            <div class="ahr-benefits-grid">

                <div class="ahr-benefit-card">
                    <div class="ahr-icon-box">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <h3>Organized Employee Attendance Records</h3>
                    <p>
                        Keep employee attendance information organized within the
                        supported system, making routine record reviews more
                        convenient for HR teams and administrators.
                    </p>
                </div>

                <div class="ahr-benefit-card">
                    <div class="ahr-icon-box">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <h3>Easy Attendance History Review</h3>
                    <p>
                        Review available past attendance records when checking
                        employee attendance or addressing attendance-related questions.
                    </p>
                </div>

                <div class="ahr-benefit-card">
                    <div class="ahr-icon-box">
                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                    </div>
                    <h3>Support for Attendance Verification</h3>
                    <p>
                        Use recorded information to help investigate missing entries,
                        discrepancies or other attendance-related issues according
                        to company procedures.
                    </p>
                </div>

                <div class="ahr-benefit-card">
                    <div class="ahr-icon-box">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <h3>Better HR Administration</h3>
                    <p>
                        Reduce the effort involved in locating and reviewing
                        attendance information maintained across separate manual records.
                    </p>
                </div>

                <div class="ahr-benefit-card">
                    <div class="ahr-icon-box">
                        <i class="fa-solid fa-business-time"></i>
                    </div>
                    <h3>Support for Working-Hours Review</h3>
                    <p>
                        Use relevant recorded attendance information to support
                        employee working-hours reviews, subject to available
                        functionality and configured rules.
                    </p>
                </div>

                <div class="ahr-benefit-card">
                    <div class="ahr-icon-box">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <h3>Attendance Information for Payroll</h3>
                    <p>
                        Use verified attendance records to support payroll-related
                        administration. Records should be checked and approved
                        according to company policy before payroll processing.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="ahr-section">
        <div class="ahr-container">

            <div class="ahr-heading">
                <div class="ahr-eyebrow">
                    <i class="fa-solid fa-list-check"></i>
                    Simple Workflow
                </div>

                <h2>How Does AttenZ Attendance History Work?</h2>

                <p>
                    Follow a structured process to record, review and use employee
                    attendance information for everyday workforce administration.
                </p>
            </div>

            <div class="ahr-steps-grid">

                <div class="ahr-step-card">
                    <div class="ahr-step-number">01</div>
                    <h3>Record Employee Attendance</h3>
                    <p>
                        Employees record attendance using the supported AttenZ
                        attendance process.
                    </p>
                </div>

                <div class="ahr-step-card">
                    <div class="ahr-step-number">02</div>
                    <h3>Maintain Digital Records</h3>
                    <p>
                        Attendance activities are recorded in the system according
                        to available functionality and configuration.
                    </p>
                </div>

                <div class="ahr-step-card">
                    <div class="ahr-step-number">03</div>
                    <h3>Review Attendance History</h3>
                    <p>
                        Authorized users review available employee attendance
                        information when required.
                    </p>
                </div>

                <div class="ahr-step-card">
                    <div class="ahr-step-number">04</div>
                    <h3>Check Discrepancies</h3>
                    <p>
                        Investigate missing entries or inconsistencies and follow
                        the organization's correction and approval procedures.
                    </p>
                </div>

                <div class="ahr-step-card">
                    <div class="ahr-step-number">05</div>
                    <h3>Use Verified Information</h3>
                    <p>
                        Use reviewed attendance data to support HR administration,
                        working-hours review and relevant payroll workflows.
                    </p>
                </div>

            </div>

            <div class="ahr-step-note">
                <i class="fa-solid fa-circle-info"></i>
                Specific report formats, filters, exports and dashboard options
                should be confirmed against your current AttenZ version.
            </div>

        </div>
    </section>

    {{-- Who Can Benefit --}}
    <section class="ahr-section ahr-light">
        <div class="ahr-container">

            <div class="ahr-heading">
                <div class="ahr-eyebrow">
                    <i class="fa-solid fa-users"></i>
                    Designed for Teams
                </div>

                <h2>Who Can Benefit from Attendance History Management?</h2>

                <p>
                    Digital attendance history can support organizations that
                    need a more structured approach to maintaining and reviewing
                    employee attendance records.
                </p>
            </div>

            <div class="ahr-audience-grid">

                <div class="ahr-audience-item">
                    <i class="fa-solid fa-store"></i>
                    <span>Small and Medium-Sized Businesses</span>
                </div>

                <div class="ahr-audience-item">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>HR and Administration Departments</span>
                </div>

                <div class="ahr-audience-item">
                    <i class="fa-solid fa-building"></i>
                    <span>Corporate Offices</span>
                </div>

                <div class="ahr-audience-item">
                    <i class="fa-solid fa-computer"></i>
                    <span>IT and Technology Companies</span>
                </div>

                <div class="ahr-audience-item">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>Recruitment and Staffing Organizations</span>
                </div>

                <div class="ahr-audience-item">
                    <i class="fa-solid fa-people-group"></i>
                    <span>Businesses with Multiple Employees or Teams</span>
                </div>

            </div>

        </div>
    </section>

    {{-- Why Choose AttenZ --}}
    <section class="ahr-section">
        <div class="ahr-container">

            <div class="ahr-heading">
                <div class="ahr-eyebrow">
                    <i class="fa-solid fa-shield-halved"></i>
                    Why Choose AttenZ?
                </div>

                <h2>A More Organized Approach to Attendance Management</h2>

                <p>
                    AttenZ supports employee attendance administration with practical
                    digital features designed around everyday workforce requirements.
                </p>
            </div>

            <div class="ahr-why-grid">

                <div class="ahr-why-item">
                    <i class="fa-solid fa-database"></i>
                    <div>
                        <h3>Digital Records</h3>
                        <p>
                            Maintain attendance information within the supported
                            system and reduce dependence on scattered manual records.
                        </p>
                    </div>
                </div>

                <div class="ahr-why-item">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <div>
                        <h3>Convenient Attendance Reviews</h3>
                        <p>
                            Access available attendance history when needed to
                            support routine employee attendance checks.
                        </p>
                    </div>
                </div>

                <div class="ahr-why-item">
                    <i class="fa-solid fa-business-time"></i>
                    <div>
                        <h3>Working-Hours Management</h3>
                        <p>
                            Support attendance-related working-hours reviews
                            using relevant records and configured rules.
                        </p>
                    </div>
                </div>

                <div class="ahr-why-item">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    <div>
                        <h3>Payroll Workflow Support</h3>
                        <p>
                            Use verified attendance information for relevant
                            payroll processes, subject to company approval procedures.
                        </p>
                    </div>
                </div>

                <div class="ahr-why-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <h3>Additional Attendance Facilities</h3>
                        <p>
                            Explore supported features such as geo-fencing and
                            face recognition according to your configuration.
                        </p>
                    </div>
                </div>

                <div class="ahr-why-item">
                    <i class="fa-solid fa-wallet"></i>
                    <div>
                        <h3>Cost-Friendly Approach</h3>
                        <p>
                            Explore an attendance management solution suited
                            to your organization's operational needs and budget.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="ahr-section ahr-light">
        <div class="ahr-container">

            <div class="ahr-heading">
                <div class="ahr-eyebrow">
                    <i class="fa-solid fa-circle-question"></i>
                    Frequently Asked Questions
                </div>

                <h2>Attendance History &amp; Reports FAQs</h2>

                <p>
                    Find answers to common questions about employee attendance
                    history, digital records and reporting workflows.
                </p>
            </div>

            <div class="ahr-faq-list">

                <div class="ahr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        What is employee attendance history software?
                    </h3>
                    <p>
                        It is software that helps organizations maintain and
                        review employee attendance records over time.
                    </p>
                </div>

                <div class="ahr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can AttenZ maintain employee attendance history?
                    </h3>
                    <p>
                        AttenZ supports digital attendance management and
                        attendance history. The exact records and viewing
                        options depend on the current application functionality.
                    </p>
                </div>

                <div class="ahr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Why is attendance history important for HR teams?
                    </h3>
                    <p>
                        Attendance history helps HR teams review past attendance,
                        investigate discrepancies, maintain organized records
                        and support relevant workforce administration processes.
                    </p>
                </div>

                <div class="ahr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can attendance records help with payroll?
                    </h3>
                    <p>
                        Yes, verified attendance information can support
                        payroll-related workflows. Organizations should confirm
                        records and apply their own payroll rules before
                        processing salaries.
                    </p>
                </div>

                <div class="ahr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can managers review employee attendance records?
                    </h3>
                    <p>
                        Access depends on the roles, permissions and administrative
                        features configured within the AttenZ system.
                    </p>
                </div>

                <div class="ahr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does AttenZ provide downloadable attendance reports?
                    </h3>
                    <p>
                        Please confirm available report formats, export options
                        and reporting filters with the AttenZ team before relying
                        on a particular reporting capability.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="ahr-cta-wrap">
        <div class="ahr-container">
            <div class="ahr-cta">
                <div class="ahr-cta-content">

                    <div class="ahr-eyebrow">
                        <i class="fa-solid fa-clipboard-check"></i>
                        Organized Attendance Management
                    </div>

                    <h2>Manage Attendance Records More Efficiently with AttenZ</h2>

                    <p>
                        Make everyday attendance administration more organized
                        with digital attendance management and convenient access
                        to available attendance history. Discover how AttenZ can
                        support your organization's attendance and HR workflows.
                    </p>

                    <a href="{{ route('landing.request-demo') }}"
                       class="ahr-btn ahr-btn-primary">
                        Book Your AttenZ Demo Today
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <div class="ahr-contact">
                        <a href="https://attenz.in/"
                           target="_blank"
                           rel="noopener noreferrer">
                            <i class="fa-solid fa-globe"></i>
                            attenz.in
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

                    <div class="ahr-tagline">
                        AttenZ — Smart &amp; Simple Employee Attendance Management.
                    </div>

                </div>
            </div>
        </div>
    </section>

</div>

@endsection