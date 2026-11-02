@extends('layouts.frontend.app')

@section('title', 'Geo-Fencing Attendance Software | AttenZ')

@section('meta_description', 'Manage employee attendance with AttenZ geo-fencing software. Support location-based attendance verification for offices, field teams and multiple work locations.')

@section('content')

<style>
    .geo-page {
        --geo-primary: #2563eb;
        --geo-primary-dark: #1d4ed8;
        --geo-dark: #10213b;
        --geo-text: #526176;
        --geo-light: #f4f8ff;
        --geo-border: #e3eaf4;
        color: var(--geo-dark);
        overflow: hidden;
    }

    .geo-page *,
    .geo-page *::before,
    .geo-page *::after {
        box-sizing: border-box;
    }

    .geo-page a {
        text-decoration: none !important;
    }

    .geo-container {
        width: 100%;
        max-width: 1180px;
        padding: 0 20px;
        margin: 0 auto;
    }

    .geo-section {
        padding: 82px 0;
    }

    .geo-section-light {
        background: var(--geo-light);
    }

    .geo-section-heading {
        max-width: 760px;
        margin: 0 auto 45px;
        text-align: center;
    }

    .geo-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--geo-primary);
        background: #eaf1ff;
        border-radius: 30px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .4px;
        margin-bottom: 18px;
    }

    .geo-section-heading h2 {
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 800;
        line-height: 1.25;
        margin: 0 0 16px;
        color: var(--geo-dark);
    }

    .geo-section-heading p {
        color: var(--geo-text);
        font-size: 16px;
        line-height: 1.8;
        margin: 0;
    }

    /* Hero */
    .geo-hero {
        position: relative;
        padding: 90px 0 85px;
        background:
            radial-gradient(circle at 85% 15%, rgba(96, 165, 250, .18), transparent 28%),
            linear-gradient(135deg, #f4f8ff 0%, #ffffff 55%, #edf4ff 100%);
    }

    .geo-hero-grid {
        display: grid;
        grid-template-columns: 1.08fr .92fr;
        align-items: center;
        gap: 55px;
    }

    .geo-hero-content h1 {
        color: var(--geo-dark);
        font-size: clamp(34px, 4.5vw, 54px);
        font-weight: 850;
        line-height: 1.16;
        letter-spacing: -1.2px;
        margin: 0 0 22px;
    }

    .geo-hero-content h1 span {
        color: var(--geo-primary);
    }

    .geo-hero-content > p {
        color: var(--geo-text);
        font-size: 17px;
        line-height: 1.85;
        margin: 0 0 18px;
    }

    .geo-hero-highlight {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        margin: 24px 0 30px;
        color: var(--geo-dark);
        font-size: 15px;
        line-height: 1.7;
        font-weight: 650;
    }

    .geo-hero-highlight i {
        color: var(--geo-primary);
        margin-top: 5px;
    }

    .geo-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
    }

    .geo-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 52px;
        padding: 14px 23px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        transition: all .25s ease;
        border: 1px solid transparent;
    }

    .geo-btn-primary {
        background: var(--geo-primary);
        color: #fff !important;
        box-shadow: 0 8px 20px rgba(37, 99, 235, .18);
    }

    .geo-btn-primary:hover {
        background: var(--geo-primary-dark);
        color: #fff !important;
        transform: translateY(-2px);
    }

    .geo-btn-outline {
        background: #fff;
        color: var(--geo-primary) !important;
        border-color: #cbdaf7;
    }

    .geo-btn-outline:hover {
        border-color: var(--geo-primary);
        background: #f5f8ff;
        transform: translateY(-2px);
    }

    .geo-hero-visual {
        position: relative;
        min-height: 390px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .geo-map-card {
        width: 100%;
        max-width: 460px;
        min-height: 360px;
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        border: 1px solid #dce7f7;
        background:
            linear-gradient(30deg, transparent 47%, rgba(255,255,255,.9) 48%, rgba(255,255,255,.9) 51%, transparent 52%),
            linear-gradient(145deg, #dceaff, #eff6ff 52%, #d8e8ff);
        box-shadow: 0 24px 65px rgba(31, 73, 130, .14);
    }

    .geo-map-grid {
        position: absolute;
        inset: 0;
        opacity: .45;
        background-image:
            linear-gradient(rgba(91, 132, 189, .16) 1px, transparent 1px),
            linear-gradient(90deg, rgba(91, 132, 189, .16) 1px, transparent 1px);
        background-size: 34px 34px;
    }

    .geo-road {
        position: absolute;
        height: 16px;
        background: rgba(255,255,255,.95);
        border: 1px solid rgba(155, 183, 221, .25);
        border-radius: 20px;
        transform-origin: center;
    }

    .geo-road-one {
        width: 125%;
        top: 36%;
        left: -12%;
        transform: rotate(-24deg);
    }

    .geo-road-two {
        width: 110%;
        top: 67%;
        left: -5%;
        transform: rotate(28deg);
    }

    .geo-road-three {
        width: 85%;
        top: 47%;
        left: 25%;
        transform: rotate(76deg);
    }

    .geo-fence-circle {
        position: absolute;
        width: 220px;
        height: 220px;
        border: 2px dashed #2563eb;
        border-radius: 50%;
        background: rgba(37, 99, 235, .09);
        left: 50%;
        top: 49%;
        transform: translate(-50%, -50%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .geo-fence-inner {
        width: 142px;
        height: 142px;
        border-radius: 50%;
        background: rgba(37, 99, 235, .11);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(37, 99, 235, .2);
    }

    .geo-location-pin {
        width: 76px;
        height: 76px;
        border-radius: 24px 24px 24px 8px;
        transform: rotate(-45deg);
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 12px 25px rgba(37, 99, 235, .28);
    }

    .geo-location-pin i {
        transform: rotate(45deg);
        color: #fff;
        font-size: 29px;
    }

    .geo-map-label {
        position: absolute;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border: 1px solid #e6edf8;
        border-radius: 13px;
        padding: 12px 15px;
        box-shadow: 0 10px 25px rgba(31, 73, 130, .1);
    }

    .geo-map-label i {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #eaf1ff;
        color: var(--geo-primary);
    }

    .geo-map-label strong {
        display: block;
        color: var(--geo-dark);
        font-size: 12px;
    }

    .geo-map-label small {
        display: block;
        color: #738198;
        font-size: 10px;
        margin-top: 3px;
    }

    .geo-map-label-top {
        top: 25px;
        left: 20px;
    }

    .geo-map-label-bottom {
        right: 18px;
        bottom: 24px;
    }

    /* Benefits */
    .geo-benefits-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .geo-benefit-card {
        height: 100%;
        padding: 30px 26px;
        background: #fff;
        border: 1px solid var(--geo-border);
        border-radius: 17px;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .geo-benefit-card:hover {
        transform: translateY(-5px);
        border-color: #bfd3fb;
        box-shadow: 0 16px 35px rgba(30, 64, 120, .08);
    }

    .geo-icon-box {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        border-radius: 15px;
        background: #eaf1ff;
        color: var(--geo-primary);
        font-size: 23px;
        margin-bottom: 21px;
    }

    .geo-benefit-card h3 {
        font-size: 19px;
        font-weight: 750;
        line-height: 1.4;
        margin: 0 0 12px;
        color: var(--geo-dark);
    }

    .geo-benefit-card p {
        color: var(--geo-text);
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    /* Definition */
    .geo-definition-grid {
        display: grid;
        grid-template-columns: .9fr 1.1fr;
        gap: 55px;
        align-items: center;
    }

    .geo-definition-visual {
        min-height: 330px;
        padding: 35px;
        border-radius: 24px;
        background: linear-gradient(145deg, #e5efff, #f7faff);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .geo-definition-graphic {
        width: 235px;
        height: 235px;
        border-radius: 50%;
        background: rgba(37, 99, 235, .09);
        border: 2px dashed #78a1f4;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .geo-definition-graphic::before {
        content: "";
        position: absolute;
        width: 165px;
        height: 165px;
        border-radius: 50%;
        background: rgba(37, 99, 235, .1);
        border: 1px solid #b4cdfb;
    }

    .geo-definition-center {
        z-index: 1;
        width: 94px;
        height: 94px;
        border-radius: 24px;
        background: var(--geo-primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        box-shadow: 0 12px 30px rgba(37, 99, 235, .25);
    }

    .geo-definition-content h2 {
        font-size: clamp(27px, 3.4vw, 38px);
        font-weight: 800;
        line-height: 1.25;
        margin: 0 0 20px;
    }

    .geo-definition-content p {
        color: var(--geo-text);
        line-height: 1.9;
        font-size: 15px;
        margin: 0 0 16px;
    }

    .geo-check-list {
        list-style: none;
        padding: 0;
        margin: 23px 0 0;
    }

    .geo-check-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 15px;
        color: var(--geo-dark);
        font-size: 14px;
        line-height: 1.7;
    }

    .geo-check-list i {
        color: #16a36a;
        margin-top: 4px;
    }

    /* Steps */
    .geo-steps-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 17px;
    }

    .geo-step-card {
        padding: 26px 19px;
        border: 1px solid var(--geo-border);
        background: #fff;
        border-radius: 16px;
        position: relative;
    }

    .geo-step-number {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: var(--geo-primary);
        color: #fff;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 22px;
    }

    .geo-step-card h3 {
        font-size: 17px;
        line-height: 1.45;
        font-weight: 750;
        margin: 0 0 12px;
    }

    .geo-step-card p {
        font-size: 13px;
        color: var(--geo-text);
        line-height: 1.8;
        margin: 0;
    }

    /* Who benefits */
    .geo-audience-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .geo-audience-item {
        display: flex;
        align-items: center;
        gap: 13px;
        background: #fff;
        padding: 19px 17px;
        border: 1px solid var(--geo-border);
        border-radius: 13px;
        min-height: 80px;
    }

    .geo-audience-item i {
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1ff;
        color: var(--geo-primary);
        border-radius: 10px;
        font-size: 16px;
    }

    .geo-audience-item span {
        font-size: 14px;
        line-height: 1.5;
        font-weight: 650;
        color: var(--geo-dark);
    }

    .geo-note {
        max-width: 850px;
        margin: 26px auto 0;
        padding: 17px 20px;
        border-radius: 12px;
        background: #fff9e9;
        border: 1px solid #f5e7bd;
        color: #765a1e;
        font-size: 13px;
        line-height: 1.8;
    }

    .geo-note i {
        margin-right: 7px;
    }

    /* Why AttenZ */
    .geo-why-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .geo-why-item {
        display: flex;
        gap: 17px;
        align-items: flex-start;
        padding: 24px;
        background: #fff;
        border: 1px solid var(--geo-border);
        border-radius: 15px;
    }

    .geo-why-item > i {
        flex: 0 0 45px;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--geo-primary);
        background: #eaf1ff;
        border-radius: 12px;
        font-size: 19px;
    }

    .geo-why-item h3 {
        font-size: 17px;
        margin: 0 0 8px;
        font-weight: 750;
    }

    .geo-why-item p {
        color: var(--geo-text);
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    /* FAQ */
    .geo-faq-list {
        max-width: 900px;
        margin: 0 auto;
    }

    .geo-faq-item {
        padding: 23px 25px;
        background: #fff;
        border: 1px solid var(--geo-border);
        border-radius: 14px;
        margin-bottom: 14px;
    }

    .geo-faq-item h3 {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 17px;
        line-height: 1.5;
        font-weight: 750;
        margin: 0 0 10px;
        color: var(--geo-dark);
    }

    .geo-faq-item h3 i {
        color: var(--geo-primary);
        margin-top: 4px;
    }

    .geo-faq-item p {
        padding-left: 29px;
        color: var(--geo-text);
        font-size: 14px;
        line-height: 1.85;
        margin: 0;
    }

    /* CTA */
    .geo-cta-wrap {
        padding: 0 0 82px;
        background: var(--geo-section-bg, #fff);
    }

    .geo-cta {
        position: relative;
        overflow: hidden;
        padding: 58px 35px;
        text-align: center;
        border-radius: 25px;
        background: linear-gradient(125deg, #1745a5 0%, #2563eb 60%, #4088fa 100%);
        color: #fff;
    }

    .geo-cta::before,
    .geo-cta::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        pointer-events: none;
    }

    .geo-cta::before {
        width: 300px;
        height: 300px;
        top: -180px;
        left: -80px;
    }

    .geo-cta::after {
        width: 350px;
        height: 350px;
        bottom: -240px;
        right: -50px;
    }

    .geo-cta-content {
        position: relative;
        z-index: 1;
        max-width: 760px;
        margin: 0 auto;
    }

    .geo-cta h2 {
        font-size: clamp(28px, 4vw, 40px);
        line-height: 1.25;
        font-weight: 800;
        margin: 0 0 17px;
        color: #fff;
    }

    .geo-cta p {
        color: rgba(255,255,255,.88);
        font-size: 16px;
        line-height: 1.85;
        margin: 0 auto 28px;
    }

    .geo-cta .geo-btn-primary {
        color: var(--geo-primary) !important;
        background: #fff;
        box-shadow: none;
    }

    .geo-cta .geo-btn-primary:hover {
        background: #eef4ff;
        color: var(--geo-primary-dark) !important;
    }

    .geo-contact-details {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 18px 28px;
        margin-top: 27px;
        font-size: 14px;
    }

    .geo-contact-details a {
        color: #fff !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        opacity: .95;
    }

    .geo-contact-details a:hover {
        opacity: 1;
    }

    .geo-tagline {
        margin-top: 27px;
        font-size: 13px;
        color: rgba(255,255,255,.85);
        letter-spacing: .3px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .geo-section {
            padding: 65px 0;
        }

        .geo-hero {
            padding: 65px 0;
        }

        .geo-hero-grid,
        .geo-definition-grid {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .geo-hero-content {
            text-align: center;
        }

        .geo-hero-highlight {
            justify-content: center;
            text-align: left;
        }

        .geo-actions {
            justify-content: center;
        }

        .geo-hero-visual {
            min-height: 340px;
        }

        .geo-map-card {
            max-width: 500px;
        }

        .geo-benefits-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .geo-steps-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .geo-audience-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .geo-definition-visual {
            min-height: 290px;
        }
    }

    @media (max-width: 575px) {
        .geo-container {
            padding: 0 16px;
        }

        .geo-section {
            padding: 52px 0;
        }

        .geo-hero {
            padding: 48px 0;
        }

        .geo-hero-content h1 {
            font-size: 34px;
            letter-spacing: -.7px;
        }

        .geo-hero-content > p {
            font-size: 15px;
        }

        .geo-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .geo-btn {
            width: 100%;
        }

        .geo-hero-visual {
            min-height: 300px;
        }

        .geo-map-card {
            min-height: 300px;
            border-radius: 20px;
        }

        .geo-fence-circle {
            width: 185px;
            height: 185px;
        }

        .geo-fence-inner {
            width: 120px;
            height: 120px;
        }

        .geo-location-pin {
            width: 62px;
            height: 62px;
            border-radius: 20px 20px 20px 7px;
        }

        .geo-location-pin i {
            font-size: 24px;
        }

        .geo-map-label {
            padding: 8px 10px;
            gap: 7px;
        }

        .geo-map-label i {
            width: 29px;
            height: 29px;
            font-size: 12px;
        }

        .geo-map-label-top {
            top: 13px;
            left: 10px;
        }

        .geo-map-label-bottom {
            right: 10px;
            bottom: 13px;
        }

        .geo-benefits-grid,
        .geo-steps-grid,
        .geo-audience-grid,
        .geo-why-grid {
            grid-template-columns: 1fr;
        }

        .geo-section-heading {
            margin-bottom: 30px;
        }

        .geo-section-heading h2,
        .geo-definition-content h2 {
            font-size: 29px;
        }

        .geo-benefit-card {
            padding: 25px 22px;
        }

        .geo-definition-visual {
            min-height: 250px;
            padding: 20px;
        }

        .geo-definition-graphic {
            width: 200px;
            height: 200px;
        }

        .geo-definition-graphic::before {
            width: 145px;
            height: 145px;
        }

        .geo-definition-center {
            width: 78px;
            height: 78px;
            font-size: 30px;
        }

        .geo-faq-item {
            padding: 20px 17px;
        }

        .geo-faq-item h3 {
            font-size: 15px;
        }

        .geo-faq-item p {
            padding-left: 0;
            font-size: 13px;
        }

        .geo-cta-wrap {
            padding-bottom: 50px;
        }

        .geo-cta {
            padding: 42px 20px;
            border-radius: 19px;
        }

        .geo-cta h2 {
            font-size: 29px;
        }

        .geo-cta p {
            font-size: 14px;
        }

        .geo-contact-details {
            flex-direction: column;
            align-items: center;
            gap: 13px;
        }
    }
</style>

<div class="geo-page">

    {{-- Hero Section --}}
    <section class="geo-hero">
        <div class="geo-container">
            <div class="geo-hero-grid">

                <div class="geo-hero-content">
                    <div class="geo-eyebrow">
                        <i class="fa-solid fa-location-dot"></i>
                        Location-Based Attendance
                    </div>

                    <h1>
                        Geo-Fencing <span>Attendance Software</span>
                    </h1>

                    <p>
                        Manage employee attendance with location-based verification.
                        AttenZ helps organizations configure authorized workplace areas
                        and organize attendance processes for offices, field teams and
                        multiple work locations.
                    </p>

                    <div class="geo-hero-highlight">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>
                            Simplify attendance. Support workplace compliance.
                            Manage your workforce smarter.
                        </span>
                    </div>

                    <div class="geo-actions">
                        <a href="{{ route('landing.request-demo') }}" class="geo-btn geo-btn-primary">
                            Book a Demo
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="#geo-benefits" class="geo-btn geo-btn-outline">
                            Explore AttenZ
                            <i class="fa-solid fa-angle-down"></i>
                        </a>
                    </div>
                </div>

                <div class="geo-hero-visual">
                    <div class="geo-map-card">
                        <div class="geo-map-grid"></div>
                        <div class="geo-road geo-road-one"></div>
                        <div class="geo-road geo-road-two"></div>
                        <div class="geo-road geo-road-three"></div>

                        <div class="geo-fence-circle">
                            <div class="geo-fence-inner">
                                <div class="geo-location-pin">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                            </div>
                        </div>

                        <div class="geo-map-label geo-map-label-top">
                            <i class="fa-solid fa-building"></i>
                            <div>
                                <strong>Authorized Workplace</strong>
                                <small>Configured location</small>
                            </div>
                        </div>

                        <div class="geo-map-label geo-map-label-bottom">
                            <i class="fa-solid fa-shield-halved"></i>
                            <div>
                                <strong>Geo-Fencing</strong>
                                <small>Location verification</small>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Introduction --}}
    <section class="geo-section">
        <div class="geo-container">
            <div class="geo-definition-grid">

                <div class="geo-definition-visual">
                    <div class="geo-definition-graphic">
                        <div class="geo-definition-center">
                            <i class="fa-solid fa-location-crosshairs"></i>
                        </div>
                    </div>
                </div>

                <div class="geo-definition-content">
                    <div class="geo-eyebrow">
                        <i class="fa-solid fa-circle-info"></i>
                        Understanding Geo-Fencing
                    </div>

                    <h2>What Is Geo-Fencing in Attendance Management?</h2>

                    <p>
                        Geo-fencing is a location-based technology that establishes
                        a virtual boundary around a specified geographical area, such
                        as an office, workplace or another authorized location.
                    </p>

                    <p>
                        When configured and enabled, geo-fencing can help organizations
                        verify whether an employee is within a designated area when
                        recording attendance.
                    </p>

                    <p>
                        AttenZ brings geo-fencing into employee attendance management
                        to help businesses organize attendance procedures and support
                        their workplace requirements.
                    </p>

                    <ul class="geo-check-list">
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Configure designated workplace areas where supported.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Support location-based attendance workflows.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Review available attendance information in a structured way.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- Key Benefits --}}
    <section class="geo-section geo-section-light" id="geo-benefits">
        <div class="geo-container">

            <div class="geo-section-heading">
                <div class="geo-eyebrow">
                    <i class="fa-solid fa-star"></i>
                    Key Benefits
                </div>

                <h2>Key Benefits of AttenZ Geo-Fencing</h2>

                <p>
                    Support your attendance procedures with location-based workflows
                    designed around your organization's operational requirements.
                </p>
            </div>

            <div class="geo-benefits-grid">

                <div class="geo-benefit-card">
                    <div class="geo-icon-box">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h3>Location-Based Attendance Verification</h3>
                    <p>
                        Use configured workplace boundaries to support attendance
                        verification based on employee location where the feature is enabled.
                    </p>
                </div>

                <div class="geo-benefit-card">
                    <div class="geo-icon-box">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <h3>Support for Office Attendance</h3>
                    <p>
                        Establish location-based attendance workflows for designated
                        office premises and other approved work locations.
                    </p>
                </div>

                <div class="geo-benefit-card">
                    <div class="geo-icon-box">
                        <i class="fa-solid fa-people-group"></i>
                    </div>
                    <h3>Field Employee Attendance</h3>
                    <p>
                        Support attendance processes at designated customer sites,
                        project locations and authorized field work areas, subject
                        to the available configuration.
                    </p>
                </div>

                <div class="geo-benefit-card">
                    <div class="geo-icon-box">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3>Better Attendance Administration</h3>
                    <p>
                        Help HR teams and managers review available location-related
                        attendance information alongside other attendance records.
                    </p>
                </div>

                <div class="geo-benefit-card">
                    <div class="geo-icon-box">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                    <h3>Reduced Manual Processes</h3>
                    <p>
                        Support a more structured digital attendance process and
                        reduce the need for manual location-related attendance checks.
                    </p>
                </div>

                <div class="geo-benefit-card">
                    <div class="geo-icon-box">
                        <i class="fa-solid fa-sliders"></i>
                    </div>
                    <h3>Flexible Workplace Management</h3>
                    <p>
                        Explore location-based attendance workflows according to
                        your operational requirements and supported AttenZ settings.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="geo-section">
        <div class="geo-container">

            <div class="geo-section-heading">
                <div class="geo-eyebrow">
                    <i class="fa-solid fa-list-check"></i>
                    Simple Workflow
                </div>

                <h2>How Does Geo-Fencing Attendance Work?</h2>

                <p>
                    Follow a structured workflow to set up and manage location-based
                    attendance according to your organization's requirements.
                </p>
            </div>

            <div class="geo-steps-grid">

                <div class="geo-step-card">
                    <div class="geo-step-number">01</div>
                    <h3>Define the Authorized Location</h3>
                    <p>
                        Configure the relevant workplace area according to the
                        available AttenZ settings.
                    </p>
                </div>

                <div class="geo-step-card">
                    <div class="geo-step-number">02</div>
                    <h3>Set Up Employee Attendance</h3>
                    <p>
                        Add employees and configure applicable attendance
                        procedures through the supported system.
                    </p>
                </div>

                <div class="geo-step-card">
                    <div class="geo-step-number">03</div>
                    <h3>Enable Geo-Fencing</h3>
                    <p>
                        Activate and configure the geo-fencing facility where
                        available for your organization.
                    </p>
                </div>

                <div class="geo-step-card">
                    <div class="geo-step-number">04</div>
                    <h3>Record Attendance</h3>
                    <p>
                        Employees use the supported attendance process, with
                        location verification applied according to configured rules.
                    </p>
                </div>

                <div class="geo-step-card">
                    <div class="geo-step-number">05</div>
                    <h3>Review Attendance Records</h3>
                    <p>
                        Authorized administrators review available attendance
                        information and address discrepancies according to policy.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Who Can Benefit --}}
    <section class="geo-section geo-section-light">
        <div class="geo-container">

            <div class="geo-section-heading">
                <div class="geo-eyebrow">
                    <i class="fa-solid fa-users"></i>
                    Designed for Different Teams
                </div>

                <h2>Who Can Benefit from Geo-Fencing Attendance?</h2>

                <p>
                    Location-based attendance may be useful for organizations
                    that need structured attendance procedures across designated
                    workplaces and work locations.
                </p>
            </div>

            <div class="geo-audience-grid">

                <div class="geo-audience-item">
                    <i class="fa-solid fa-building"></i>
                    <span>Office-Based Companies</span>
                </div>

                <div class="geo-audience-item">
                    <i class="fa-solid fa-map-location-dot"></i>
                    <span>Multiple Work Locations</span>
                </div>

                <div class="geo-audience-item">
                    <i class="fa-solid fa-briefcase"></i>
                    <span>Sales and Field Teams</span>
                </div>

                <div class="geo-audience-item">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>Recruitment and Staffing</span>
                </div>

                <div class="geo-audience-item">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <span>Service and Maintenance Teams</span>
                </div>

                <div class="geo-audience-item">
                    <i class="fa-solid fa-store"></i>
                    <span>Small and Medium Businesses</span>
                </div>

                <div class="geo-audience-item">
                    <i class="fa-solid fa-people-roof"></i>
                    <span>Distributed Workforces</span>
                </div>

                <div class="geo-audience-item">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Structured HR Operations</span>
                </div>

            </div>

            <div class="geo-note">
                <i class="fa-solid fa-circle-exclamation"></i>
                <strong>Important:</strong>
                Suitability and behavior depend on the work environment, device
                permissions, location settings and supported AttenZ configuration.
            </div>

        </div>
    </section>

    {{-- Why Choose AttenZ --}}
    <section class="geo-section">
        <div class="geo-container">

            <div class="geo-section-heading">
                <div class="geo-eyebrow">
                    <i class="fa-solid fa-shield-halved"></i>
                    Why Choose AttenZ?
                </div>

                <h2>Smarter Attendance Management for Your Workforce</h2>

                <p>
                    AttenZ combines employee attendance management with practical
                    features designed to support everyday HR administration.
                </p>
            </div>

            <div class="geo-why-grid">

                <div class="geo-why-item">
                    <i class="fa-solid fa-hand-pointer"></i>
                    <div>
                        <h3>Easy-to-Use Digital Process</h3>
                        <p>
                            Support a convenient digital attendance process for
                            employees and authorized administrators.
                        </p>
                    </div>
                </div>

                <div class="geo-why-item">
                    <i class="fa-solid fa-location-crosshairs"></i>
                    <div>
                        <h3>Location-Based Verification</h3>
                        <p>
                            Use configured geo-fencing workflows where the feature
                            is available and enabled for your organization.
                        </p>
                    </div>
                </div>

                <div class="geo-why-item">
                    <i class="fa-solid fa-folder-open"></i>
                    <div>
                        <h3>Organized Attendance Records</h3>
                        <p>
                            Review available employee attendance history and
                            related information in a more structured way.
                        </p>
                    </div>
                </div>

                <div class="geo-why-item">
                    <i class="fa-solid fa-eye"></i>
                    <div>
                        <h3>Workforce Visibility</h3>
                        <p>
                            Help authorized administrators manage attendance
                            information according to organizational policies.
                        </p>
                    </div>
                </div>

                <div class="geo-why-item">
                    <i class="fa-solid fa-wallet"></i>
                    <div>
                        <h3>Cost-Friendly Approach</h3>
                        <p>
                            Explore a practical attendance management solution
                            aligned with your organization's needs.
                        </p>
                    </div>
                </div>

                <div class="geo-why-item">
                    <i class="fa-solid fa-gears"></i>
                    <div>
                        <h3>Support for HR Workflows</h3>
                        <p>
                            Bring location-based attendance into your broader
                            employee attendance management process.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="geo-section geo-section-light">
        <div class="geo-container">

            <div class="geo-section-heading">
                <div class="geo-eyebrow">
                    <i class="fa-solid fa-circle-question"></i>
                    Frequently Asked Questions
                </div>

                <h2>Geo-Fencing Attendance FAQs</h2>

                <p>
                    Find answers to common questions about location-based
                    attendance management with AttenZ.
                </p>
            </div>

            <div class="geo-faq-list">

                <div class="geo-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        What is geo-fencing attendance software?
                    </h3>
                    <p>
                        Geo-fencing attendance software uses virtual geographical
                        boundaries to support employee attendance verification
                        at designated locations.
                    </p>
                </div>

                <div class="geo-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does AttenZ offer geo-fencing?
                    </h3>
                    <p>
                        Yes, AttenZ includes a geo-fencing facility. Its availability
                        and behavior depend on the supported configuration and
                        enabled settings.
                    </p>
                </div>

                <div class="geo-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can geo-fencing help manage field employees?
                    </h3>
                    <p>
                        It can support location-based attendance at designated
                        work locations where the feature and required device
                        permissions are supported. Confirm the intended workflow
                        with the AttenZ team before implementation.
                    </p>
                </div>

                <div class="geo-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does geo-fencing require location access?
                    </h3>
                    <p>
                        Location-based verification generally requires appropriate
                        device location permissions. Exact permissions and
                        collection behavior depend on how the application is configured.
                    </p>
                </div>

                <div class="geo-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can geo-fencing prevent attendance from unauthorized locations?
                    </h3>
                    <p>
                        Geo-fencing can support location-based attendance rules,
                        but its effectiveness depends on implementation, device
                        capabilities and configuration. Location information alone
                        should not be treated as a guarantee of an employee's presence.
                    </p>
                </div>

                <div class="geo-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Is geo-fencing suitable for small businesses?
                    </h3>
                    <p>
                        Geo-fencing may help small businesses that need a more
                        structured way to manage attendance at designated workplaces.
                        The right setup depends on operational requirements.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="geo-cta-wrap">
        <div class="geo-container">
            <div class="geo-cta">
                <div class="geo-cta-content">

                    <div class="geo-eyebrow">
                        <i class="fa-solid fa-location-dot"></i>
                        Smart Attendance with AttenZ
                    </div>

                    <h2>Simplify Location-Based Attendance with AttenZ</h2>

                    <p>
                        Looking for a more organized way to manage employee
                        attendance at designated workplaces? Explore how digital
                        attendance management and geo-fencing can support your
                        organization's HR processes.
                        <br>
                        Geo-fencing, automated punch in/out and payroll-ready
                        attendance reports — explore the available features with our team.
                    </p>

                    <a href="{{ route('landing.request-demo') }}" class="geo-btn geo-btn-primary">
                        Book Your AttenZ Demo Today
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <div class="geo-contact-details">
                        <a href="https://attenz.in/" target="_blank" rel="noopener noreferrer">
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

                    <div class="geo-tagline">
                        AttenZ — Smart &amp; Simple Employee Attendance Management.
                    </div>

                </div>
            </div>
        </div>
    </section>

</div>

@endsection