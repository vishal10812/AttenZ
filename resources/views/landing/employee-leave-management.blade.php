@extends('layouts.frontend.app')

@section('title', 'Employee Leave Management Software | AttenZ')

@section('meta_description', 'Simplify employee leave requests and organize leave records with AttenZ leave management software. Explore a convenient digital solution for your business.')

@section('content')

<style>
    .elm-page {
        --elm-primary: #1769e0;
        --elm-primary-dark: #104eb0;
        --elm-dark: #15243a;
        --elm-muted: #64748b;
        --elm-light: #f4f8ff;
        --elm-border: #e5ebf3;
        color: var(--elm-dark);
        overflow: hidden;
    }

    .elm-page * {
        box-sizing: border-box;
    }

    .elm-container {
        width: 100%;
        max-width: 1160px;
        padding: 0 20px;
        margin: 0 auto;
    }

    .elm-section {
        padding: 80px 0;
    }

    .elm-section-light {
        background: var(--elm-light);
    }

    .elm-section-heading {
        max-width: 760px;
        margin: 0 auto 44px;
        text-align: center;
    }

    .elm-eyebrow {
        display: inline-block;
        margin-bottom: 14px;
        color: var(--elm-primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .elm-section-heading h2 {
        margin: 0 0 16px;
        color: var(--elm-dark);
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 800;
        line-height: 1.25;
    }

    .elm-section-heading p {
        margin: 0;
        color: var(--elm-muted);
        font-size: 16px;
        line-height: 1.8;
    }

    .elm-hero {
        position: relative;
        padding: 90px 0;
        background:
            radial-gradient(circle at 85% 15%, rgba(78, 143, 255, .16), transparent 30%),
            linear-gradient(135deg, #f5f9ff 0%, #ffffff 58%, #edf4ff 100%);
    }

    .elm-hero-grid {
        display: grid;
        grid-template-columns: 1.08fr .92fr;
        align-items: center;
        gap: 55px;
    }

    .elm-hero h1 {
        margin: 0 0 22px;
        color: var(--elm-dark);
        font-size: clamp(34px, 5vw, 54px);
        font-weight: 850;
        letter-spacing: -1.5px;
        line-height: 1.15;
    }

    .elm-hero h1 span {
        color: var(--elm-primary);
    }

    .elm-hero-copy {
        margin: 0 0 18px;
        color: #52637a;
        font-size: 17px;
        line-height: 1.85;
    }

    .elm-hero-tagline {
        margin: 22px 0 28px;
        color: var(--elm-dark);
        font-size: 16px;
        font-weight: 750;
        line-height: 1.7;
    }

    .elm-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
    }

    .elm-btn {
        display: inline-flex;
        min-height: 49px;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 22px;
        border: 2px solid var(--elm-primary);
        border-radius: 8px;
        background: var(--elm-primary);
        color: #fff !important;
        font-size: 14px;
        font-weight: 750;
        text-decoration: none !important;
        transition: background .2s ease, border-color .2s ease, transform .2s ease;
    }

    .elm-btn:hover {
        transform: translateY(-2px);
        border-color: var(--elm-primary-dark);
        background: var(--elm-primary-dark);
    }

    .elm-btn-outline {
        background: transparent;
        color: var(--elm-primary) !important;
    }

    .elm-btn-outline:hover {
        background: #e8f1ff;
        color: var(--elm-primary-dark) !important;
    }

    .elm-hero-visual {
        position: relative;
        padding: 22px;
        border: 1px solid #e2eaf7;
        border-radius: 24px;
        background: rgba(255, 255, 255, .9);
        box-shadow: 0 24px 70px rgba(34, 77, 135, .12);
    }

    .elm-dashboard-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 23px;
    }

    .elm-dashboard-title {
        font-size: 17px;
        font-weight: 800;
    }

    .elm-dashboard-label {
        padding: 7px 10px;
        border-radius: 7px;
        background: #eaf2ff;
        color: var(--elm-primary);
        font-size: 11px;
        font-weight: 800;
    }

    .elm-summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 18px;
    }

    .elm-summary-card {
        padding: 17px;
        border: 1px solid var(--elm-border);
        border-radius: 13px;
        background: #fff;
    }

    .elm-summary-icon {
        display: flex;
        width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        margin-bottom: 13px;
        border-radius: 10px;
        background: #eaf2ff;
        color: var(--elm-primary);
        font-size: 16px;
    }

    .elm-summary-card:nth-child(2) .elm-summary-icon {
        background: #e8f9ef;
        color: #169653;
    }

    .elm-summary-card:nth-child(3) .elm-summary-icon {
        background: #fff3df;
        color: #c47a12;
    }

    .elm-summary-card:nth-child(4) .elm-summary-icon {
        background: #f1eaff;
        color: #8455d9;
    }

    .elm-summary-number {
        display: block;
        margin-bottom: 5px;
        color: var(--elm-dark);
        font-size: 25px;
        font-weight: 850;
    }

    .elm-summary-text {
        color: var(--elm-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .elm-request-panel {
        padding: 17px;
        border: 1px solid var(--elm-border);
        border-radius: 13px;
        background: #fff;
    }

    .elm-request-heading {
        margin-bottom: 14px;
        font-size: 14px;
        font-weight: 800;
    }

    .elm-request-row {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 0;
        border-bottom: 1px solid #edf1f6;
    }

    .elm-request-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .elm-avatar {
        display: flex;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #eaf2ff;
        color: var(--elm-primary);
        font-size: 12px;
        font-weight: 800;
    }

    .elm-request-info {
        flex: 1;
        min-width: 0;
    }

    .elm-request-info strong {
        display: block;
        margin-bottom: 4px;
        font-size: 12px;
    }

    .elm-request-info small {
        color: var(--elm-muted);
        font-size: 11px;
    }

    .elm-status {
        padding: 6px 8px;
        border-radius: 6px;
        background: #fff3df;
        color: #a76809;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .elm-status-approved {
        background: #e8f9ef;
        color: #14834a;
    }

    .elm-intro-grid {
        display: grid;
        grid-template-columns: .85fr 1.15fr;
        align-items: start;
        gap: 55px;
    }

    .elm-intro-highlight {
        padding: 30px;
        border: 1px solid #dce8fb;
        border-radius: 18px;
        background: linear-gradient(145deg, #edf4ff, #fff);
    }

    .elm-intro-highlight-icon {
        display: flex;
        width: 56px;
        height: 56px;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
        border-radius: 15px;
        background: var(--elm-primary);
        color: #fff;
        font-size: 23px;
    }

    .elm-intro-highlight h3 {
        margin: 0 0 12px;
        font-size: 23px;
        font-weight: 800;
        line-height: 1.4;
    }

    .elm-intro-highlight p,
    .elm-intro-content p {
        color: var(--elm-muted);
        font-size: 15px;
        line-height: 1.9;
    }

    .elm-intro-content p:first-child {
        margin-top: 0;
    }

    .elm-check-list {
        display: grid;
        gap: 15px;
        margin: 23px 0 0;
        padding: 0;
        list-style: none;
    }

    .elm-check-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #43546b;
        font-size: 15px;
        line-height: 1.7;
    }

    .elm-check-list i {
        margin-top: 5px;
        color: #169653;
    }

    .elm-benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .elm-benefit-card {
        height: 100%;
        padding: 27px;
        border: 1px solid var(--elm-border);
        border-radius: 16px;
        background: #fff;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .elm-benefit-card:hover {
        transform: translateY(-5px);
        border-color: #c8dcff;
        box-shadow: 0 15px 35px rgba(34, 77, 135, .08);
    }

    .elm-benefit-icon {
        display: flex;
        width: 52px;
        height: 52px;
        align-items: center;
        justify-content: center;
        margin-bottom: 21px;
        border-radius: 14px;
        background: #eaf2ff;
        color: var(--elm-primary);
        font-size: 21px;
    }

    .elm-benefit-card:nth-child(3n + 2) .elm-benefit-icon {
        background: #e8f9ef;
        color: #169653;
    }

    .elm-benefit-card:nth-child(3n) .elm-benefit-icon {
        background: #fff3df;
        color: #c47a12;
    }

    .elm-benefit-card h3 {
        margin: 0 0 12px;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.45;
    }

    .elm-benefit-card p {
        margin: 0;
        color: var(--elm-muted);
        font-size: 14px;
        line-height: 1.85;
    }

    .elm-steps-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 16px;
    }

    .elm-step-card {
        position: relative;
        padding: 23px 18px;
        border: 1px solid var(--elm-border);
        border-radius: 14px;
        background: #fff;
    }

    .elm-step-number {
        display: flex;
        width: 43px;
        height: 43px;
        align-items: center;
        justify-content: center;
        margin-bottom: 19px;
        border-radius: 12px;
        background: var(--elm-primary);
        color: #fff;
        font-size: 15px;
        font-weight: 850;
    }

    .elm-step-card h3 {
        margin: 0 0 11px;
        font-size: 16px;
        font-weight: 800;
        line-height: 1.5;
    }

    .elm-step-card p {
        margin: 0;
        color: var(--elm-muted);
        font-size: 13px;
        line-height: 1.8;
    }

    .elm-note {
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

    .elm-audience-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .elm-audience-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 19px;
        border: 1px solid var(--elm-border);
        border-radius: 12px;
        background: #fff;
        color: var(--elm-dark);
        font-size: 14px;
        font-weight: 700;
        line-height: 1.5;
    }

    .elm-audience-item i {
        color: var(--elm-primary);
        font-size: 18px;
    }

    .elm-why-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
    }

    .elm-why-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .elm-why-icon {
        display: flex;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf2ff;
        color: var(--elm-primary);
        font-size: 17px;
    }

    .elm-why-item h3 {
        margin: 1px 0 8px;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.5;
    }

    .elm-why-item p {
        margin: 0;
        color: var(--elm-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .elm-faq-list {
        max-width: 900px;
        margin: 0 auto;
    }

    .elm-faq-item {
        margin-bottom: 14px;
        padding: 22px 24px;
        border: 1px solid var(--elm-border);
        border-radius: 12px;
        background: #fff;
    }

    .elm-faq-item h3 {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0 0 11px;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.6;
    }

    .elm-faq-item h3 i {
        margin-top: 5px;
        color: var(--elm-primary);
    }

    .elm-faq-item p {
        margin: 0 0 0 29px;
        color: var(--elm-muted);
        font-size: 14px;
        line-height: 1.9;
    }

    .elm-cta {
        padding: 76px 0;
        background: linear-gradient(120deg, #1257bd, #1769e0 65%, #3987f5);
        color: #fff;
    }

    .elm-cta-content {
        max-width: 800px;
        margin: 0 auto;
        text-align: center;
    }

    .elm-cta h2 {
        margin: 0 0 18px;
        color: #fff;
        font-size: clamp(28px, 4vw, 42px);
        font-weight: 850;
        line-height: 1.25;
    }

    .elm-cta p {
        margin: 0 auto 26px;
        color: rgba(255, 255, 255, .9);
        font-size: 16px;
        line-height: 1.9;
    }

    .elm-cta .elm-btn {
        border-color: #fff;
        background: #fff;
        color: var(--elm-primary) !important;
    }

    .elm-cta .elm-btn:hover {
        background: #eaf2ff;
    }

    .elm-contact-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px 27px;
        margin-top: 30px;
    }

    .elm-contact-row a {
        color: #fff !important;
        font-size: 14px;
        text-decoration: none !important;
    }

    .elm-contact-row a:hover {
        text-decoration: underline !important;
    }

    .elm-cta-tagline {
        margin-top: 30px !important;
        font-size: 13px !important;
        font-weight: 700;
        letter-spacing: .3px;
    }

    @media (max-width: 991px) {
        .elm-hero-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .elm-hero-content {
            max-width: 720px;
        }

        .elm-hero-visual {
            max-width: 600px;
            width: 100%;
            margin: 0 auto;
        }

        .elm-intro-grid {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .elm-benefit-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .elm-steps-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .elm-audience-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .elm-why-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .elm-section {
            padding: 58px 0;
        }

        .elm-hero {
            padding: 60px 0;
        }

        .elm-container {
            padding: 0 17px;
        }

        .elm-hero h1 {
            font-size: 35px;
            letter-spacing: -.8px;
        }

        .elm-hero-copy {
            font-size: 15px;
        }

        .elm-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .elm-btn {
            width: 100%;
        }

        .elm-hero-visual {
            padding: 14px;
            border-radius: 17px;
        }

        .elm-summary-card {
            padding: 13px;
        }

        .elm-summary-number {
            font-size: 22px;
        }

        .elm-benefit-grid,
        .elm-steps-grid,
        .elm-audience-grid,
        .elm-why-grid {
            grid-template-columns: 1fr;
        }

        .elm-benefit-card {
            padding: 23px;
        }

        .elm-step-card {
            padding: 22px;
        }

        .elm-faq-item {
            padding: 19px;
        }

        .elm-faq-item h3 {
            font-size: 15px;
        }

        .elm-faq-item p {
            margin-left: 0;
        }

        .elm-cta {
            padding: 58px 0;
        }

        .elm-contact-row {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
    }
</style>

<div class="elm-page">

    {{-- Hero Section --}}
    <section class="elm-hero">
        <div class="elm-container">
            <div class="elm-hero-grid">

                <div class="elm-hero-content">
                    <span class="elm-eyebrow">
                        Employee Leave Management Software
                    </span>

                    <h1>
                        Simplify Employee Leave Management with
                        <span>AttenZ</span>
                    </h1>

                    <p class="elm-hero-copy">
                        Managing employee leave requests through emails,
                        messages, or spreadsheets can make it difficult to
                        keep records organized. AttenZ helps businesses
                        simplify leave management by bringing supported
                        leave-related activities into a digital workflow.
                    </p>

                    <p class="elm-hero-copy">
                        Make leave administration more convenient for
                        employees, HR teams, and managers while keeping
                        attendance and leave information organized.
                    </p>

                    <p class="elm-hero-tagline">
                        Simplify Leave Requests. Organize Leave Records.
                        Manage Your Team Better.
                    </p>

                    <div class="elm-actions">
                        <a href="{{ route('landing.request-demo') }}"
                           class="elm-btn">
                            <i class="fa-solid fa-calendar-check"></i>
                            Book a Demo
                        </a>

                        <a href="https://attenz.in/"
                           class="elm-btn elm-btn-outline">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            Explore AttenZ
                        </a>
                    </div>
                </div>

                {{-- Illustrative Leave Dashboard --}}
                <div class="elm-hero-visual">
                    <div class="elm-dashboard-top">
                        <div class="elm-dashboard-title">
                            <i class="fa-solid fa-calendar-days"
                               style="color:#1769e0;margin-right:8px;"></i>
                            Leave Overview
                        </div>

                        <span class="elm-dashboard-label">
                            Leave Management
                        </span>
                    </div>

                    <div class="elm-summary-grid">
                        <div class="elm-summary-card">
                            <div class="elm-summary-icon">
                                <i class="fa-solid fa-file-circle-check"></i>
                            </div>
                            <span class="elm-summary-number">01</span>
                            <span class="elm-summary-text">
                                Leave Requests
                            </span>
                        </div>

                        <div class="elm-summary-card">
                            <div class="elm-summary-icon">
                                <i class="fa-solid fa-check-double"></i>
                            </div>
                            <span class="elm-summary-number">02</span>
                            <span class="elm-summary-text">
                                Request Review
                            </span>
                        </div>

                        <div class="elm-summary-card">
                            <div class="elm-summary-icon">
                                <i class="fa-solid fa-folder-open"></i>
                            </div>
                            <span class="elm-summary-number">03</span>
                            <span class="elm-summary-text">
                                Leave Records
                            </span>
                        </div>

                        <div class="elm-summary-card">
                            <div class="elm-summary-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <span class="elm-summary-number">04</span>
                            <span class="elm-summary-text">
                                Team Administration
                            </span>
                        </div>
                    </div>

                    <div class="elm-request-panel">
                        <div class="elm-request-heading">
                            Example Leave Workflow
                        </div>

                        <div class="elm-request-row">
                            <div class="elm-avatar">LR</div>
                            <div class="elm-request-info">
                                <strong>Leave Request Submitted</strong>
                                <small>Employee submits a request</small>
                            </div>
                            <span class="elm-status">Submitted</span>
                        </div>

                        <div class="elm-request-row">
                            <div class="elm-avatar">HR</div>
                            <div class="elm-request-info">
                                <strong>Request Review</strong>
                                <small>Authorized review as per policy</small>
                            </div>
                            <span class="elm-status">Review</span>
                        </div>

                        <div class="elm-request-row">
                            <div class="elm-avatar">OK</div>
                            <div class="elm-request-info">
                                <strong>Leave Decision Recorded</strong>
                                <small>Maintain relevant leave details</small>
                            </div>
                            <span class="elm-status elm-status-approved">
                                Recorded
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- What Is Leave Management --}}
    <section class="elm-section">
        <div class="elm-container">
            <div class="elm-intro-grid">

                <div class="elm-intro-highlight">
                    <div class="elm-intro-highlight-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <h3>
                        What Is Employee Leave Management Software?
                    </h3>

                    <p>
                        Employee leave management software helps
                        organizations manage leave requests and maintain
                        leave-related records digitally.
                    </p>
                </div>

                <div class="elm-intro-content">
                    <span class="elm-eyebrow">A Better Leave Workflow</span>

                    <p>
                        It can make routine leave administration easier by
                        providing a structured way to handle requests,
                        review leave information, and support the
                        organization's leave policies.
                    </p>

                    <p>
                        AttenZ includes a leave management facility to help
                        businesses organize employee leave administration
                        alongside their attendance management processes.
                    </p>

                    <ul class="elm-check-list">
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Organize supported leave activities digitally.
                            </span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Support a structured leave-request process.
                            </span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Keep available attendance and leave
                                information organized.
                            </span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Support routine HR and workforce
                                administration.
                            </span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- Key Benefits --}}
    <section class="elm-section elm-section-light">
        <div class="elm-container">

            <div class="elm-section-heading">
                <span class="elm-eyebrow">Key Benefits</span>

                <h2>
                    Key Benefits of AttenZ Leave Management
                </h2>

                <p>
                    Explore a more organized way to handle everyday
                    employee leave administration with AttenZ.
                </p>
            </div>

            <div class="elm-benefit-grid">

                <div class="elm-benefit-card">
                    <div class="elm-benefit-icon">
                        <i class="fa-solid fa-laptop-file"></i>
                    </div>

                    <h3>Digital Leave Management</h3>

                    <p>
                        Manage supported employee leave activities through
                        a digital system rather than relying entirely on
                        manual registers and spreadsheets.
                    </p>
                </div>

                <div class="elm-benefit-card">
                    <div class="elm-benefit-icon">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>

                    <h3>Simplified Leave Requests</h3>

                    <p>
                        Support a more organized process for employees to
                        submit leave requests using the available
                        application functionality.
                    </p>
                </div>

                <div class="elm-benefit-card">
                    <div class="elm-benefit-icon">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>

                    <h3>Convenient Leave Review</h3>

                    <p>
                        Help authorized managers or HR personnel review
                        leave requests and take action according to company
                        policy and assigned permissions.
                    </p>
                </div>

                <div class="elm-benefit-card">
                    <div class="elm-benefit-icon">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>

                    <h3>Organized Leave Records</h3>

                    <p>
                        Maintain available leave-related information in a
                        structured format to support routine HR
                        administration.
                    </p>
                </div>

                <div class="elm-benefit-card">
                    <div class="elm-benefit-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <h3>Attendance and Leave Coordination</h3>

                    <p>
                        Manage attendance and leave information within the
                        same workforce management environment, subject to
                        the available AttenZ features.
                    </p>
                </div>

                <div class="elm-benefit-card">
                    <div class="elm-benefit-icon">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>

                    <h3>Support for HR Administration</h3>

                    <p>
                        Reduce the administrative effort involved in
                        handling routine leave-related activities and
                        maintaining employee records.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="elm-section">
        <div class="elm-container">

            <div class="elm-section-heading">
                <span class="elm-eyebrow">How It Works</span>

                <h2>
                    How Does Leave Management Work with AttenZ?
                </h2>

                <p>
                    Follow a structured approach to leave administration
                    according to your organization's policies and the
                    features available in your AttenZ setup.
                </p>
            </div>

            <div class="elm-steps-grid">

                <div class="elm-step-card">
                    <div class="elm-step-number">01</div>

                    <h3>Configure Leave Policies</h3>

                    <p>
                        Establish your organization's leave rules and
                        procedures according to the available system
                        settings.
                    </p>
                </div>

                <div class="elm-step-card">
                    <div class="elm-step-number">02</div>

                    <h3>Submit a Leave Request</h3>

                    <p>
                        Employees use the supported process to submit
                        their leave requests.
                    </p>
                </div>

                <div class="elm-step-card">
                    <div class="elm-step-number">03</div>

                    <h3>Review the Request</h3>

                    <p>
                        Authorized managers or HR personnel review
                        requests according to organizational policy.
                    </p>
                </div>

                <div class="elm-step-card">
                    <div class="elm-step-number">04</div>

                    <h3>Record the Leave Decision</h3>

                    <p>
                        Maintain relevant leave information according to
                        the application's available functionality and
                        approval workflow.
                    </p>
                </div>

                <div class="elm-step-card">
                    <div class="elm-step-number">05</div>

                    <h3>Review Attendance Information</h3>

                    <p>
                        Use available attendance and leave records to
                        support workforce administration and resolve
                        discrepancies when necessary.
                    </p>
                </div>

            </div>

            <div class="elm-note">
                <strong>Important:</strong>
                The exact leave types, approval levels, leave balances,
                and policy configuration options should be confirmed
                against your current AttenZ version.
            </div>

        </div>
    </section>

    {{-- Who Can Benefit --}}
    <section class="elm-section elm-section-light">
        <div class="elm-container">

            <div class="elm-section-heading">
                <span class="elm-eyebrow">Who Can Benefit?</span>

                <h2>
                    Who Can Benefit from Leave Management Software?
                </h2>

                <p>
                    AttenZ leave management may be useful for organizations
                    looking to organize employee leave administration
                    alongside their workforce management processes.
                </p>
            </div>

            <div class="elm-audience-grid">

                <div class="elm-audience-item">
                    <i class="fa-solid fa-rocket"></i>
                    <span>Startups and Small Businesses</span>
                </div>

                <div class="elm-audience-item">
                    <i class="fa-solid fa-building"></i>
                    <span>Small and Medium-Sized Enterprises</span>
                </div>

                <div class="elm-audience-item">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>HR and Administration Teams</span>
                </div>

                <div class="elm-audience-item">
                    <i class="fa-solid fa-briefcase"></i>
                    <span>Corporate Offices</span>
                </div>

                <div class="elm-audience-item">
                    <i class="fa-solid fa-laptop-code"></i>
                    <span>IT and Technology Companies</span>
                </div>

                <div class="elm-audience-item">
                    <i class="fa-solid fa-people-arrows-left-right"></i>
                    <span>Recruitment and Staffing Organizations</span>
                </div>

                <div class="elm-audience-item">
                    <i class="fa-solid fa-people-group"></i>
                    <span>Businesses Managing Multiple Teams</span>
                </div>

                <div class="elm-audience-item">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Organizations Managing Employee Leave</span>
                </div>

            </div>
        </div>
    </section>

    {{-- Why Choose AttenZ --}}
    <section class="elm-section">
        <div class="elm-container">

            <div class="elm-section-heading">
                <span class="elm-eyebrow">Why Choose AttenZ?</span>

                <h2>
                    A Convenient Approach to Employee Leave Administration
                </h2>

                <p>
                    Explore a practical way to organize supported leave
                    activities and manage employee information within
                    your workforce management environment.
                </p>
            </div>

            <div class="elm-why-grid">

                <div class="elm-why-item">
                    <div class="elm-why-icon">
                        <i class="fa-solid fa-laptop"></i>
                    </div>

                    <div>
                        <h3>Digital Leave Administration</h3>
                        <p>
                            Organize supported leave activities in one
                            digital system.
                        </p>
                    </div>
                </div>

                <div class="elm-why-item">
                    <div class="elm-why-icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>

                    <div>
                        <h3>Convenient Request Handling</h3>
                        <p>
                            Support a structured leave-request process
                            based on available features.
                        </p>
                    </div>
                </div>

                <div class="elm-why-item">
                    <div class="elm-why-icon">
                        <i class="fa-solid fa-folder-tree"></i>
                    </div>

                    <div>
                        <h3>Organized Records</h3>
                        <p>
                            Maintain available leave-related information
                            digitally.
                        </p>
                    </div>
                </div>

                <div class="elm-why-item">
                    <div class="elm-why-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <div>
                        <h3>Attendance Coordination</h3>
                        <p>
                            Manage supported attendance and leave
                            processes within the same environment.
                        </p>
                    </div>
                </div>

                <div class="elm-why-item">
                    <div class="elm-why-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <div>
                        <h3>Cost-Friendly Solution</h3>
                        <p>
                            Explore a practical workforce management
                            solution for your business needs.
                        </p>
                    </div>
                </div>

                <div class="elm-why-item">
                    <div class="elm-why-icon">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>

                    <div>
                        <h3>Simple Employee Management</h3>
                        <p>
                            Help make routine HR and employee
                            administration more convenient.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- FAQs --}}
    <section class="elm-section elm-section-light">
        <div class="elm-container">

            <div class="elm-section-heading">
                <span class="elm-eyebrow">Frequently Asked Questions</span>

                <h2>
                    Employee Leave Management Software FAQs
                </h2>

                <p>
                    Find answers to common questions about employee leave
                    management and the leave management facility in AttenZ.
                </p>
            </div>

            <div class="elm-faq-list">

                <div class="elm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        What is employee leave management software?
                    </h3>

                    <p>
                        It is software that helps organizations manage
                        employee leave requests, review leave information,
                        and maintain leave-related records digitally.
                    </p>
                </div>

                <div class="elm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does AttenZ offer leave management?
                    </h3>

                    <p>
                        Yes, AttenZ includes a leave management facility.
                        Specific options depend on the current application
                        functionality and configuration.
                    </p>
                </div>

                <div class="elm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can employees submit leave requests through AttenZ?
                    </h3>

                    <p>
                        AttenZ supports leave management. Please confirm
                        the exact employee request process and available
                        options with the AttenZ team.
                    </p>
                </div>

                <div class="elm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can managers approve or reject leave requests?
                    </h3>

                    <p>
                        Approval workflows depend on the roles, permissions,
                        and features supported by the current AttenZ setup.
                    </p>
                </div>

                <div class="elm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can leave management work alongside attendance management?
                    </h3>

                    <p>
                        AttenZ offers both attendance management and leave
                        management facilities. Confirm the specific
                        integration and automatic attendance adjustments
                        available in your configuration.
                    </p>
                </div>

                <div class="elm-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Is leave management software useful for small businesses?
                    </h3>

                    <p>
                        Yes. Digital leave management can help small
                        businesses organize employee leave administration
                        and reduce reliance on manual records.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="elm-cta">
        <div class="elm-container">
            <div class="elm-cta-content">

                <span class="elm-eyebrow"
                      style="color:#dceaff;">
                    Manage Leave More Conveniently
                </span>

                <h2>
                    Make Leave Management Easier with AttenZ
                </h2>

                <p>
                    Spend less time managing scattered leave records and
                    explore a more organized approach to employee leave
                    administration. Discover how AttenZ can support your
                    attendance and leave management needs.
                </p>

                <a href="{{ route('landing.request-demo') }}"
                   class="elm-btn">
                    <i class="fa-solid fa-calendar-check"></i>
                    Book Your AttenZ Demo Today
                </a>

                <div class="elm-contact-row">
                    <a href="https://attenz.in/" target="_blank"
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

                <p class="elm-cta-tagline">
                    AttenZ — Smart &amp; Simple Employee Attendance Management.
                </p>

            </div>
        </div>
    </section>

</div>

@endsection