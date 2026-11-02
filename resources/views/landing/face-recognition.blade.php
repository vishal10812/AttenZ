@extends('layouts.frontend.app')

@section('title', 'Face Recognition Attendance Software | AttenZ')

@section('meta_description', 'Simplify employee attendance with AttenZ face recognition attendance software. Explore digital attendance management, identity verification and workforce administration features.')

@section('content')

<style>
    .fr-page {
        --fr-primary: #2563eb;
        --fr-primary-dark: #1d4ed8;
        --fr-dark: #10213b;
        --fr-text: #526176;
        --fr-light: #f4f8ff;
        --fr-border: #e3eaf4;
        color: var(--fr-dark);
        overflow: hidden;
    }

    .fr-page *,
    .fr-page *::before,
    .fr-page *::after {
        box-sizing: border-box;
    }

    .fr-page a {
        text-decoration: none !important;
    }

    .fr-container {
        width: 100%;
        max-width: 1180px;
        padding: 0 20px;
        margin: 0 auto;
    }

    .fr-section {
        padding: 80px 0;
    }

    .fr-light {
        background: var(--fr-light);
    }

    .fr-heading {
        max-width: 760px;
        text-align: center;
        margin: 0 auto 44px;
    }

    .fr-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 30px;
        background: #eaf1ff;
        color: var(--fr-primary);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .fr-heading h2 {
        font-size: clamp(28px, 4vw, 40px);
        line-height: 1.25;
        font-weight: 800;
        margin: 0 0 15px;
        color: var(--fr-dark);
    }

    .fr-heading p {
        color: var(--fr-text);
        font-size: 16px;
        line-height: 1.8;
        margin: 0;
    }

    /* Hero */
    .fr-hero {
        padding: 88px 0;
        background:
            radial-gradient(circle at 85% 15%, rgba(96, 165, 250, .18), transparent 28%),
            linear-gradient(135deg, #f4f8ff 0%, #ffffff 55%, #edf4ff 100%);
    }

    .fr-hero-grid {
        display: grid;
        grid-template-columns: 1.08fr .92fr;
        gap: 55px;
        align-items: center;
    }

    .fr-hero-content h1 {
        font-size: clamp(34px, 4.5vw, 54px);
        line-height: 1.16;
        font-weight: 850;
        letter-spacing: -1px;
        color: var(--fr-dark);
        margin: 0 0 22px;
    }

    .fr-hero-content h1 span {
        color: var(--fr-primary);
    }

    .fr-hero-content > p {
        color: var(--fr-text);
        font-size: 17px;
        line-height: 1.85;
        margin: 0 0 17px;
    }

    .fr-hero-highlight {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 24px 0 29px;
        font-size: 15px;
        line-height: 1.75;
        font-weight: 650;
    }

    .fr-hero-highlight i {
        color: var(--fr-primary);
        margin-top: 5px;
    }

    .fr-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
    }

    .fr-btn {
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

    .fr-btn-primary {
        color: #fff !important;
        background: var(--fr-primary);
        box-shadow: 0 8px 20px rgba(37, 99, 235, .18);
    }

    .fr-btn-primary:hover {
        color: #fff !important;
        background: var(--fr-primary-dark);
        transform: translateY(-2px);
    }

    .fr-btn-outline {
        color: var(--fr-primary) !important;
        background: #fff;
        border-color: #cbdaf7;
    }

    .fr-btn-outline:hover {
        color: var(--fr-primary-dark) !important;
        border-color: var(--fr-primary);
        background: #f5f8ff;
        transform: translateY(-2px);
    }

    /* Hero visual */
    .fr-visual {
        min-height: 380px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .fr-visual-card {
        position: relative;
        width: 100%;
        max-width: 450px;
        min-height: 365px;
        border: 1px solid #dce7f7;
        border-radius: 27px;
        background:
            radial-gradient(circle at 50% 40%, #ffffff 0%, #f0f6ff 45%, #dceaff 100%);
        box-shadow: 0 24px 65px rgba(31, 73, 130, .14);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .fr-visual-pattern {
        position: absolute;
        inset: 0;
        opacity: .5;
        background-image:
            linear-gradient(rgba(91, 132, 189, .12) 1px, transparent 1px),
            linear-gradient(90deg, rgba(91, 132, 189, .12) 1px, transparent 1px);
        background-size: 30px 30px;
    }

    .fr-face-frame {
        width: 210px;
        height: 245px;
        position: relative;
        z-index: 1;
        border: 2px dashed #78a1f4;
        border-radius: 105px 105px 85px 85px;
        background: rgba(37, 99, 235, .07);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .fr-face-icon {
        width: 150px;
        height: 175px;
        border-radius: 80px 80px 65px 65px;
        background: linear-gradient(145deg, #2563eb, #1745a5);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        box-shadow: 0 16px 35px rgba(37, 99, 235, .25);
    }

    .fr-face-icon i {
        font-size: 75px;
    }

    .fr-corner {
        position: absolute;
        z-index: 2;
        width: 25px;
        height: 25px;
        border-color: #2563eb;
        border-style: solid;
    }

    .fr-corner-tl {
        top: 45px;
        left: 48px;
        border-width: 3px 0 0 3px;
        border-radius: 7px 0 0 0;
    }

    .fr-corner-tr {
        top: 45px;
        right: 48px;
        border-width: 3px 3px 0 0;
        border-radius: 0 7px 0 0;
    }

    .fr-corner-bl {
        bottom: 45px;
        left: 48px;
        border-width: 0 0 3px 3px;
        border-radius: 0 0 0 7px;
    }

    .fr-corner-br {
        bottom: 45px;
        right: 48px;
        border-width: 0 3px 3px 0;
        border-radius: 0 0 7px 0;
    }

    .fr-scan-label {
        position: absolute;
        z-index: 3;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 15px;
        background: #fff;
        border: 1px solid #e6edf8;
        border-radius: 13px;
        box-shadow: 0 10px 25px rgba(31, 73, 130, .1);
    }

    .fr-scan-label i {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #eaf1ff;
        color: var(--fr-primary);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .fr-scan-label strong {
        display: block;
        font-size: 12px;
        color: var(--fr-dark);
    }

    .fr-scan-label small {
        display: block;
        color: #738198;
        font-size: 10px;
        margin-top: 3px;
    }

    .fr-label-top {
        top: 22px;
        left: 15px;
    }

    .fr-label-bottom {
        bottom: 22px;
        right: 15px;
    }

    /* Definition */
    .fr-definition-grid {
        display: grid;
        grid-template-columns: .9fr 1.1fr;
        gap: 55px;
        align-items: center;
    }

    .fr-definition-visual {
        min-height: 330px;
        padding: 30px;
        background: linear-gradient(145deg, #e5efff, #f7faff);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .fr-definition-icon {
        width: 210px;
        height: 210px;
        border-radius: 50%;
        background: rgba(37, 99, 235, .09);
        border: 2px dashed #78a1f4;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .fr-definition-icon::before {
        content: "";
        position: absolute;
        width: 155px;
        height: 155px;
        border-radius: 50%;
        background: rgba(37, 99, 235, .1);
        border: 1px solid #b4cdfb;
    }

    .fr-definition-icon i {
        z-index: 1;
        width: 95px;
        height: 95px;
        border-radius: 25px;
        background: var(--fr-primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        box-shadow: 0 12px 30px rgba(37, 99, 235, .25);
    }

    .fr-definition-content h2 {
        font-size: clamp(27px, 3.4vw, 38px);
        line-height: 1.25;
        font-weight: 800;
        margin: 0 0 20px;
    }

    .fr-definition-content p {
        color: var(--fr-text);
        font-size: 15px;
        line-height: 1.9;
        margin: 0 0 15px;
    }

    .fr-check-list {
        list-style: none;
        padding: 0;
        margin: 23px 0 0;
    }

    .fr-check-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
        font-size: 14px;
        line-height: 1.7;
    }

    .fr-check-list i {
        color: #16a36a;
        margin-top: 4px;
    }

    /* Benefits */
    .fr-benefits-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .fr-benefit-card {
        height: 100%;
        padding: 29px 25px;
        border: 1px solid var(--fr-border);
        background: #fff;
        border-radius: 17px;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .fr-benefit-card:hover {
        transform: translateY(-5px);
        border-color: #bfd3fb;
        box-shadow: 0 16px 35px rgba(30, 64, 120, .08);
    }

    .fr-icon-box {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1ff;
        color: var(--fr-primary);
        border-radius: 15px;
        font-size: 23px;
        margin-bottom: 21px;
    }

    .fr-benefit-card h3 {
        color: var(--fr-dark);
        font-size: 19px;
        font-weight: 750;
        line-height: 1.4;
        margin: 0 0 12px;
    }

    .fr-benefit-card p {
        color: var(--fr-text);
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    /* Steps */
    .fr-steps-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .fr-step-card {
        padding: 27px 21px;
        background: #fff;
        border: 1px solid var(--fr-border);
        border-radius: 16px;
    }

    .fr-step-number {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: var(--fr-primary);
        color: #fff;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 21px;
    }

    .fr-step-card h3 {
        font-size: 17px;
        line-height: 1.45;
        font-weight: 750;
        margin: 0 0 12px;
    }

    .fr-step-card p {
        color: var(--fr-text);
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    .fr-step-note {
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

    .fr-step-note i {
        color: var(--fr-primary);
        margin-right: 7px;
    }

    /* Audience */
    .fr-audience-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
    }

    .fr-audience-item {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 82px;
        padding: 19px;
        background: #fff;
        border: 1px solid var(--fr-border);
        border-radius: 13px;
    }

    .fr-audience-item i {
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #eaf1ff;
        color: var(--fr-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .fr-audience-item span {
        color: var(--fr-dark);
        font-size: 14px;
        line-height: 1.5;
        font-weight: 650;
    }

    .fr-audience-note {
        max-width: 850px;
        margin: 25px auto 0;
        padding: 17px 20px;
        background: #fff9e9;
        border: 1px solid #f5e7bd;
        border-radius: 12px;
        color: #765a1e;
        font-size: 13px;
        line-height: 1.8;
    }

    .fr-audience-note i {
        margin-right: 7px;
    }

    /* Why AttenZ */
    .fr-why-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .fr-why-item {
        display: flex;
        align-items: flex-start;
        gap: 17px;
        padding: 24px;
        background: #fff;
        border: 1px solid var(--fr-border);
        border-radius: 15px;
    }

    .fr-why-item > i {
        flex: 0 0 45px;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1ff;
        color: var(--fr-primary);
        border-radius: 12px;
        font-size: 19px;
    }

    .fr-why-item h3 {
        font-size: 17px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .fr-why-item p {
        color: var(--fr-text);
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    /* Privacy */
    .fr-privacy-box {
        display: flex;
        gap: 22px;
        align-items: flex-start;
        max-width: 1000px;
        margin: 0 auto;
        padding: 32px;
        background: #fff;
        border: 1px solid var(--fr-border);
        border-radius: 18px;
        box-shadow: 0 10px 35px rgba(30, 64, 120, .04);
    }

    .fr-privacy-icon {
        flex: 0 0 58px;
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #eaf1ff;
        color: var(--fr-primary);
        font-size: 25px;
    }

    .fr-privacy-content h3 {
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 12px;
    }

    .fr-privacy-content > p {
        color: var(--fr-text);
        font-size: 14px;
        line-height: 1.85;
        margin: 0 0 15px;
    }

    .fr-privacy-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .fr-privacy-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 11px;
        color: var(--fr-dark);
        font-size: 14px;
        line-height: 1.7;
    }

    .fr-privacy-list i {
        color: #16a36a;
        margin-top: 4px;
    }

    /* FAQ */
    .fr-faq-list {
        max-width: 900px;
        margin: 0 auto;
    }

    .fr-faq-item {
        padding: 23px 25px;
        background: #fff;
        border: 1px solid var(--fr-border);
        border-radius: 14px;
        margin-bottom: 14px;
    }

    .fr-faq-item h3 {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: var(--fr-dark);
        font-size: 17px;
        line-height: 1.5;
        font-weight: 750;
        margin: 0 0 10px;
    }

    .fr-faq-item h3 i {
        color: var(--fr-primary);
        margin-top: 4px;
    }

    .fr-faq-item p {
        padding-left: 29px;
        color: var(--fr-text);
        font-size: 14px;
        line-height: 1.85;
        margin: 0;
    }

    /* CTA */
    .fr-cta-wrap {
        padding: 0 0 80px;
    }

    .fr-cta {
        position: relative;
        overflow: hidden;
        padding: 58px 35px;
        border-radius: 25px;
        text-align: center;
        color: #fff;
        background: linear-gradient(125deg, #1745a5 0%, #2563eb 60%, #4088fa 100%);
    }

    .fr-cta::before,
    .fr-cta::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        pointer-events: none;
    }

    .fr-cta::before {
        width: 300px;
        height: 300px;
        top: -180px;
        left: -80px;
    }

    .fr-cta::after {
        width: 350px;
        height: 350px;
        bottom: -240px;
        right: -50px;
    }

    .fr-cta-content {
        position: relative;
        z-index: 1;
        max-width: 780px;
        margin: 0 auto;
    }

    .fr-cta h2 {
        color: #fff;
        font-size: clamp(28px, 4vw, 40px);
        line-height: 1.25;
        font-weight: 800;
        margin: 0 0 17px;
    }

    .fr-cta p {
        color: rgba(255,255,255,.88);
        font-size: 16px;
        line-height: 1.85;
        margin: 0 auto 27px;
    }

    .fr-cta .fr-btn-primary {
        color: var(--fr-primary) !important;
        background: #fff;
        box-shadow: none;
    }

    .fr-cta .fr-btn-primary:hover {
        color: var(--fr-primary-dark) !important;
        background: #eef4ff;
    }

    .fr-contact {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 17px 27px;
        margin-top: 27px;
        font-size: 14px;
    }

    .fr-contact a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #fff !important;
        opacity: .95;
    }

    .fr-contact a:hover {
        opacity: 1;
    }

    .fr-tagline {
        margin-top: 26px;
        font-size: 13px;
        letter-spacing: .3px;
        color: rgba(255,255,255,.85);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .fr-section {
            padding: 65px 0;
        }

        .fr-hero {
            padding: 65px 0;
        }

        .fr-hero-grid,
        .fr-definition-grid {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .fr-hero-content {
            text-align: center;
        }

        .fr-hero-highlight {
            justify-content: center;
            text-align: left;
        }

        .fr-actions {
            justify-content: center;
        }

        .fr-visual {
            min-height: 340px;
        }

        .fr-benefits-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .fr-steps-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .fr-audience-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575px) {
        .fr-container {
            padding: 0 16px;
        }

        .fr-section {
            padding: 52px 0;
        }

        .fr-hero {
            padding: 48px 0;
        }

        .fr-hero-content h1 {
            font-size: 34px;
            letter-spacing: -.6px;
        }

        .fr-hero-content > p {
            font-size: 15px;
        }

        .fr-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .fr-btn {
            width: 100%;
        }

        .fr-visual {
            min-height: 300px;
        }

        .fr-visual-card {
            min-height: 300px;
            border-radius: 20px;
        }

        .fr-face-frame {
            width: 170px;
            height: 200px;
        }

        .fr-face-icon {
            width: 120px;
            height: 145px;
        }

        .fr-face-icon i {
            font-size: 58px;
        }

        .fr-corner-tl {
            top: 35px;
            left: 25px;
        }

        .fr-corner-tr {
            top: 35px;
            right: 25px;
        }

        .fr-corner-bl {
            bottom: 35px;
            left: 25px;
        }

        .fr-corner-br {
            bottom: 35px;
            right: 25px;
        }

        .fr-scan-label {
            gap: 7px;
            padding: 8px 10px;
        }

        .fr-scan-label i {
            width: 29px;
            height: 29px;
            font-size: 12px;
        }

        .fr-label-top {
            top: 12px;
            left: 9px;
        }

        .fr-label-bottom {
            bottom: 12px;
            right: 9px;
        }

        .fr-benefits-grid,
        .fr-steps-grid,
        .fr-audience-grid,
        .fr-why-grid {
            grid-template-columns: 1fr;
        }

        .fr-heading {
            margin-bottom: 30px;
        }

        .fr-heading h2,
        .fr-definition-content h2 {
            font-size: 29px;
        }

        .fr-benefit-card {
            padding: 25px 22px;
        }

        .fr-definition-visual {
            min-height: 250px;
            padding: 20px;
        }

        .fr-definition-icon {
            width: 190px;
            height: 190px;
        }

        .fr-definition-icon::before {
            width: 140px;
            height: 140px;
        }

        .fr-definition-icon i {
            width: 80px;
            height: 80px;
            font-size: 34px;
        }

        .fr-privacy-box {
            padding: 22px 18px;
            flex-direction: column;
        }

        .fr-privacy-content h3 {
            font-size: 20px;
        }

        .fr-faq-item {
            padding: 20px 17px;
        }

        .fr-faq-item h3 {
            font-size: 15px;
        }

        .fr-faq-item p {
            padding-left: 0;
            font-size: 13px;
        }

        .fr-cta-wrap {
            padding-bottom: 50px;
        }

        .fr-cta {
            padding: 42px 20px;
            border-radius: 19px;
        }

        .fr-cta h2 {
            font-size: 29px;
        }

        .fr-cta p {
            font-size: 14px;
        }

        .fr-contact {
            flex-direction: column;
            align-items: center;
            gap: 13px;
        }
    }
</style>

<div class="fr-page">

    {{-- Hero Section --}}
    <section class="fr-hero">
        <div class="fr-container">
            <div class="fr-hero-grid">

                <div class="fr-hero-content">
                    <div class="fr-eyebrow">
                        <i class="fa-solid fa-user-check"></i>
                        Smart Attendance Verification
                    </div>

                    <h1>
                        Face Recognition <span>Attendance Software</span>
                    </h1>

                    <p>
                        Make employee attendance smarter with AttenZ. Explore a
                        digital attendance solution with a face recognition facility
                        designed to support a convenient and structured workforce
                        attendance process.
                    </p>

                    <div class="fr-hero-highlight">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>
                            Simplify attendance. Support identity verification.
                            Work smarter with AttenZ.
                        </span>
                    </div>

                    <div class="fr-actions">
                        <a href="{{ route('landing.request-demo') }}"
                           class="fr-btn fr-btn-primary">
                            Book a Demo
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="#fr-benefits" class="fr-btn fr-btn-outline">
                            Explore AttenZ
                            <i class="fa-solid fa-angle-down"></i>
                        </a>
                    </div>
                </div>

                <div class="fr-visual">
                    <div class="fr-visual-card">
                        <div class="fr-visual-pattern"></div>

                        <div class="fr-face-frame">
                            <div class="fr-face-icon">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <span class="fr-corner fr-corner-tl"></span>
                            <span class="fr-corner fr-corner-tr"></span>
                            <span class="fr-corner fr-corner-bl"></span>
                            <span class="fr-corner fr-corner-br"></span>
                        </div>

                        <div class="fr-scan-label fr-label-top">
                            <i class="fa-solid fa-camera"></i>
                            <div>
                                <strong>Face Recognition</strong>
                                <small>Supported verification</small>
                            </div>
                        </div>

                        <div class="fr-scan-label fr-label-bottom">
                            <i class="fa-solid fa-clipboard-check"></i>
                            <div>
                                <strong>Digital Attendance</strong>
                                <small>Organized records</small>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- What Is Face Recognition --}}
    <section class="fr-section">
        <div class="fr-container">
            <div class="fr-definition-grid">

                <div class="fr-definition-visual">
                    <div class="fr-definition-icon">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                </div>

                <div class="fr-definition-content">
                    <div class="fr-eyebrow">
                        <i class="fa-solid fa-circle-info"></i>
                        Understanding Face Recognition
                    </div>

                    <h2>What Is Face Recognition Attendance Software?</h2>

                    <p>
                        Face recognition attendance software uses facial recognition
                        technology to help verify a person's identity during an
                        attendance activity.
                    </p>

                    <p>
                        Instead of relying entirely on traditional registers or
                        manual attendance entries, organizations can use supported
                        face recognition functionality as part of their digital
                        attendance process.
                    </p>

                    <p>
                        AttenZ includes a face recognition facility that can help
                        businesses streamline attendance activities where the
                        feature is available and enabled.
                    </p>

                    <ul class="fr-check-list">
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Support identity verification during configured attendance activities.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Bring supported verification into a digital workflow.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Help authorized administrators manage attendance records.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- Key Benefits --}}
    <section class="fr-section fr-light" id="fr-benefits">
        <div class="fr-container">

            <div class="fr-heading">
                <div class="fr-eyebrow">
                    <i class="fa-solid fa-star"></i>
                    Key Benefits
                </div>

                <h2>Key Benefits of AttenZ Face Recognition</h2>

                <p>
                    Explore how supported face recognition functionality can
                    complement your employee attendance management process.
                </p>
            </div>

            <div class="fr-benefits-grid">

                <div class="fr-benefit-card">
                    <div class="fr-icon-box">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <h3>Convenient Attendance Verification</h3>
                    <p>
                        Use the supported face recognition facility to help verify
                        employee identity during attendance activities according
                        to your organization's configuration.
                    </p>
                </div>

                <div class="fr-benefit-card">
                    <div class="fr-icon-box">
                        <i class="fa-solid fa-laptop"></i>
                    </div>
                    <h3>A More Organized Digital Process</h3>
                    <p>
                        Incorporate face recognition into your digital attendance
                        workflow and reduce dependence on entirely manual
                        attendance procedures.
                    </p>
                </div>

                <div class="fr-benefit-card">
                    <div class="fr-icon-box">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <h3>Attendance Record Management</h3>
                    <p>
                        Combine supported identity verification with digital
                        attendance records to help authorized administrators
                        manage employee attendance information.
                    </p>
                </div>

                <div class="fr-benefit-card">
                    <div class="fr-icon-box">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h3>Simplified Daily Attendance</h3>
                    <p>
                        Support a convenient attendance experience for employees
                        and administrators using the available AttenZ functionality.
                    </p>
                </div>

                <div class="fr-benefit-card">
                    <div class="fr-icon-box">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3>Better Administrative Visibility</h3>
                    <p>
                        Help HR teams and authorized managers review attendance
                        records and address discrepancies through established procedures.
                    </p>
                </div>

                <div class="fr-benefit-card">
                    <div class="fr-icon-box">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                    <h3>Modern HR Operations</h3>
                    <p>
                        Adopt digital attendance tools as part of a broader effort
                        to make everyday workforce management more organized.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="fr-section">
        <div class="fr-container">

            <div class="fr-heading">
                <div class="fr-eyebrow">
                    <i class="fa-solid fa-list-check"></i>
                    Simple Workflow
                </div>

                <h2>How Does Face Recognition Attendance Work?</h2>

                <p>
                    A structured approach to setting up and using face recognition
                    as part of your employee attendance process.
                </p>
            </div>

            <div class="fr-steps-grid">

                <div class="fr-step-card">
                    <div class="fr-step-number">01</div>
                    <h3>Configure the Attendance System</h3>
                    <p>
                        Set up the organization and employee attendance process
                        using the supported AttenZ features.
                    </p>
                </div>

                <div class="fr-step-card">
                    <div class="fr-step-number">02</div>
                    <h3>Configure Face Recognition</h3>
                    <p>
                        Enable and configure the face recognition facility
                        according to available application settings and
                        organizational requirements.
                    </p>
                </div>

                <div class="fr-step-card">
                    <div class="fr-step-number">03</div>
                    <h3>Complete the Attendance Activity</h3>
                    <p>
                        Employees follow the supported process to complete an
                        attendance activity using the configured facility.
                    </p>
                </div>

                <div class="fr-step-card">
                    <div class="fr-step-number">04</div>
                    <h3>Review Attendance Records</h3>
                    <p>
                        Authorized administrators review available attendance
                        information and resolve discrepancies according to
                        company policy.
                    </p>
                </div>

            </div>

            <div class="fr-step-note">
                <i class="fa-solid fa-circle-info"></i>
                The exact setup, enrollment process and verification steps depend
                on the current AttenZ implementation and configuration.
            </div>

        </div>
    </section>

    {{-- Who Can Benefit --}}
    <section class="fr-section fr-light">
        <div class="fr-container">

            <div class="fr-heading">
                <div class="fr-eyebrow">
                    <i class="fa-solid fa-users"></i>
                    Built for Different Teams
                </div>

                <h2>Who Can Benefit from Face Recognition Attendance?</h2>

                <p>
                    AttenZ's face recognition facility may be useful for organizations
                    seeking a more structured digital attendance process.
                </p>
            </div>

            <div class="fr-audience-grid">

                <div class="fr-audience-item">
                    <i class="fa-solid fa-store"></i>
                    <span>Small and Medium Businesses</span>
                </div>

                <div class="fr-audience-item">
                    <i class="fa-solid fa-building"></i>
                    <span>Corporate Offices</span>
                </div>

                <div class="fr-audience-item">
                    <i class="fa-solid fa-computer"></i>
                    <span>IT and Technology Companies</span>
                </div>

                <div class="fr-audience-item">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>Recruitment and Staffing Organizations</span>
                </div>

                <div class="fr-audience-item">
                    <i class="fa-solid fa-people-group"></i>
                    <span>Organizations with Larger Employee Teams</span>
                </div>

                <div class="fr-audience-item">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Businesses Digitizing Attendance</span>
                </div>

            </div>

            <div class="fr-audience-note">
                <i class="fa-solid fa-circle-exclamation"></i>
                <strong>Note:</strong>
                Feature suitability depends on organizational requirements,
                supported devices, available configuration and applicable
                privacy requirements.
            </div>

        </div>
    </section>

    {{-- Why Choose AttenZ --}}
    <section class="fr-section">
        <div class="fr-container">

            <div class="fr-heading">
                <div class="fr-eyebrow">
                    <i class="fa-solid fa-shield-halved"></i>
                    Why Choose AttenZ?
                </div>

                <h2>Smarter Employee Attendance Management</h2>

                <p>
                    AttenZ brings practical attendance management features together
                    to help businesses simplify everyday HR administration.
                </p>
            </div>

            <div class="fr-why-grid">

                <div class="fr-why-item">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <div>
                        <h3>Digital Attendance Management</h3>
                        <p>
                            Organize employee attendance information through
                            supported digital attendance workflows.
                        </p>
                    </div>
                </div>

                <div class="fr-why-item">
                    <i class="fa-solid fa-user-check"></i>
                    <div>
                        <h3>Face Recognition Facility</h3>
                        <p>
                            Support identity verification during attendance
                            activities where the feature is enabled.
                        </p>
                    </div>
                </div>

                <div class="fr-why-item">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <div>
                        <h3>Attendance History</h3>
                        <p>
                            Help authorized administrators review available
                            employee attendance records.
                        </p>
                    </div>
                </div>

                <div class="fr-why-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <h3>Additional Attendance Tools</h3>
                        <p>
                            Explore supported facilities such as geo-fencing
                            and working-hours management.
                        </p>
                    </div>
                </div>

                <div class="fr-why-item">
                    <i class="fa-solid fa-wallet"></i>
                    <div>
                        <h3>Cost-Friendly Solution</h3>
                        <p>
                            Explore an attendance management option aligned
                            with your organization's needs and budget.
                        </p>
                    </div>
                </div>

                <div class="fr-why-item">
                    <i class="fa-solid fa-people-roof"></i>
                    <div>
                        <h3>Workforce Administration</h3>
                        <p>
                            Support everyday HR operations with available
                            employee attendance management features.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Privacy and Responsible Use --}}
    <section class="fr-section fr-light">
        <div class="fr-container">

            <div class="fr-heading">
                <div class="fr-eyebrow">
                    <i class="fa-solid fa-user-shield"></i>
                    Privacy First
                </div>

                <h2>Privacy and Responsible Use</h2>

                <p>
                    Face recognition may involve processing sensitive biometric-related
                    information, depending on how the technology is implemented.
                    Responsible deployment is important.
                </p>
            </div>

            <div class="fr-privacy-box">
                <div class="fr-privacy-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <div class="fr-privacy-content">
                    <h3>Protect Employee Privacy</h3>

                    <p>
                        Before introducing face recognition attendance, organizations
                        should understand how the feature works and establish
                        appropriate privacy and data protection practices.
                    </p>

                    <ul class="fr-privacy-list">
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Inform employees about the feature and its intended purpose.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Obtain consent or establish another appropriate legal basis where required.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Apply suitable access controls and data protection safeguards.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Follow applicable privacy, employment and data protection requirements.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Provide an appropriate alternative process where required by law or organizational policy.</span>
                        </li>
                    </ul>

                    <p style="margin-top: 16px; margin-bottom: 0;">
                        Before deployment, confirm with the AttenZ team what facial
                        information is collected, how it is stored, how long it is
                        retained and how it is protected.
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- FAQ --}}
    <section class="fr-section">
        <div class="fr-container">

            <div class="fr-heading">
                <div class="fr-eyebrow">
                    <i class="fa-solid fa-circle-question"></i>
                    Frequently Asked Questions
                </div>

                <h2>Face Recognition Attendance FAQs</h2>

                <p>
                    Find answers to common questions about face recognition
                    and employee attendance management with AttenZ.
                </p>
            </div>

            <div class="fr-faq-list">

                <div class="fr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        What is face recognition attendance software?
                    </h3>
                    <p>
                        It is a digital attendance solution that uses facial
                        recognition technology to help verify identity during
                        attendance activities.
                    </p>
                </div>

                <div class="fr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Does AttenZ support face recognition?
                    </h3>
                    <p>
                        Yes, AttenZ includes a face recognition facility.
                        Its operation depends on the supported application
                        functionality and configuration.
                    </p>
                </div>

                <div class="fr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can face recognition simplify employee attendance?
                    </h3>
                    <p>
                        Face recognition can help make identity verification
                        part of a digital attendance workflow, potentially
                        reducing reliance on some manual procedures.
                    </p>
                </div>

                <div class="fr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Is face recognition attendance completely error-free?
                    </h3>
                    <p>
                        No identity verification technology should be considered
                        completely error-free. Results may vary depending on device
                        capabilities, environmental conditions and system
                        configuration. Organizations should maintain a process
                        for reviewing discrepancies.
                    </p>
                </div>

                <div class="fr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Is employee consent important when using face recognition?
                    </h3>
                    <p>
                        Organizations should communicate clearly about the feature
                        and follow applicable legal requirements regarding consent,
                        biometric information, employee privacy and data protection.
                    </p>
                </div>

                <div class="fr-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Can face recognition be used with other AttenZ features?
                    </h3>
                    <p>
                        AttenZ offers additional attendance management facilities,
                        including geo-fencing and attendance history. Confirm the
                        compatibility and availability of specific features with
                        the AttenZ team.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="fr-cta-wrap">
        <div class="fr-container">
            <div class="fr-cta">
                <div class="fr-cta-content">

                    <div class="fr-eyebrow">
                        <i class="fa-solid fa-user-check"></i>
                        Smarter Attendance with AttenZ
                    </div>

                    <h2>Make Employee Attendance Smarter with AttenZ</h2>

                    <p>
                        Looking for a more organized way to manage employee
                        attendance? Explore how digital attendance management
                        and supported face recognition functionality can help
                        simplify your organization's HR processes.
                    </p>

                    <a href="{{ route('landing.request-demo') }}"
                       class="fr-btn fr-btn-primary">
                        Book Your AttenZ Demo Today
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <div class="fr-contact">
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

                    <div class="fr-tagline">
                        AttenZ — Smart &amp; Simple Employee Attendance Management.
                    </div>

                </div>
            </div>
        </div>
    </section>

</div>

@endsection