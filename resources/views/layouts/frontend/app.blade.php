<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Attendance Management System | Attenz Payroll & HRMS Software</title>

    <meta name="google-site-verification" content="ZyPLoOv8i2XI6wc3S-S5-8lv-dNlG4-OBA1qZIOqO2s" />
    <meta name="description"
        content="Attenz is an attendance management system with geo-fencing, automated punch in/out, work-from-home attendance and payroll-ready reports. Book a free demo today.">
    <meta name="keywords"
        content="attendance management system, payroll attendance software, attendance tracker system, attendance payroll management system, attendance tracker software, employee attendance monitoring system, attendance management solution, hrms attendance system">

    <link rel="canonical" href="https://attenz.in/">

    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="author" content="Attenz">
    <meta name="theme-color" content="#ffffff">

    <!-- Open Graph (Facebook, WhatsApp, LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Attenz">
    <meta property="og:title" content="Attendance Management System | Attenz Payroll & HRMS Software">
    <meta property="og:description"
        content="Geo-fencing, automated punch in/out, work-from-home attendance and payroll-ready reports. Book a free demo of Attenz.">
    <meta property="og:url" content="https://attenz.in/">
    <meta property="og:image" content="https://attenz.in/assets/images/attenz_transparent.png">
    <meta property="og:image:alt" content="Attenz attendance management system dashboard">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Attendance Management System | Attenz">
    <meta name="twitter:description"
        content="Geo-fencing, automated punch in/out and payroll-ready attendance reports. Book a free demo.">
    <meta name="twitter:image" content="https://attenz.in/assets/images/attenz_transparent.png">

    <!--<link rel="icon" href="/favicon.ico">-->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/attenz-logo.png') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- JSON-LD: Organization + SoftwareApplication
         @verbatim zaroori hai, warna Blade "@context" ko directive samajh kar ParseError deta hai -->
       
            <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://attenz.in/#organization",
      "name": "Attenz",
      "url": "https://attenz.in/",
      "logo": "https://attenz.in/assets/images/attenz_transparent.png",
      "sameAs": [
        "https://www.facebook.com/profile.php?id=61594465611030",
        "https://www.instagram.com/uni_attenz/"
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://attenz.in/#website",
      "url": "https://attenz.in/",
      "name": "Attenz",
      "publisher": { "@id": "https://attenz.in/#organization" },
      "inLanguage": "en"
    },
    {
      "@type": "SoftwareApplication",
      "@id": "https://attenz.in/#software",
      "name": "Attenz Attendance Management System",
      "alternateName": "Attenz",
      "url": "https://attenz.in/",
      "applicationCategory": "BusinessApplication",
      "applicationSubCategory": "Attendance Management, HRMS, Payroll",
      "operatingSystem": "Web, Android, iOS",
      "description": "Attenz is an attendance management system for businesses. Track employee attendance with geo-fencing, automated punch in/out, work-from-home attendance, attendance history and automated email notifications, and export payroll-ready reports.",
      "featureList": [
        "Geo-fencing based attendance",
        "Automated punch in and punch out",
        "Attendance marking from work from home",
        "View attendance history",
        "Automated email notifications"
      ],
      "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "INR",
        "description": "Free demo available"
      },
      "publisher": { "@id": "https://attenz.in/#organization" }
    }
  ]
}
</script>
<!-- Meta Pixel Code -->
<script>

!function(f,b,e,v,n,t,s)

{if(f.fbq)return;n=f.fbq=function(){n.callMethod?

n.callMethod.apply(n,arguments):n.queue.push(arguments)};

if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';

n.queue=[];t=b.createElement(e);t.async=!0;

t.src=v;s=b.getElementsByTagName(e)[0];

s.parentNode.insertBefore(t,s)}(window, document,'script',

'https://connect.facebook.net/en_US/fbevents.js');

fbq('init', '1757217488824580');

fbq('track', 'PageView');
</script>
<noscript>
    <img height="1" width="1" style="display:none"

