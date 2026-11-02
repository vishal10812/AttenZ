@extends('layouts.frontend.app')

@section('title', 'Employee Attendance Email Notifications | AttenZ')

@section('meta_description', 'Keep employees and HR teams informed with AttenZ email notifications. Explore digital attendance management, leave workflows, and convenient employee communication.')

@section('content')

<style>
    .ean-page {
        --ean-primary: #2563eb;
        --ean-primary-dark: #173fa6;
        --ean-text: #172033;
        --ean-muted: #64748b;
        --ean-light: #f5f8ff;
        --ean-border: #e2e8f0;
        color: var(--ean-text);
        overflow: hidden;
    }

    .ean-page * {
        box-sizing: border-box;
    }

    .ean-container {
        width: min(1140px, calc(100% - 40px));
        margin: 0 auto;
    }

    .ean-section {
        padding: 82px 0;
    }

    .ean-section-light {
        background: var(--ean-light);
    }

    .ean-heading {
        max-width: 760px;
        margin: 0 auto 42px;
        text-align: center;
    }

    .ean-eyebrow {
        display: inline-block;
        margin-bottom: 14px;
        color: var(--ean-primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .ean-heading h2,
    .ean-content h2 {
        margin: 0 0 16px;
        color: var(--ean-text);
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 800;
        line-height: 1.2;
    }

    .ean-heading p,
    .ean-content p {
        color: var(--ean-muted);
        font-size: 16px;
        line-height: 1.85;
    }

    .ean-hero {
        position: relative;
        padding: 92px 0 88px;
        background:
            radial-gradient(circle at 85% 15%, rgba(96, 165, 250, .2), transparent 28%),
            linear-gradient(135deg, #f5f8ff 0%, #edf4ff 55%, #ffffff 100%);
    }

    .ean-hero-grid {
        display: grid;
        grid-template-columns: 1.05fr .95fr;
        align-items: center;
        gap: 55px;
    }

    .ean-hero h1 {
        margin: 0 0 22px;
        color: #122044;
        font-size: clamp(36px, 5vw, 56px);
        font-weight: 850;
        line-height: 1.12;
        letter-spacing: -1.5px;
    }

    .ean-hero h1 span {
        color: var(--ean-primary);
    }

    .ean-hero-copy {
        margin: 0 0 25px;
        color: #56657d;
        font-size: 17px;
        line-height: 1.85;
    }

    .ean-tagline {
        margin-bottom: 28px;
        color: #243654;
        font-size: 15px;
        font-weight: 750;
        line-height: 1.8;
    }

    .ean-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
    }

    .ean-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 49px;
        padding: 13px 23px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 750;
        text-decoration: none !important;
        transition: all .2s ease;
    }

    .ean-btn-primary {
        background: var(--ean-primary);
        color: #fff !important;
        box-shadow: 0 8px 20px rgba(37, 99, 235, .18);
    }

    .ean-btn-primary:hover {
        background: var(--ean-primary-dark);
        transform: translateY(-2px);
    }

    .ean-btn-outline {
        border-color: #cbd5e1;
        background: #fff;
        color: #243654 !important;
    }

    .ean-btn-outline:hover {
        border-color: var(--ean-primary);
        color: var(--ean-primary) !important;
        transform: translateY(-2px);
    }

    .ean-visual {
        position: relative;
        padding: 25px;
        border: 1px solid rgba(203, 213, 225, .75);
        border-radius: 24px;
        background: rgba(255, 255, 255, .85);
        box-shadow: 0 25px 65px rgba(30, 64, 175, .11);
    }

    .ean-mail-window {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #fff;
    }

    .ean-window-top {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 15px 18px;
        border-bottom: 1px solid #edf0f5;
        background: #fbfcff;
    }

    .ean-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #cbd5e1;
    }

    .ean-window-title {
        margin-left: 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 650;
    }

    .ean-mail-content {
        padding: 25px;
    }

    .ean-mail-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 25px;
    }

    .ean-mail-icon {
        display: grid;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 12px;
        background: #e8efff;
        color: var(--ean-primary);
        font-size: 19px;
    }

    .ean-mail-brand strong {
        display: block;
        color: #172033;
        font-size: 17px;
    }

    .ean-mail-brand small {
        color: #94a3b8;
        font-size: 12px;
    }

    .ean-mail-content h3 {
        margin: 0 0 10px;
        color: #172033;
        font-size: 19px;
        line-height: 1.4;
    }

    .ean-mail-content p {
        margin: 0 0 18px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
    }

    .ean-mail-info {
        padding: 15px;
        border: 1px solid #dbeafe;
        border-radius: 10px;
        background: #f5f8ff;
    }

    .ean-mail-info span {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 11px;
    }

    .ean-mail-info strong {
        color: #1e40af;
        font-size: 13px;
    }

    .ean-mail-note {
        margin-top: 18px;
        padding-top: 15px;
        border-top: 1px solid #edf0f5;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.7;
    }

    .ean-floating-note {
        position: absolute;
        right: -14px;
        bottom: 32px;
        display: flex;
        align-items: center;
        gap: 10px;
        max-width: 210px;
        padding: 14px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .09);
    }

    .ean-floating-note i {
        color: #16a34a;
        font-size: 20px;
    }

    .ean-floating-note strong {
        display: block;
        font-size: 12px;
    }

    .ean-floating-note small {
        display: block;
        margin-top: 3px;
        color: var(--ean-muted);
        font-size: 10px;
    }

    .ean-intro-grid {
        display: grid;
        grid-template-columns: .85fr 1.15fr;
        gap: 55px;
        align-items: start;
    }

    .ean-intro-icon {
        display: grid;
        width: 76px;
        height: 76px;
        margin-bottom: 22px;
        place-items: center;
        border-radius: 20px;
        background: #e8efff;
        color: var(--ean-primary);
        font-size: 30px;
    }

    .ean-content p {
        margin: 0 0 15px;
    }

    .ean-benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .ean-benefit-card {
        height: 100%;
        padding: 28px 25px;
        border: 1px solid var(--ean-border);
        border-radius: 15px;
        background: #fff;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .ean-benefit-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 34px rgba(15, 23, 42, .07);
    }

    .ean-card-icon {
        display: grid;
        width: 51px;
        height: 51px;
        margin-bottom: 19px;
        place-items: center;
        border-radius: 13px;
        background: #edf3ff;
        color: var(--ean-primary);
        font-size: 21px;
    }

    .ean-benefit-card h3 {
        margin: 0 0 11px;
        color: #172033;
        font-size: 18px;
        font-weight: 750;
        line-height: 1.45;
    }

    .ean-benefit-card p {
        margin: 0;
        color: var(--ean-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .ean-steps {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 16px;
    }

    .ean-step {
        position: relative;
        padding: 23px 17px;
        border: 1px solid var(--ean-border);
        border-radius: 14px;
        background: #fff;
    }

    .ean-step-number {
        display: grid;
        width: 39px;
        height: 39px;
        margin-bottom: 17px;
        place-items: center;
        border-radius: 11px;
        background: var(--ean-primary);
        color: #fff;
        font-size: 14px;
        font-weight: 800;
    }

    .ean-step h3 {
        margin: 0 0 10px;
        color: #172033;
        font-size: 16px;
        line-height: 1.45;
    }

    .ean-step p {
        margin: 0;
        color: var(--ean-muted);
        font-size: 13px;
        line-height: 1.8;
    }

    .ean-disclaimer {
        max-width: 850px;
        margin: 28px auto 0;
        padding: 15px 18px;
        border-left: 3px solid #93c5fd;
        border-radius: 6px;
        background: #eff6ff;
        color: #475569;
        font-size: 13px;
        line-height: 1.8;
    }

    .ean-audience-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .ean-audience-item {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 74px;
        padding: 17px;
        border: 1px solid var(--ean-border);
        border-radius: 12px;
        background: #fff;
        color: #334155;
        font-size: 14px;
        font-weight: 650;
        line-height: 1.5;
    }

    .ean-audience-item i {
        color: var(--ean-primary);
        font-size: 19px;
    }

    .ean-why-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .ean-why-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .ean-check {
        display: grid;
        width: 33px;
        height: 33px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 50%;
        background: #e8efff;
        color: var(--ean-primary);
    }

    .ean-why-item h3 {
        margin: 2px 0 8px;
        color: #172033;
        font-size: 16px;
        line-height: 1.5;
    }

    .ean-why-item p {
        margin: 0;
        color: var(--ean-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .ean-faq-list {
        max-width: 900px;
        margin: 0 auto;
    }

    .ean-faq-item {
        margin-bottom: 14px;
        padding: 23px 25px;
        border: 1px solid var(--ean-border);
        border-radius: 12px;
        background: #fff;
    }

    .ean-faq-item h3 {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0 0 10px;
        color: #172033;
        font-size: 17px;
        font-weight: 750;
        line-height: 1.5;
    }

    .ean-faq-item h3 i {
        margin-top: 4px;
        color: var(--ean-primary);
    }

    .ean-faq-item p {
        margin: 0;
        padding-left: 28px;
        color: var(--ean-muted);
        font-size: 14px;
        line-height: 1.85;
    }

    .ean-cta {
        padding: 76px 0;
        background: linear-gradient(125deg, #173fa6, #2563eb);
        color: #fff;
    }

    .ean-cta-inner {
        display: grid;
        grid-template-columns: 1.2fr .8fr;
        align-items: center;
        gap: 40px;
    }

    .ean-cta h2 {
        margin: 0 0 15px;
        color: #fff;
        font-size: clamp(29px, 4vw, 40px);
        font-weight: 800;
        line-height: 1.2;
    }

    .ean-cta p {
        margin: 0;
        color: #dbeafe;
        font-size: 15px;
        line-height: 1.85;
    }

    .ean-cta .ean-btn-primary {
        background: #fff;
        color: #1d4ed8 !important;
        box-shadow: none;
    }

    .ean-cta .ean-btn-primary:hover {
        background: #eff6ff;
    }

    .ean-cta .ean-btn-outline {
        border-color: rgba(255, 255, 255, .55);
        background: transparent;
        color: #fff !important;
    }

    .ean-contact {
        display: grid;
        gap: 14px;
        margin-top: 22px;
    }

    .ean-contact a {
        color: #fff;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .ean-contact a:hover {
        text-decoration: underline;
    }

    .ean-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #dbeafe;
        font-size: 14px;
        line-height: 1.7;
    }

    .ean-contact-item i {
        width: 18px;
        margin-top: 4px;
    }

    .ean-cta-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 25px;
    }

    .ean-cta-footnote {
        margin-top: 22px !important;
        font-size: 12px !important;
        color: #dbeafe !important;
    }

    @media (max-width: 992px) {
        .ean-hero-grid,
        .ean-intro-grid,
        .ean-cta-inner {
            grid-template-columns: 1fr;
        }

        .ean-hero-grid {
            gap: 42px;
        }

        .ean-visual {
            max-width: 590px;
            width: 100%;
            margin: 0 auto;
        }

        .ean-benefit-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ean-steps {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ean-audience-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ean-why-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ean-cta-inner {
            gap: 30px;
        }
    }

    @media (max-width: 576px) {
        .ean-container {
            width: min(100% - 30px, 1140px);
        }

        .ean-section {
            padding: 58px 0;
        }

        .ean-hero {
            padding: 60px 0;
        }

        .ean-hero h1 {
            font-size: 36px;
            letter-spacing: -.7px;
        }

        .ean-hero-copy {
            font-size: 15px;
        }

        .ean-actions {
            align-items: stretch;
        }

        .ean-actions .ean-btn {
            flex: 1 1 100%;
        }

        .ean-visual {
            padding: 12px;
            border-radius: 17px;
        }

        .ean-mail-content {
            padding: 19px;
        }

        .ean-floating-note {
            right: 4px;
            bottom: 18px;
        }

        .ean-benefit-grid,
        .ean-steps,
        .ean-audience-grid,
        .ean-why-grid {
            grid-template-columns: 1fr;
        }

        .ean-heading {
            margin-bottom: 30px;
        }

        .ean-benefit-card {
            padding: 24px 21px;
        }

        .ean-faq-item {
            padding: 19px;
        }

        .ean-faq-item h3 {
            font-size: 15px;
        }

        .ean-faq-item p {
            padding-left: 0;
        }

        .ean-cta {
            padding: 58px 0;
        }
    }
</style>

<div class="ean-page">

    {{-- Hero Section --}}
    <section class="ean-hero">
        <div class="ean-container">
            <div class="ean-hero-grid">

                <div>
                    <span class="ean-eyebrow">
                        <i class="fa-solid fa-envelope-open-text"></i>
                        Smart Employee Communication
                    </span>

                    <h1>
                        Employee Attendance
                        <span>Email Notifications</span>
                    </h1>

                    <p class="ean-hero-copy">
                        Keeping employees and HR teams informed about attendance-related
                        activities is an important part of workforce management. AttenZ
                        includes an email notification facility to support communication
                        around employee management activities.
                    </p>

                    <div class="ean-tagline">
                        Stay Informed. Improve Communication. Simplify Employee Management.
                    </div>

                    <div class="ean-actions">
                        <a href="{{ route('landing.request-demo') }}" class="ean-btn ean-btn-primary">
                            <i class="fa-solid fa-calendar-check"></i>
                            Book a Demo
                        </a>

                        <a href="https://attenz.in/" class="ean-btn ean-btn-outline">
                            Explore AttenZ
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="ean-visual">
                    <div class="ean-mail-window">
                        <div class="ean-window-top">
                            <span class="ean-dot"></span>
                            <span class="ean-dot"></span>
                            <span class="ean-dot"></span>
                            <span class="ean-window-title">Email Notification Preview</span>
                        </div>

                        <div class="ean-mail-content">
                            <div class="ean-mail-brand">
                                <div class="ean-mail-icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <strong>AttenZ</strong>
                                    <small>Employee Management</small>
                                </div>
                            </div>

                            <h3>Employee Management Update</h3>

                            <p>
                                This is an illustrative preview of an employee management
                                email. The actual message depends on the notification
                                functionality enabled in your AttenZ setup.
                            </p>

                            <div class="ean-mail-info">
                                <span>Notification category</span>
                                <strong>
                                    <i class="fa-solid fa-bell"></i>
                                    Supported system event
                                </strong>
                            </div>

                            <div class="ean-mail-note">
                                Example interface only. Actual notification content,
                                recipients, and triggers may vary by configuration.
                            </div>
                        </div>
                    </div>

                    <div class="ean-floating-note">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>
                            <strong>Convenient Communication</strong>
                            <small>Through supported email workflows</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Introduction --}}
    <section class="ean-section">
        <div class="ean-container">
            <div class="ean-intro-grid">

                <div class="ean-content">
                    <span class="ean-eyebrow">Email Notifications</span>
                    <div class="ean-intro-icon">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>

                    <h2>What Are Employee Attendance Email Notifications?</h2>
                </div>

                <div class="ean-content">
                    <p>
                        Employee attendance email notifications are email-based updates
                        that help communicate relevant information related to attendance
                        or other supported employee management activities.
                    </p>

                    <p>
                        When configured for applicable events, notifications can help
                        employees, HR personnel, or administrators stay informed without
                        relying entirely on manual communication.
                    </p>

                    <p>
                        AttenZ offers an email notification facility as part of its
                        employee management capabilities. The specific notification
                        types and recipients depend on the functionality available in
                        the current version and the organization's configuration.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Benefits --}}
    <section class="ean-section ean-section-light">
        <div class="ean-container">

            <div class="ean-heading">
                <span class="ean-eyebrow">Key Benefits</span>
                <h2>How AttenZ Email Notifications Can Help</h2>
                <p>
                    Support more convenient employee communication through the
                    notification workflows available in your AttenZ setup.
                </p>
            </div>

            <div class="ean-benefit-grid">

                <div class="ean-benefit-card">
                    <div class="ean-card-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <h3>Convenient Email Communication</h3>
                    <p>
                        Use supported email notifications to communicate relevant
                        employee management information through a familiar channel.
                    </p>
                </div>

                <div class="ean-benefit-card">
                    <div class="ean-card-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h3>Support for Attendance Updates</h3>
                    <p>
                        Where configured, email notifications can help communicate
                        selected attendance-related information to appropriate recipients.
                    </p>
                </div>

                <div class="ean-benefit-card">
                    <div class="ean-card-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h3>Leave-Related Communication</h3>
                    <p>
                        Email notifications may support leave-related workflows where
                        the relevant notification events are available and enabled.
                    </p>
                </div>

                <div class="ean-benefit-card">
                    <div class="ean-card-icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h3>Reduced Manual Follow-Ups</h3>
                    <p>
                        Automated notifications, where supported, can reduce repeated
                        manual messages about configured events.
                    </p>
                </div>

                <div class="ean-benefit-card">
                    <div class="ean-card-icon">
                        <i class="fa-solid fa-people-group"></i>
                    </div>
                    <h3>Better Administrative Coordination</h3>
                    <p>
                        Help employees, managers, and HR personnel stay informed through
                        the notification workflows available in the system.
                    </p>
                </div>

                <div class="ean-benefit-card">
                    <div class="ean-card-icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h3>More Organized Communication</h3>
                    <p>
                        Support a consistent communication process for selected employee
                        management activities based on organizational settings.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="ean-section">
        <div class="ean-container">

            <div class="ean-heading">
                <span class="ean-eyebrow">Simple Workflow</span>
                <h2>How Do Email Notifications Work with AttenZ?</h2>
                <p>
                    The general process depends on the notification options and
                    configuration available in your current AttenZ version.
                </p>
            </div>

            <div class="ean-steps">

                <div class="ean-step">
                    <div class="ean-step-number">01</div>
                    <h3>Configure the System</h3>
                    <p>
                        Set up the relevant organization and employee information using
                        the supported AttenZ features.
                    </p>
                </div>

                <div class="ean-step">
                    <div class="ean-step-number">02</div>
                    <h3>Set Up Notification Options</h3>
                    <p>
                        Configure applicable notification settings according to the
                        options provided by the system.
                    </p>
                </div>

                <div class="ean-step">
                    <div class="ean-step-number">03</div>
                    <h3>Trigger a Supported Event</h3>
                    <p>
                        When a configured event occurs, the system may generate a
                        notification according to its supported functionality.
                    </p>
                </div>

                <div class="ean-step">
                    <div class="ean-step-number">04</div>
                    <h3>Send the Email</h3>
                    <p>
                        The notification is sent according to configured rules,
                        recipients, and available email delivery settings.
                    </p>
                </div>

                <div class="ean-step">
                    <div class="ean-step-number">05</div>
                    <h3>Review and Follow Up</h3>
                    <p>
                        Recipients can review the message and take any necessary action
                        according to company procedures.
                    </p>
                </div>

            </div>

            <div class="ean-disclaimer">
                <i class="fa-solid fa-circle-info"></i>
                <strong> Please note:</strong>
                The exact notification triggers, customization options, recipient
                controls, and delivery behavior should be verified against your current
                AttenZ version.
            </div>

        </div>
    </section>

    {{-- Target Audience --}}
    <section class="ean-section ean-section-light">
        <div class="ean-container">

            <div class="ean-heading">
                <span class="ean-eyebrow">Who Can Benefit?</span>
                <h2>Designed for Different Workplace Needs</h2>
                <p>
                    AttenZ's email notification facility may be useful for organizations
                    looking to improve employee communication and administration.
                </p>
            </div>

            <div class="ean-audience-grid">

                <div class="ean-audience-item">
                    <i class="fa-solid fa-building"></i>
                    <span>Small and Medium-Sized Businesses</span>
                </div>

                <div class="ean-audience-item">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>HR and Administration Teams</span>
                </div>

                <div class="ean-audience-item">
                    <i class="fa-solid fa-briefcase"></i>
                    <span>Corporate Offices</span>
                </div>

                <div class="ean-audience-item">
                    <i class="fa-solid fa-laptop-code"></i>
                    <span>IT and Technology Companies</span>
                </div>

                <div class="ean-audience-item">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>Recruitment and Staffing Organizations</span>
                </div>

                <div class="ean-audience-item">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Attendance and Leave Management Teams</span>
                </div>

                <div class="ean-audience-item">
                    <i class="fa-solid fa-comments"></i>
                    <span>Employee Communication Teams</span>
                </div>

                <div class="ean-audience-item">
                    <i class="fa-solid fa-network-wired"></i>
                    <span>Growing Organizations</span>
                </div>

            </div>
        </div>
    </section>

    {{-- Why Choose AttenZ --}}
    <section class="ean-section">
        <div class="ean-container">

            <div class="ean-heading">
                <span class="ean-eyebrow">Why Choose AttenZ?</span>
                <h2>Support Your Everyday Employee Management</h2>
                <p>
                    Explore AttenZ features that can help organize employee attendance
                    processes and support convenient HR administration.
                </p>
            </div>

            <div class="ean-why-grid">

                <div class="ean-why-item">
                    <div class="ean-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h3>Email Notification Facility</h3>
                        <p>
                            Use supported email-based communication workflows for
                            applicable employee management activities.
                        </p>
                    </div>
                </div>

                <div class="ean-why-item">
                    <div class="ean-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h3>Attendance Management</h3>
                        <p>
                            Keep employee attendance activities organized within a
                            digital attendance management system.
                        </p>
                    </div>
                </div>

                <div class="ean-why-item">
                    <div class="ean-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h3>Leave Management</h3>
                        <p>
                            Manage supported leave-related processes through available
                            employee management features.
                        </p>
                    </div>
                </div>

                <div class="ean-why-item">
                    <div class="ean-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h3>Digital Employee Management</h3>
                        <p>
                            Bring relevant workforce activities into a convenient
                            digital system.
                        </p>
                    </div>
                </div>

                <div class="ean-why-item">
                    <div class="ean-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h3>Convenient Administration</h3>
                        <p>
                            Support routine HR communication and employee administration
                            through available system capabilities.
                        </p>
                    </div>
                </div>

                <div class="ean-why-item">
                    <div class="ean-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h3>Cost-Friendly Solution</h3>
                        <p>
                            Explore an employee management option suited to your
                            organization's requirements and budget.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="ean-section ean-section-light">
        <div class="ean-container">

            <div class="ean-heading">
                <span class="ean-eyebrow">Frequently Asked Questions</span>
                <h2>Employee Attendance Email Notifications FAQs</h2>
                <p>
                    Find answers to common questions about email notifications
                    and employee communication with AttenZ.
                </p>
            </div>

            <div class="ean-faq-list">

                <div class="ean-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        What are attendance email notifications?
                    </h3>
                    <p>
                        They are email messages used to communicate selected
                        attendance-related updates or events to relevant recipients.
                    </p>
                </div>

                <div class="ean-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does AttenZ support email notifications?
                    </h3>
                    <p>
                        Yes, AttenZ includes an email notification facility. The exact
                        types of notifications depend on the current application
                        functionality and configuration.
                    </p>
                </div>

                <div class="ean-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can AttenZ send automatic attendance emails?
                    </h3>
                    <p>
                        Automatic notifications depend on the events and automation
                        options supported by the current AttenZ version. Confirm the
                        available triggers with the AttenZ team.
                    </p>
                </div>

                <div class="ean-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can employees receive leave-related notifications?
                    </h3>
                    <p>
                        This depends on the notification options supported for leave
                        management and how the organization configures them.
                    </p>
                </div>

                <div class="ean-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can notification recipients be customized?
                    </h3>
                    <p>
                        Recipient selection and notification customization depend on
                        the available system settings. Confirm the exact options
                        with the AttenZ team.
                    </p>
                </div>

                <div class="ean-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Why are email notifications useful for HR teams?
                    </h3>
                    <p>
                        They can help communicate selected employee management updates
                        through email and reduce dependence on manual follow-ups where
                        automated notifications are supported.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="ean-cta">
        <div class="ean-container">
            <div class="ean-cta-inner">

                <div>
                    <span class="ean-eyebrow" style="color: #bfdbfe;">
                        Get Started with AttenZ
                    </span>

                    <h2>Improve Employee Communication with AttenZ</h2>

                    <p>
                        Explore how AttenZ can support your organization's employee
                        attendance and management processes through its digital features
                        and email notification facility.
                    </p>

                    <div class="ean-cta-actions">
                        <a href="{{ route('landing.request-demo') }}" class="ean-btn ean-btn-primary">
                            <i class="fa-solid fa-calendar-check"></i>
                            Book Your Demo Today
                        </a>

                        <a href="https://attenz.in/" class="ean-btn ean-btn-outline">
                            Explore AttenZ
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <p class="ean-cta-footnote">
                        AttenZ — Smart &amp; Simple Employee Attendance Management.
                    </p>
                </div>

                <div>
                    <div class="ean-contact">

                        <div class="ean-contact-item">
                            <i class="fa-solid fa-globe"></i>
                            <div>
                                <strong>Website</strong><br>
                                <a href="https://attenz.in/" target="_blank" rel="noopener noreferrer">
                                    https://attenz.in/
                                </a>
                            </div>
                        </div>

                        <div class="ean-contact-item">
                            <i class="fa-solid fa-envelope"></i>
                            <div>
                                <strong>Email</strong><br>
                                <a href="mailto:sales@unibs.in">sales@unibs.in</a>
                            </div>
                        </div>

                        <div class="ean-contact-item">
                            <i class="fa-solid fa-phone"></i>
                            <div>
                                <strong>Call Us</strong><br>
                                <a href="tel:+918076363208">+91 8076363208</a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

@endsection