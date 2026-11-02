@extends('layouts.frontend.app')

@section('title', 'Terms & Conditions - AttenZ')

@section('content')

<style>
    .terms-page {
        --terms-blue: #1769ff;
        --terms-ink: #101d3a;
        --terms-muted: #536987;
        --terms-line: #dcecff;
        color: var(--terms-ink);
        background: #f5faff;
        font-family: inherit;
    }

    .terms-page * { box-sizing: border-box; }

    .terms-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 58px 20px 52px;
        text-align: center;
        color: #fff;
        background:
            radial-gradient(circle at 0% -25%, rgba(0, 174, 255, .55), transparent 25%),
            radial-gradient(circle at 100% 100%, rgba(37, 99, 235, .65), transparent 28%),
            linear-gradient(115deg, #071b43 0%, #102b68 58%, #173eaa 100%);
    }

    .terms-hero::before,
    .terms-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        border: 1px solid rgba(89, 190, 255, .18);
        background: rgba(50, 130, 255, .10);
    }

    .terms-hero::before { top: -115px; left: -65px; }
    .terms-hero::after { right: -95px; bottom: -120px; width: 250px; height: 250px; }

    .terms-hero-inner { max-width: 850px; margin: auto; }

    .terms-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 14px;
        padding: 8px 16px;
        color: #45d8ff;
        border: 1px solid rgba(0, 190, 255, .55);
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
        background: rgba(0, 140, 255, .08);
    }

    .terms-hero h1 {
        margin: 0 0 12px;
        color: #fff;
        font-size: clamp(34px, 4.3vw, 48px);
        font-weight: 800;
        line-height: 1.14;
        letter-spacing: -.9px;
    }

    .terms-hero h1 span {
        display: block;
        color: #48caff;
        background: linear-gradient(90deg, #18d5ff, #7d8cff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .terms-hero p {
        max-width: 650px;
        margin: 0 auto;
        color: #e0eaff;
        font-size: 14px;
        line-height: 1.75;
    }

    .terms-hero-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 15px;
        color: #e5efff;
        font-size: 12px;
    }

    .terms-main { padding: 24px 20px 30px; }

    .terms-layout {
        display: grid;
        grid-template-columns: 236px minmax(0, 1fr);
        align-items: start;
        gap: 18px;
        max-width: 1440px;
        margin: 0 auto;
    }

    .terms-sidebar {
        position: sticky;
        top: 20px;
        min-width: 0;
        padding: 18px 11px 16px;
        border: 1px solid #e2edfb;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 26px rgba(22, 56, 100, .035);
    }

    .terms-sidebar-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 8px 14px;
        color: #101d3a;
        font-size: 15px;
        font-weight: 800;
    }

    .terms-sidebar-title i { color: var(--terms-blue); }

    .terms-nav {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .terms-nav a {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        width: 100%;
        padding: 8px 10px;
        border-radius: 8px;
        color: #455c7d;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.5;
        text-decoration: none;
        overflow-wrap: anywhere;
        transition: background .2s ease, color .2s ease;
    }

    .terms-nav a:hover,
    .terms-nav a:focus {
        color: #075bea;
        background: #eaf3ff;
        outline: none;
    }

    .terms-nav .terms-nav-number {
        flex: 0 0 20px;
        color: #1769ff;
        font-weight: 700;
    }

    .terms-content { min-width: 0; }

    .terms-welcome {
        padding: 22px 24px;
        margin-bottom: 14px;
        border: 1px solid #cce7ff;
        border-radius: 14px;
        background: linear-gradient(110deg, #e4f7ff 0%, #eef3ff 55%, #f4efff 100%);
    }

    .terms-welcome-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0 0 10px;
        color: #102653;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.3;
    }

    .terms-welcome-heading i {
        color: #fff;
        background: #2476ff;
        border-radius: 9px;
        padding: 7px;
        font-size: 16px;
    }

    .terms-welcome p {
        margin: 0;
        color: #405a7d;
        font-size: 13px;
        line-height: 1.75;
    }

    .terms-card {
        scroll-margin-top: 25px;
        min-width: 0;
        padding: 20px 24px;
        margin-bottom: 13px;
        border: 1px solid #dcecff;
        border-radius: 11px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(29, 78, 140, .018);
    }

    .terms-card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 12px;
    }

    .terms-card-number {
        display: flex;
        flex: 0 0 38px;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 12px;
        color: #1769ff;
        background: #eaf3ff;
        font-size: 14px;
        font-weight: 800;
    }

    .terms-card h2 {
        margin: 0;
        color: #102653;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.4;
    }

    .terms-card p {
        margin: 0 0 10px;
        color: #536d91;
        font-size: 12.5px;
        line-height: 1.8;
    }

    .terms-card p:last-child { margin-bottom: 0; }

    .terms-card strong { color: #243f68; }

    .terms-card ul {
        list-style: none;
        padding: 0;
        margin: 8px 0 12px;
    }

    .terms-card li {
        position: relative;
        padding-left: 20px;
        margin-bottom: 7px;
        color: #536d91;
        font-size: 12.5px;
        line-height: 1.75;
    }

    .terms-card li::before {
        /*content: "\\f00c";*/
        position: absolute;
        top: 3px;
        left: 0;
        color: #1769ff;
        font-family: "Font Awesome 6 Free";
        font-size: 11px;
        font-weight: 900;
    }

    .terms-definitions {
        overflow: hidden;
        margin-top: 10px;
        padding: 4px 11px;
        border: 1px solid #dcecff;
        border-radius: 10px;
        background: #f4f9ff;
    }

    .terms-definition-row {
        display: grid;
        grid-template-columns: 42px minmax(125px, .8fr) minmax(0, 1.5fr);
        align-items: center;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #deebfa;
    }

    .terms-definition-row:last-child { border-bottom: 0; }

    .terms-definition-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        color: #1769ff;
        background: #e0edff;
        font-size: 14px;
    }

    .terms-definition-row strong {
        color: #18345f;
        font-size: 11px;
    }

    .terms-definition-row span {
        color: #536d91;
        font-size: 11px;
        line-height: 1.65;
    }

    .terms-checklist {
        padding: 11px 14px;
        margin: 10px 0;
        border: 1px solid #dcecff;
        border-radius: 9px;
        background: #f3f9ff;
    }

    .terms-checklist-title {
        display: block;
        margin-bottom: 7px;
        color: #244a80;
        font-size: 12px;
        font-weight: 800;
    }

    .terms-checklist ul { margin: 0; }

    .terms-checklist li { margin-bottom: 4px; }

    .terms-checklist li::before {
        content: "\\f058";
        color: #1478ff;
    }

    .terms-contact {
        display: grid;
        grid-template-columns: minmax(0, .9fr) minmax(0, 1.4fr);
        align-items: center;
        gap: 22px;
        padding: 23px;
        margin-top: 12px;
        color: #fff;
        border-radius: 12px;
        background:
            radial-gradient(circle at 0% 120%, rgba(28, 122, 255, .35), transparent 24%),
            linear-gradient(110deg, #102652, #1944a4);
    }

    .terms-contact-intro {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .terms-contact-shield {
        display: flex;
        flex: 0 0 48px;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border: 1px solid #29c7ff;
        border-radius: 50%;
        color: #a5e9ff;
        font-size: 22px;
    }

    .terms-contact h2 {
        margin: 0 0 5px;
        color: #fff;
        font-size: 19px;
        font-weight: 800;
    }

    .terms-contact-intro p {
        margin: 0;
        color: #d5e3ff;
        font-size: 11px;
        line-height: 1.7;
    }

    .terms-contact-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px 16px;
        padding: 14px;
        border: 1px solid rgba(87, 166, 255, .3);
        border-radius: 10px;
        background: rgba(5, 26, 73, .15);
    }

    .terms-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        min-width: 0;
    }

    .terms-contact-item > i {
        display: flex;
        flex: 0 0 25px;
        align-items: center;
        justify-content: center;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        color: #fff;
        background: #1769d9;
        font-size: 11px;
    }

    .terms-contact-item small {
        display: block;
        margin-bottom: 3px;
        color: #b8d8ff;
        font-size: 10px;
    }

    .terms-contact-item a,
    .terms-contact-item span {
        color: #fff;
        font-size: 10px;
        line-height: 1.6;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .terms-contact-item a:hover { text-decoration: underline; }

    @media (min-width: 1500px) {
        .terms-layout { grid-template-columns: 260px minmax(0, 1fr); gap: 22px; }
        .terms-nav a { font-size: 12px; }
        .terms-card p, .terms-card li { font-size: 13px; }
    }

    @media (max-width: 900px) {
        .terms-layout { grid-template-columns: 210px minmax(0, 1fr); gap: 13px; }
        .terms-sidebar { padding-left: 8px; padding-right: 8px; }
        .terms-nav a { padding: 7px; font-size: 10.5px; }
        .terms-welcome, .terms-card { padding: 18px; }
        .terms-contact { grid-template-columns: 1fr; }
    }

    @media (max-width: 680px) {
        .terms-hero { padding: 47px 18px 42px; }
        .terms-hero h1 { font-size: 35px; }
        .terms-main { padding: 17px 12px 24px; }
        .terms-layout { grid-template-columns: minmax(0, 1fr); }
        .terms-sidebar { position: static; }
        .terms-nav { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 3px; }
        .terms-nav a { font-size: 11px; }
        .terms-welcome-heading { font-size: 19px; }
        .terms-card h2 { font-size: 16px; }
        .terms-definition-row { grid-template-columns: 36px minmax(0, .85fr) minmax(0, 1.4fr); gap: 7px; }
        .terms-definition-icon { width: 32px; height: 32px; }
        .terms-definition-row strong, .terms-definition-row span { font-size: 10px; }
        .terms-contact-grid { grid-template-columns: minmax(0, 1fr); }
    }

    @media (max-width: 390px) {
        .terms-nav { grid-template-columns: minmax(0, 1fr); }
        .terms-card { padding: 16px 13px; }
        .terms-definition-row { grid-template-columns: 32px minmax(0, 1fr); }
        .terms-definition-row span { grid-column: 2; }
    }
</style>

@php
    $termsNav = [
        1 => 'Introduction',
        2 => 'Definitions',
        3 => 'Eligibility and Account Registration',
        4 => 'Services and Features',
        5 => 'Organizations and Administrators',
        6 => 'Employees and Users',
        7 => 'Attendance and Location Verification',
        8 => 'Face Recognition',
        9 => 'Leave Management and Payroll-Related Features',
        10 => 'Subscription Plans and Payments',
        11 => 'Intellectual Property',
        12 => 'Data Protection and Privacy',
        13 => 'Third-Party Services',
        14 => 'Service Availability and Maintenance',
        15 => 'Suspension and Termination',
        16 => 'Disclaimer of Warranties',
        17 => 'Limitation of Liability',
        18 => 'Changes to These Terms',
        19 => 'Governing Law and Disputes',
        20 => 'Contact Information',
    ];
@endphp

<div class="terms-page">
    <section class="terms-hero">
        <div class="terms-hero-inner">
            <div class="terms-hero-badge">
                <i class="fa-regular fa-file-lines"></i>
                Legal Information
            </div>
            <h1>Terms &amp; Conditions <span>AttenZ Platform</span></h1>
            <p>
                Please read these Terms &amp; Conditions carefully to understand
                the rules and responsibilities associated with using AttenZ,
                our employee attendance and workforce management platform.
            </p>
            <div class="terms-hero-date">
                <i class="fa-regular fa-calendar"></i>
                Last Updated: 19 October 2026
            </div>
        </div>
    </section>

    <main class="terms-main">
        <div class="terms-layout">
            <aside class="terms-sidebar">
                <h2 class="terms-sidebar-title">
                    <i class="fa-solid fa-list-ul"></i>
                    Table of Contents
                </h2>
                <nav class="terms-nav" aria-label="Terms and conditions sections">
                    @foreach($termsNav as $number => $label)
                        <a href="#terms-{{ $number }}">
                            <span class="terms-nav-number">{{ sprintf('%02d', $number) }}.</span>
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </nav>
            </aside>

            <div class="terms-content">
                <section class="terms-welcome">
                    <h2 class="terms-welcome-heading">
                        <i class="fa-solid fa-shield-halved"></i>
                        Welcome to AttenZ
                    </h2>
                    <p>
                        AttenZ is associated with <strong>UNI Business Solutions Pvt. Ltd. (UNIBS)</strong>.
                        These Terms &amp; Conditions govern your access to and use of the AttenZ website,
                        mobile applications, software platform, and related services. By accessing or using
                        AttenZ, you agree to these Terms. If you do not agree with these Terms, you should
                        discontinue using the services.
                    </p>
                </section>

                <article class="terms-card" id="terms-1">
                    <div class="terms-card-heading"><span class="terms-card-number">01</span><h2>Introduction</h2></div>
                    <p>Welcome to AttenZ, an employee attendance and workforce management platform designed to help organizations manage employee attendance, working hours, leave management, geo-fencing, face recognition, payroll-related workflows, and other workforce activities.</p>
                    <p>AttenZ is associated with <strong>UNI Business Solutions Pvt. Ltd. (UNIBS)</strong>.</p>
                    <p>These Terms &amp; Conditions govern your access to and use of the AttenZ website, mobile applications, software platform, and related services. By accessing or using AttenZ, you agree to these Terms &amp; Conditions. If you do not agree with these Terms, you should discontinue using the services.</p>
                </article>

                <article class="terms-card" id="terms-2">
                    <div class="terms-card-heading"><span class="terms-card-number">02</span><h2>Definitions</h2></div>
                    <p>For the purposes of these Terms:</p>
                    <div class="terms-definitions">
                        <div class="terms-definition-row"><div class="terms-definition-icon"><i class="fa-solid fa-cube"></i></div><strong>AttenZ</strong><span>The attendance and workforce management software and related services.</span></div>
                        <div class="terms-definition-row"><div class="terms-definition-icon"><i class="fa-solid fa-building"></i></div><strong>Company/Organization</strong><span>A business or entity that subscribes to or uses AttenZ.</span></div>
                        <div class="terms-definition-row"><div class="terms-definition-icon"><i class="fa-solid fa-user-gear"></i></div><strong>Administrator</strong><span>An authorized individual responsible for managing an organization's account and settings.</span></div>
                        <div class="terms-definition-row"><div class="terms-definition-icon"><i class="fa-solid fa-user"></i></div><strong>User/Employee</strong><span>An individual authorized to access AttenZ through an organization or personal account.</span></div>
                        <div class="terms-definition-row"><div class="terms-definition-icon"><i class="fa-regular fa-rectangle-list"></i></div><strong>Services</strong><span>The software, features, tools, support, and associated services provided through AttenZ.</span></div>
                    </div>
                </article>

                <article class="terms-card" id="terms-3">
                    <div class="terms-card-heading"><span class="terms-card-number">03</span><h2>Eligibility and Account Registration</h2></div>
                    <p>Users must provide accurate and complete information when creating or accessing an account. Organizations are responsible for ensuring that individuals authorized to administer their accounts have appropriate permission to do so.</p>
                    <div class="terms-checklist">
                        <span class="terms-checklist-title">Users agree to:</span>
                        <ul>
                            <li>Provide accurate registration and profile information.</li>
                            <li>Maintain the confidentiality of login credentials.</li>
                            <li>Use their accounts only for authorized purposes.</li>
                            <li>Notify the relevant administrator or AttenZ support team of suspected unauthorized access.</li>
                            <li>Avoid sharing credentials with unauthorized individuals.</li>
                        </ul>
                    </div>
                    <p>AttenZ reserves the right to restrict access where account information is fraudulent, unauthorized, or used in violation of these Terms.</p>
                </article>

                <article class="terms-card" id="terms-4">
                    <div class="terms-card-heading"><span class="terms-card-number">04</span><h2>Services and Features</h2></div>
                    <p>Depending on the subscription plan and organizational configuration, AttenZ may provide features such as:</p>
                    <ul>
                        <li>Employee attendance management and automatic or assisted punch-in and punch-out.</li>
                        <li>Geo-fencing and location-based attendance verification.</li>
                        <li>Face recognition or facial verification.</li>
                        <li>Attendance history, reports, and working-hours management.</li>
                        <li>Leave applications and approvals, email and other notifications.</li>
                        <li>Payroll-related functionality, employee and administrator dashboards, and other workforce management tools.</li>
                    </ul>
                    <p>Feature availability may vary by plan, device, permissions, configuration, and software version. AttenZ may update, improve, modify, or discontinue features where reasonably necessary, subject to applicable contractual obligations and law.</p>
                </article>

                <article class="terms-card" id="terms-5">
                    <div class="terms-card-heading"><span class="terms-card-number">05</span><h2>Responsibilities of Organizations and Administrators</h2></div>
                    <p>Organizations using AttenZ are responsible for:</p>
                    <ul>
                        <li>Providing accurate company and employee information and authorizing appropriate administrators and users.</li>
                        <li>Configuring attendance rules, work schedules, shifts, holidays, and geo-fencing boundaries accurately.</li>
                        <li>Establishing appropriate access permissions.</li>
                        <li>Informing employees about attendance, location, and face recognition features.</li>
                        <li>Obtaining consent or satisfying other legal requirements where applicable.</li>
                        <li>Ensuring employee data is processed lawfully and maintaining appropriate monitoring and record-retention policies.</li>
                        <li>Reviewing attendance records, correcting inaccuracies, and ensuring employment and payroll decisions comply with applicable law.</li>
                    </ul>
                    <p>Administrators must not use AttenZ access privileges to improperly access, disclose, or misuse employee information.</p>
                </article>

                <article class="terms-card" id="terms-6">
                    <div class="terms-card-heading"><span class="terms-card-number">06</span><h2>Responsibilities of Employees and Other Users</h2></div>
                    <p>Users agree to use AttenZ honestly and responsibly. Users must not:</p>
                    <ul>
                        <li>Record attendance on behalf of another employee without authorization.</li>
                        <li>Attempt to manipulate attendance timestamps or records.</li>
                        <li>Circumvent geo-fencing or identity verification controls or impersonate another user.</li>
                        <li>Provide false or misleading information or attempt unauthorized account access.</li>
                        <li>Interfere with the security or operation of AttenZ or upload malicious software or harmful content.</li>
                        <li>Reverse engineer, copy, or exploit the software except where expressly permitted by law.</li>
                        <li>Use AttenZ for unlawful, fraudulent, or abusive purposes.</li>
                    </ul>
                    <p>Violations may result in account restrictions or other appropriate action.</p>
                </article>

                <article class="terms-card" id="terms-7">
                    <div class="terms-card-heading"><span class="terms-card-number">07</span><h2>Attendance and Location Verification</h2></div>
                    <p>AttenZ may use device information, timestamps, location services, geo-fencing, and other configured mechanisms to support attendance verification.</p>
                    <p>Verification may be affected by GPS accuracy and availability, device settings and permissions, internet connectivity, operating-system restrictions, device hardware limitations, incorrect organizational configurations, and technical interruptions.</p>
                    <p>AttenZ provides tools to support attendance management but cannot guarantee that every attendance event or location result will be accurate in every circumstance. Organizations remain responsible for attendance policies, reviewing disputed records, and final employment-related determinations.</p>
                </article>

                <article class="terms-card" id="terms-8">
                    <div class="terms-card-heading"><span class="terms-card-number">08</span><h2>Face Recognition</h2></div>
                    <p>Where enabled, AttenZ may use face recognition or facial verification to support identity verification and attendance management. Users must follow the applicable instructions for using this feature.</p>
                    <p>Organizations are responsible for ensuring that its use is lawful, appropriately disclosed, and supported by any required consent or other legal basis.</p>
                    <p>Face recognition may be affected by lighting, camera quality, device performance, positioning, and other technical factors. It should not be treated as infallible proof of identity. Where required, organizations should provide an appropriate alternative verification or attendance process.</p>
                </article>

                <article class="terms-card" id="terms-9">
                    <div class="terms-card-heading"><span class="terms-card-number">09</span><h2>Leave Management and Payroll-Related Features</h2></div>
                    <p>AttenZ may provide tools for submitting leave requests, recording approvals, calculating working hours, and organizing payroll-related information.</p>
                    <ul>
                        <li>Unless expressly agreed otherwise in writing, AttenZ is a software tool and does not act as the employer.</li>
                        <li>Organizations remain responsible for reviewing and approving leave requests.</li>
                        <li>Organizations must verify attendance and payroll-related records before using them for employment or payment decisions.</li>
                        <li>Employers remain responsible for salary payments, deductions, statutory compliance, tax obligations, and applicable employment requirements.</li>
                    </ul>
                    <p>The availability of a payroll-related feature does not automatically mean that AttenZ provides every payroll, tax, or statutory compliance service.</p>
                </article>

                <article class="terms-card" id="terms-10">
                    <div class="terms-card-heading"><span class="terms-card-number">10</span><h2>Subscription Plans and Payments</h2></div>
                    <p>AttenZ may offer different subscription plans, pricing structures, features, and service packages.</p>
                    <ul>
                        <li>Applicable prices and plan details will be communicated before purchase.</li>
                        <li>Payment must be made according to the selected plan or applicable agreement.</li>
                        <li>Certain features may require an active subscription.</li>
                        <li>Renewal, billing, and cancellation terms may depend on the subscription or contract.</li>
                        <li>Organizations are responsible for maintaining accurate billing information.</li>
                    </ul>
                    <p>Additional terms may apply to enterprise, institutional, or customized subscriptions.</p>
                </article>

                <article class="terms-card" id="terms-11">
                    <div class="terms-card-heading"><span class="terms-card-number">11</span><h2>Intellectual Property</h2></div>
                    <p>AttenZ and its associated software, design, interface, branding, documentation, and original materials are owned by or licensed to their respective rights holders.</p>
                    <p>Unless expressly permitted in writing, users may not copy or redistribute the software, resell or sublicense platform access, modify protected software components, remove intellectual property notices, use AttenZ branding without authorization, or exploit the platform for unauthorized commercial purposes.</p>
                    <p>These Terms do not transfer ownership of AttenZ intellectual property to users or subscribing organizations.</p>
                </article>

                <article class="terms-card" id="terms-12">
                    <div class="terms-card-heading"><span class="terms-card-number">12</span><h2>Data Protection and Privacy</h2></div>
                    <p>The collection and processing of personal information through AttenZ are described in our Privacy Policy. Organizations and users must comply with applicable privacy and data protection requirements when using the platform.</p>
                    <p>Organizations should ensure that only authorized personnel can access employee information and that personal information is used only for appropriate purposes.</p>
                    <p>Users should review the <strong>AttenZ Privacy Policy</strong> for further information regarding personal data, attendance records, location information, facial verification, retention, and data-related requests.</p>
                </article>

                <article class="terms-card" id="terms-13">
                    <div class="terms-card-heading"><span class="terms-card-number">13</span><h2>Third-Party Services</h2></div>
                    <p>AttenZ may integrate with or rely on third-party services, including hosting providers, notification systems, device operating systems, authentication tools, and other software integrations.</p>
                    <p>The availability and operation of these services may be subject to third-party terms, policies, and technical limitations. AttenZ is not responsible for interruptions caused by third parties beyond its reasonable control, subject to applicable law and contractual obligations.</p>
                </article>

                <article class="terms-card" id="terms-14">
                    <div class="terms-card-heading"><span class="terms-card-number">14</span><h2>Service Availability and Maintenance</h2></div>
                    <p>We aim to provide reliable access to AttenZ. However, uninterrupted or error-free service cannot be guaranteed.</p>
                    <p>Temporary interruptions may occur due to scheduled maintenance, software updates, server or network problems, device compatibility issues, security incidents, third-party service failures, or events beyond our reasonable control.</p>
                    <p>We may carry out maintenance, updates, and technical changes to maintain or improve the platform.</p>
                </article>

                <article class="terms-card" id="terms-15">
                    <div class="terms-card-heading"><span class="terms-card-number">15</span><h2>Suspension and Termination</h2></div>
                    <p>AttenZ may suspend or restrict access where reasonably necessary if these Terms are violated, a user engages in fraudulent or unauthorized activity, platform security is threatened, applicable payments remain overdue, the platform is used unlawfully, or suspension is necessary to comply with legal obligations.</p>
                    <p>Where reasonably practicable, appropriate notice may be provided before suspension, except where immediate action is necessary for security, legal, or operational reasons.</p>
                    <p>Organizations wishing to terminate a subscription should follow the applicable subscription agreement or cancellation procedure. Termination does not eliminate outstanding payment obligations or obligations intended to survive termination.</p>
                </article>

                <article class="terms-card" id="terms-16">
                    <div class="terms-card-heading"><span class="terms-card-number">16</span><h2>Disclaimer of Warranties</h2></div>
                    <p>AttenZ is provided subject to its applicable service terms and technical capabilities. To the extent permitted by law, we do not guarantee that every feature will operate without interruption, that all attendance or location results will be error-free, or that the platform will meet every organization's individual requirements.</p>
                    <p>Organizations should assess their operational requirements and verify important records before making employment, payroll, or compliance decisions. Nothing in these Terms excludes warranties or rights that cannot lawfully be excluded.</p>
                </article>

                <article class="terms-card" id="terms-17">
                    <div class="terms-card-heading"><span class="terms-card-number">17</span><h2>Limitation of Liability</h2></div>
                    <p>To the maximum extent permitted by applicable law, AttenZ and its operator shall not be liable for indirect or consequential losses arising from the use or inability to use the platform, including losses related to business interruption, anticipated savings, or employment decisions based on unverified information.</p>
                    <p>This provision does not exclude or limit liability where such exclusion or limitation is prohibited by applicable law, including any liability that cannot legally be excluded.</p>
                    <p>Any additional limitation of liability agreed under a separate written subscription or enterprise agreement will be subject to applicable law.</p>
                </article>

                <article class="terms-card" id="terms-18">
                    <div class="terms-card-heading"><span class="terms-card-number">18</span><h2>Changes to These Terms</h2></div>
                    <p>We may update these Terms &amp; Conditions to reflect changes to our services, technology, business practices, or legal requirements. The revised version will be published on this page with an updated "Last Updated" date.</p>
                    <p>Where required by law or contract, we will provide appropriate notice of material changes.</p>
                </article>

                <article class="terms-card" id="terms-19">
                    <div class="terms-card-heading"><span class="terms-card-number">19</span><h2>Governing Law and Disputes</h2></div>
                    <p>These Terms &amp; Conditions shall be governed by the applicable laws of India.</p>
                    <p>Disputes arising from the use of AttenZ shall be handled by the appropriate courts in India, subject to applicable law and any valid dispute resolution provisions agreed in a separate contract.</p>
                </article>

                <article class="terms-card" id="terms-20">
                    <div class="terms-card-heading"><span class="terms-card-number">20</span><h2>Contact Information</h2></div>
                    <p>For questions regarding these Terms &amp; Conditions, please contact:</p>
                    <p><strong>AttenZ – UNI Business Solutions Pvt. Ltd.</strong></p>
                    <ul>
                        <li><strong>Website:</strong> <a href="https://attenz.in/" target="_blank" rel="noopener noreferrer">https://attenz.in/</a></li>
                        <li><strong>Email:</strong> <a href="mailto:sales@unibs.in">sales@unibs.in</a></li>
                        <li><strong>Phone:</strong> <a href="tel:+918076363208">+91 8076363208</a> / <a href="tel:+911204007289">+91 120 4007289</a></li>
                        <li><strong>Address:</strong> B 23, Sector 63 Rd, B Block, Sector 63, Noida, Uttar Pradesh 201301.</li>
                    </ul>
                </article>

                <section class="terms-contact" aria-label="Contact AttenZ">
                    <div class="terms-contact-intro">
                        <div class="terms-contact-shield"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <h2>Have Questions?</h2>
                            <p>For any queries regarding these Terms &amp; Conditions, please contact us.</p>
                        </div>
                    </div>

                    <div class="terms-contact-grid">
                        <div class="terms-contact-item">
                            <i class="fa-solid fa-globe"></i>
                            <div><small>Website</small><a href="https://attenz.in/" target="_blank" rel="noopener noreferrer">https://attenz.in/</a></div>
                        </div>
                        <div class="terms-contact-item">
                            <i class="fa-solid fa-phone"></i>
                            <div><small>Phone</small><a href="tel:+918076363208">+91 8076363208</a><br><a href="tel:+911204007289">+91 120 4007289</a></div>
                        </div>
                        <div class="terms-contact-item">
                            <i class="fa-solid fa-envelope"></i>
                            <div><small>Email</small><a href="mailto:sales@unibs.in">sales@unibs.in</a></div>
                        </div>
                        <div class="terms-contact-item">
                            <i class="fa-solid fa-location-dot"></i>
                            <div><small>Address</small><span>B 23, Sector 63 Rd, B Block, Sector 63, Noida, Uttar Pradesh 201301.</span></div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>

@endsection