src="https://www.facebook.com/tr?id=1757217488824580&ev=PageView&noscript=1"/>
</noscript>
<!-- End Meta Pixel Code -->
 
        @endverbatim

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                font-family: 'Inter', sans-serif;
                background: #f8fafc;
                color: #0f172a;
                overflow-x: hidden;
            }

            /* HEADER */

            header {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                z-index: 1000;
                padding: 18px 6%;
                background: rgba(15, 23, 42, 0.92);
                backdrop-filter: blur(16px);
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }

            .navbar {
                max-width: 1400px;
                margin: auto;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .logo {
                display: flex;
                align-items: center;
                text-decoration: none;
            }

            .logo-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: #ffffff;
                padding: 7px 16px;
                border-radius: 10px;
                box-shadow: 0 6px 18px rgba(0, 0, 0, .18);
                transition: .3s;
            }

            .logo-badge:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 24px rgba(0, 0, 0, .25);
            }

            .logo-img {
                height: 32px;
                width: auto;
                display: block;
                object-fit: contain;
            }

            footer .logo-badge {
                background: rgba(255, 255, 255, .96);
                padding: 8px 18px;
            }

            footer .logo-img {
                height: 34px;
            }

            nav {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            nav a {
                color: #cbd5e1;
                text-decoration: none;
                padding: 10px 15px;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 500;
                transition: 0.3s;
            }

            nav a:hover {
                color: #fff;
                background: rgba(255, 255, 255, 0.08);
            }

            .header-actions {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .login-btn {
                text-decoration: none;
                color: #fff;
                border: 1px solid rgba(255, 255, 255, .2);
                padding: 10px 20px;
                border-radius: 9px;
                font-size: 14px;
                font-weight: 600;
                transition: .3s;
            }

            .login-btn:hover {
                background: rgba(255, 255, 255, .1);
            }

            .demo-btn {
                text-decoration: none;
                color: #fff;
                padding: 11px 21px;
                border-radius: 9px;
                font-size: 14px;
                font-weight: 600;
                background: linear-gradient(135deg, #38bdf8, #6366f1);
                box-shadow: 0 8px 25px rgba(56, 189, 248, .22);
                transition: .3s;
            }

            .demo-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 30px rgba(56, 189, 248, .3);
            }

            /* HERO */

            .hero {
                min-height: 100vh;
                padding: 150px 6% 90px;
                position: relative;
                overflow: hidden;
                background:
                    radial-gradient(circle at 15% 20%, rgba(56, 189, 248, .18), transparent 28%),
                    radial-gradient(circle at 85% 30%, rgba(99, 102, 241, .22), transparent 30%),
                    linear-gradient(135deg, #020617 0%, #0f172a 50%, #172554 100%);
                color: white;
            }

            .hero::before {
                content: "";
                position: absolute;
                width: 500px;
                height: 500px;
                border-radius: 50%;
                background: rgba(56, 189, 248, .08);
                filter: blur(80px);
                top: 10%;
                right: -150px;
            }

            .hero-container {
                max-width: 1400px;
                margin: auto;
                display: grid;
                grid-template-columns: 1.05fr .95fr;
                align-items: center;
                gap: 70px;
                position: relative;
                z-index: 2;
            }

            .hero-badge {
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
                margin-bottom: 25px;
            }

            .hero-badge i {
                font-size: 11px;
            }

            .hero h1 {
                font-size: clamp(44px, 5vw, 70px);
                line-height: 1.08;
                letter-spacing: -2.5px;
                margin-bottom: 25px;
                font-weight: 800;
            }

            .hero h1 span {
                background: linear-gradient(90deg, #38bdf8, #818cf8);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .hero-description {
                max-width: 650px;
                color: #cbd5e1;
                font-size: 18px;
                line-height: 1.8;
                margin-bottom: 35px;
            }

            .hero-buttons {
                display: flex;
                align-items: center;
                gap: 15px;
                flex-wrap: wrap;
            }

            .primary-btn {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                text-decoration: none;
                color: white;
                padding: 15px 25px;
                border-radius: 10px;
                font-weight: 700;
                background: linear-gradient(135deg, #38bdf8, #6366f1);
                box-shadow: 0 12px 30px rgba(56, 189, 248, .2);
                transition: .3s;
            }

            .primary-btn:hover {
                transform: translateY(-3px);
            }

            .secondary-btn {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                text-decoration: none;
                color: #e2e8f0;
                padding: 15px 25px;
                border: 1px solid rgba(255, 255, 255, .15);
                border-radius: 10px;
                font-weight: 600;
                transition: .3s;
            }

            .secondary-btn:hover {
                background: rgba(255, 255, 255, .07);
            }

            /* Hero Dashboard */

            .dashboard-wrapper {
                position: relative;
            }

            .dashboard-card {
                background: rgba(15, 23, 42, 0.65);
                border: 1px solid rgba(96, 165, 250, 0.25);
                border-radius: 22px;
                padding: 14px;
                backdrop-filter: blur(20px);
                box-shadow: 0 30px 70px rgba(2, 6, 23, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.05) inset;
            }

            .dashboard-inner {
                background: linear-gradient(165deg, #0b162c 0%, #0f1f3d 100%);
                border: 1px solid rgba(148, 163, 184, 0.14);
                border-radius: 16px;
                overflow: hidden;
            }

            .dashboard-top {
                padding: 14px 18px;
                background: rgba(255, 255, 255, 0.04);
                border-bottom: 1px solid rgba(148, 163, 184, 0.14);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .dash-brand {
                font-size: 13px;
                font-weight: 800;
                letter-spacing: 0.06em;
                color: #38bdf8;
            }

            .dash-user {
                width: 32px;
                height: 32px;
                border-radius: 50%;
                background: linear-gradient(135deg, #0ea5e9, #2563eb);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 12px;
            }

            .dashboard-body {
                padding: 20px;
            }

            .welcome-box {
                margin-bottom: 16px;
            }

            .welcome-box h4 {
                font-size: 17px;
                font-weight: 700;
                color: #ffffff;
                margin-bottom: 4px;
            }

            .welcome-box p {
                color: #94a3b8;
                font-size: 12px;
            }

            .mini-stats {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
                margin-bottom: 16px;
            }

            .mini-stat {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(148, 163, 184, 0.16);
                padding: 14px;
                border-radius: 12px;
            }

            .mini-stat i {
                color: #38bdf8;
                margin-bottom: 8px;
                font-size: 14px;
            }

            .mini-stat h5 {
                font-size: 20px;
                font-weight: 800;
                color: #ffffff;
                margin-bottom: 3px;
            }

            .mini-stat span {
                color: #94a3b8;
                font-size: 10.5px;
                font-weight: 500;
            }

            .chart-box {
                background: rgba(255, 255, 255, 0.04);
                border: 1px solid rgba(148, 163, 184, 0.16);
                border-radius: 12px;
                padding: 16px 18px;
            }

            .chart-title {
                font-size: 12px;
                font-weight: 700;
                color: #e2e8f0;
                margin-bottom: 18px;
            }

            .bars {
                height: 100px;
                display: flex;
                align-items: end;
                justify-content: space-around;
                gap: 12px;
            }

            .bar {
                width: 22px;
                border-radius: 5px 5px 0 0;
                background: linear-gradient(to top, #2563eb, #38bdf8);
            }

            .bar:nth-child(1) {
                height: 45%;
            }

            .bar:nth-child(2) {
                height: 65%;
            }

            .bar:nth-child(3) {
                height: 55%;
            }

            .bar:nth-child(4) {
                height: 82%;
            }

            .bar:nth-child(5) {
                height: 72%;
            }

            .bar:nth-child(6) {
                height: 95%;
            }

            .bar:nth-child(7) {
                height: 78%;
            }

            .floating-card {
                position: absolute;
                background: rgba(11, 22, 44, 0.92);
                border: 1px solid rgba(56, 189, 248, 0.35);
                backdrop-filter: blur(12px);
                color: #f8fafc;
                border-radius: 14px;
                padding: 11px 15px;
                box-shadow: 0 16px 36px rgba(2, 6, 23, 0.45);
                display: flex;
                align-items: center;
                gap: 11px;
                font-size: 12px;
                font-weight: 700;
            }

            .floating-icon {
                width: 34px;
                height: 34px;
                border-radius: 9px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #e0f2fe;
                color: #0284c7;
            }

            .floating-one {
                left: -35px;
                bottom: 80px;
            }

            .floating-two {
                right: -25px;
                top: 75px;
            }

            /* TRUST */

            .trust {
                background: white;
                padding: 28px 6%;
                border-bottom: 1px solid #e2e8f0;
            }

            .trust-content {
                max-width: 1100px;
                margin: auto;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 35px;
                flex-wrap: wrap;
                color: #64748b;
                font-size: 13px;
            }

            .trust-content strong {
                color: #334155;
            }

            /* MODULES */

            .modules {
                padding: 40px 6%;
                background: #f8fafc;
            }

            .section-header {
                max-width: 720px;
                margin: 0 auto 55px;
                text-align: center;
            }

            .section-label {
                color: #2563eb;
                font-size: 13px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 1.5px;
                margin-bottom: 12px;
            }

            .section-header h2 {
                font-size: 42px;
                letter-spacing: -1.5px;
                margin-bottom: 15px;
            }

            .section-header p {
                color: #64748b;
                line-height: 1.7;
            }

            .card-grid {
                max-width: 1400px;
                margin: auto;
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 20px;
            }

            .card {
                background: white;
                padding: 28px;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                transition: .3s;
                position: relative;
                overflow: hidden;
            }

            .card::after {
                content: "";
                position: absolute;
                width: 70px;
                height: 70px;
                background: #eff6ff;
                border-radius: 50%;
                top: -30px;
                right: -30px;
            }

            .card:hover {
                transform: translateY(-7px);
                border-color: #bfdbfe;
                box-shadow: 0 18px 40px rgba(15, 23, 42, .08);
            }

            .card-icon {
                width: 52px;
                height: 52px;
                border-radius: 13px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #eff6ff;
                color: #2563eb;
                font-size: 21px;
                margin-bottom: 20px;
            }

            .card h3 {
                font-size: 17px;
                margin-bottom: 9px;
            }

            .card p {
                color: #64748b;
                font-size: 13px;
                line-height: 1.6;
            }

            /* STATS */

            .stats {
                padding: 80px 6%;
                background:
                    radial-gradient(circle at 20% 30%, rgba(56, 189, 248, .12), transparent 25%),
                    linear-gradient(135deg, #0f172a, #172554);
                color: white;
            }

            .stats-grid {
                max-width: 1100px;
                margin: auto;
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 30px;
            }

            .stat-box {
                text-align: center;
                padding: 20px;
            }

            .stat-box i {
                color: #38bdf8;
                font-size: 22px;
                margin-bottom: 15px;
            }

            .stat-box h3 {
                font-size: 42px;
                margin-bottom: 8px;
            }

            .stat-box p {
                color: #94a3b8;
                font-size: 13px;
            }

            /* CTA */

            .cta {
                padding: 40px 6%;
                background: white;
            }

            .cta-box {
                max-width: 1100px;
                margin: auto;
                padding: 65px 50px;
                text-align: center;
                border-radius: 24px;
                background:
                    radial-gradient(circle at 80% 20%, rgba(99, 102, 241, .25), transparent 30%),
                    linear-gradient(135deg, #0f172a, #1e3a8a);
                color: white;
                position: relative;
                overflow: hidden;
            }

            .cta-box h2 {
                font-size: 40px;
                margin-bottom: 15px;
            }

            .cta-box p {
                color: #cbd5e1;
                max-width: 650px;
                margin: auto auto 30px;
                line-height: 1.7;
            }

            /* FOOTER */

            footer {
                background: linear-gradient(160deg, #020617 0%, #0f0a2e 45%, #1e1b4b 100%);
                color: white;
                padding: 60px 6% 25px;
                position: relative;
                overflow: hidden;
            }

            footer::before {
                content: "";
                position: absolute;
                width: 420px;
                height: 420px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(129, 92, 246, .20), transparent 70%);
                top: -140px;
                right: -120px;
                pointer-events: none;
            }

            footer::after {
                content: "";
                position: absolute;
                width: 320px;
                height: 320px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(56, 189, 248, .12), transparent 70%);
                bottom: -100px;
                left: -80px;
                pointer-events: none;
            }

            .footer-grid {
                max-width: 1200px;
                margin: auto;
                display: grid;
                grid-template-columns: 2fr 1fr 1fr 1fr;
                gap: 50px;
                padding-bottom: 45px;
                position: relative;
                z-index: 2;
            }

            .footer-brand p {
                color: #a5b4d8;
                font-size: 13px;
                line-height: 1.7;
                max-width: 330px;
                margin-top: 15px;
            }

            footer h4 {
                margin-bottom: 18px;
                font-size: 14px;
                color: #c4b5fd;
                letter-spacing: .3px;
            }

            footer ul {
                list-style: none;
            }

            footer li {
                margin-bottom: 11px;
            }

            footer li a {
                color: #a5b4d8;
                text-decoration: none;
                font-size: 13px;
                transition: .25s;
            }

            footer li a:hover {
                color: #a78bfa;
                padding-left: 3px;
            }

            .footer-bottom {
                max-width: 1200px;
                margin: auto;
                padding-top: 22px;
                border-top: 1px solid rgba(139, 92, 246, .18);
                display: flex;
                justify-content: space-between;
                gap: 20px;
                color: #7c86a8;
                font-size: 12px;
                position: relative;
                z-index: 2;
            }

            /* RESPONSIVE */

            @media (max-width: 1100px) {
                .hero-container {
                    grid-template-columns: 1fr;
                }

                .hero-content {
                    text-align: center;
                }

                .hero-description {
                    margin-left: auto;
                    margin-right: auto;
                }

                .hero-buttons {
                    justify-content: center;
                }

                .dashboard-wrapper {
                    max-width: 700px;
                    width: 100%;
                    margin: auto;
                }

                .card-grid {
                    grid-template-columns: repeat(3, 1fr);
                }
            }

            @media (max-width: 850px) {
                nav {
                    display: none;
                }

                .card-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .stats-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .footer-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            @media (max-width: 600px) {
                header {
                    padding: 14px 5%;
                }

                .logo-badge {
                    padding: 5px 12px;
                }

                .logo-img {
                    height: 26px;
                }

                .login-btn {
                    display: none;
                }

                .hero {
                    padding: 125px 5% 70px;
                }

                .hero h1 {
                    font-size: 42px;
                    letter-spacing: -1.5px;
                }

                .hero-description {
                    font-size: 16px;
                }

                .dashboard-card {
                    transform: none;
                }

                .floating-card {
                    display: none;
                }

                .mini-stats {
                    grid-template-columns: 1fr;
                }

                .modules {
                    padding: 70px 5%;
                }

                .section-header h2 {
                    font-size: 32px;
                }

                .card-grid {
                    grid-template-columns: 1fr;
                }

                .stats-grid {
                    grid-template-columns: 1fr 1fr;
                    gap: 10px;
                }

                .stat-box h3 {
                    font-size: 32px;
                }

                .cta {
                    padding: 70px 5%;
                }

                .cta-box {
                    padding: 45px 25px;
                }

                .cta-box h2 {
                    font-size: 30px;
                }

                .footer-grid {
                    grid-template-columns: 1fr;
                    gap: 30px;
                }

                .footer-bottom {
                    flex-direction: column;
                }
            }
        </style>

    </head>


<body>

    {{-- ============================================================
        FRONTEND HEADER
        ============================================================ --}}
    @include('partials.frontend.header')


    {{-- ============================================================
        PAGE CONTENT
        ============================================================ --}}
    <main>

        @yield('content')

    </main>


    {{-- ============================================================
        FRONTEND FOOTER
        ============================================================ --}}
    @include('partials.frontend.footer')
    
    
        @include('partials.ai-chat-widget')


    <!-- ============================================================
        JAVASCRIPT
        ============================================================ -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>