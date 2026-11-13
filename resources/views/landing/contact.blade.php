@extends('layouts.frontend.app')

@section('title', 'AttenZ - Contact')

@section('content')

    <style>
        /* Sab classes `ct-` prefix ke saath hain, Bootstrap CSS par depend nahi karta. */

        /* HERO */
        .ct-hero {
            position: relative;
            overflow: hidden;
            padding: 80px 6% 130px;
            text-align: center;
            color: #fff;
            background:
                radial-gradient(circle at 15% 20%, rgba(56, 189, 248, .18), transparent 28%),
                radial-gradient(circle at 85% 30%, rgba(99, 102, 241, .22), transparent 30%),
                linear-gradient(135deg, #020617 0%, #0f172a 50%, #172554 100%);
        }

        .ct-hero::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: rgba(56, 189, 248, .08);
            filter: blur(80px);
            top: 0;
            right: -120px;
        }

        .ct-hero-inner {
            position: relative;
            z-index: 2;
            max-width: 720px;
            margin: auto;
        }

        .ct-badge {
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
            margin-bottom: 22px;
        }

        .ct-hero h1 {
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1.1;
            margin-bottom: 18px;
        }

        .ct-hero h1 span {
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .ct-hero p {
            color: #cbd5e1;
            font-size: 18px;
            line-height: 1.7;
        }

        /* SECTION */
        .ct-section {
            background: #f8fafc;
            padding: 0 6% 100px;
        }

        .ct-grid {
            width: 100%;
            max-width: 1400px;
            margin: -70px auto 0;
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 22px;
            align-items: stretch;
        }

        .ct-grid > * {
            min-width: 0;
            box-sizing: border-box;
        }

        /* LEFT COLUMN: MAP + CONTACT INFORMATION */
        .ct-left-column {
            display: contents;
        }

        .ct-map-card {
            grid-column: auto;
            grid-row: auto;
            align-self: auto;
            height: 300px;
            min-height: 300px;
            box-sizing: border-box;
        }

        .ct-office-column {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 0;
            height: auto;
            box-sizing: border-box;
        }

        .ct-location-card {
            grid-column: 1;
            grid-row: 1;
            display: flex;
            flex-direction: column;
            gap: 0;
            min-width: 0;
            align-self: start;
            overflow: hidden;
            border: 1px solid #dbe3ee;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 20px 45px rgba(15, 23, 42, .12);
        }

        .ct-location-card .ct-map-card {
            border: 0;
            border-radius: 0;
            box-shadow: none;
        }

        .ct-location-card .ct-office-column {
            padding: 20px;
        }

        .ct-form-card {
            grid-column: 2;
            grid-row: 1;
            min-width: 0;
            height: 100%;
            box-sizing: border-box;
        }

        .ct-map-card {
            position: relative;
            overflow: hidden;
            width: 100%;
            border: 1px solid #dbe3ee;
            border-radius: 18px;
            background: #e2e8f0;
            box-shadow: 0 15px 35px rgba(15, 23, 42, .12);
        }

        .ct-map-card iframe {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 300px;
            border: 0;
        }

        .ct-office-card {
            padding: 15px 16px;
            border: 1px solid #dbe3ee;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .04);
        }

        .ct-office-card h3 {
            margin: 0 0 7px;
            color: #334155;
            font-size: 13px;
            font-weight: 750;
        }

        .ct-office-card p {
            margin: 0;
            color: #64748b;
            font-size: 11.5px;
            line-height: 1.55;
        }

        .ct-office-card a {
            color: #0284c7;
            text-decoration: none;
        }

        .ct-office-card .ct-office-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            font-size: 11px;
            font-weight: 700;
        }

        .ct-office-card.ct-office-primary {
            background: #eff8ff;
            border-color: #bae6fd;
        }

        .ct-office-contact {
            padding: 15px 16px;
            border: 1px solid #dbe3ee;
            border-radius: 12px;
            background: #fff;
        }

        .ct-office-contact h3 {
            margin: 0 0 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 750;
        }

        .ct-office-contact p,
        .ct-office-contact a {
            display: block;
            margin: 0 0 5px;
            color: #64748b;
            font-size: 11.5px;
            line-height: 1.5;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .ct-office-contact a:hover {
            color: #0284c7;
        }

        /* INFO CARD (dark) */
        .ct-info {
            position: relative;
            overflow: hidden;
            padding: 38px;
            border-radius: 22px;
            color: #fff;
            background:
                radial-gradient(circle at 85% 10%, rgba(99, 102, 241, .35), transparent 35%),
                linear-gradient(160deg, #0f172a 0%, #1e3a8a 100%);
            box-shadow: 0 25px 60px rgba(15, 23, 42, .25);
        }

        .ct-info::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, .18), transparent 70%);
            bottom: -90px;
            left: -80px;
            pointer-events: none;
        }

        .ct-info h2 {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.5px;
            margin-bottom: 8px;
        }

        .ct-info>p {
            color: #cbd5e1;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        .ct-info-items {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 18px;
        }

        .ct-item {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 10px;
            margin-bottom: 0;
            min-width: 0;
        }

        .ct-item:last-child {
            margin-bottom: 0;
        }

        .ct-icon {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #7dd3fc;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .12);
        }

        .ct-item h3 {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #93c5fd;
            margin-bottom: 5px;
        }

        .ct-item p,
        .ct-item a {
            color: #f1f5f9;
            font-size: 12px;
            line-height: 1.45;
            text-decoration: none;
            transition: color .2s;
        }

        .ct-item a {
            display: inline-block;
        }

        .ct-item a:hover {
            color: #7dd3fc;
        }

        /* FORM CARD */
        .ct-form-card {
            position: relative;
            overflow: hidden;
            padding: 28px 24px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            box-shadow: 0 25px 60px rgba(15, 23, 42, .1);
        }

        .ct-form-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #38bdf8, #6366f1);
        }

        .ct-form-head {
            margin-bottom: 18px;
        }

        .ct-form-head h2 {
            font-size: clamp(22px, 2vw, 28px);
            font-weight: 800;
            letter-spacing: -.6px;
            line-height: 1.2;
            color: #0f172a;
            margin: 0 0 7px;
        }

        .ct-form-head p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
        }

        .ct-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 16px;
            row-gap: 0;
            align-items: start;
        }

        .ct-full {
            grid-column: 1 / -1;
        }

        .ct-field {
            margin: 0 0 14px;
            min-width: 0;
        }

        .ct-field label {
            display: block;
            min-height: 16px;
            margin-bottom: 6px;
            color: #334155;
            font-size: 12px;
            line-height: 1.35;
            font-weight: 650;
        }

        .ct-field .required {
            color: #dc2626;
        }

        .ct-field input[type="text"],
        .ct-field input[type="email"],
        .ct-field input[type="tel"],
        .ct-field select,
        .ct-field textarea {
            display: block;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            min-height: 42px;
            font-family: inherit;
            font-size: 13px;
            color: #0f172a;
            background: #f8fafc;
            border: 1px solid #dbe3ee;
            border-radius: 10px;
            outline: none;
            transition: .2s;
        }

        .ct-field input:focus,
        .ct-field select:focus,
        .ct-field textarea:focus {
            background: #fff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, .12);
        }

        .ct-field textarea {
            min-height: 105px;
            resize: vertical;
        }

        .ct-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 12px 18px;
            min-height: 44px;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            box-shadow: 0 12px 30px rgba(56, 189, 248, .25);
            transition: .25s;
        }

        .ct-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 36px rgba(99, 102, 241, .35);
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .ct-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
            }

            .ct-location-card {
                grid-column: 1;
                grid-row: 1;
            }

            .ct-map-card {
                height: 280px;
                min-height: 280px;
            }

            .ct-map-card iframe {
                min-height: 280px;
            }

            .ct-form-card {
                grid-column: 2;
                grid-row: 1;
                height: auto;
            }
        }

        @media (max-width: 700px) {
            .ct-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 18px;
            }

            .ct-location-card {
                grid-column: 1;
                grid-row: 1;
            }

            .ct-map-card {
                height: 260px;
                min-height: 260px;
            }

            .ct-map-card iframe {
                min-height: 260px;
            }

            .ct-form-card {
                grid-column: 1;
                grid-row: 2;
            }
        }

        @media (max-width: 640px) {
            .ct-map-card {
                height: 300px;
                min-height: 300px;
                border-radius: 14px;
            }

            .ct-map-card iframe {
                min-height: 300px;
            }

            .ct-hero {
                padding: 125px 5% 105px;
            }

            .ct-hero p {
                font-size: 16px;
            }

            .ct-section {
                padding: 0 5% 70px;
            }

            .ct-info,
            .ct-form-card {
                padding: 28px 20px;
            }

            .ct-form-grid {
                grid-template-columns: minmax(0, 1fr);
                column-gap: 0;
            }

            .ct-full {
                grid-column: 1;
            }

            .ct-field {
                margin-bottom: 13px;
            }
        }

        /* ==========================================================
           SCREENSHOT-MATCHED CONTACT PAGE
           Compact heading, info/form row, map/office row.
           ========================================================== */

        .ct-hero {
            padding: 28px 5% 88px;
            color: #20394b;
            background: #f1f8f8;
            text-align: center;
        }

        .ct-hero::before {
            display: none;
        }

        .ct-reference-kicker {
            display: block;
            margin-bottom: 5px;
            color: #168b83;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .ct-hero h1 {
            margin: 0 0 6px;
            color: #1f3548;
            font-size: clamp(27px, 3.1vw, 36px);
            font-weight: 800;
            letter-spacing: -1px;
        }

        .ct-hero p {
            margin: 0 auto;
            color: #6c7d89;
            font-size: 12px;
            line-height: 1.5;
        }

        .ct-section.ct-reference-page {
            padding: 0 5% 55px;
            background: #f1f8f8;
        }

        .ct-reference-container {
            position: relative;
            z-index: 5;
            width: 100%;
            max-width: 1240px;
            margin: -70px auto 0;
        }

        .ct-reference-top {
            display: grid;
            grid-template-columns: minmax(0, .88fr) minmax(0, 1.12fr);
            gap: 14px;
            align-items: stretch;
        }

        .ct-reference-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 300px;
            padding: 22px 22px 16px;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(145deg, #173a60 0%, #0e568e 100%);
            box-shadow: 0 8px 20px rgba(20, 54, 83, .12);
        }

        .ct-reference-badge {
            align-self: flex-start;
            padding: 4px 9px;
            margin-bottom: 13px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 20px;
            color: #fff;
            background: rgba(255,255,255,.1);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .ct-reference-info h2 {
            margin: 0 0 7px;
            color: #fff;
            font-size: clamp(18px, 1.9vw, 23px);
            font-weight: 800;
            letter-spacing: -.4px;
            line-height: 1.25;
        }

        .ct-reference-info-lead {
            margin: 0 0 14px;
            color: #d5e5f1;
            font-size: 10px;
            line-height: 1.55;
        }

        .ct-reference-benefits {
            display: grid;
            gap: 10px;
        }

        .ct-reference-benefit {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .ct-reference-check {
            display: flex;
            flex: 0 0 16px;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            margin-top: 1px;
            border-radius: 50%;
            color: #fff;
            background: #19a58e;
            font-size: 8px;
        }

        .ct-reference-benefit > div {
            display: grid;
            gap: 2px;
        }

        .ct-reference-benefit strong {
            color: #fff;
            font-size: 10px;
            font-weight: 750;
        }

        .ct-reference-benefit small {
            color: #c9dcea;
            font-size: 8px;
            line-height: 1.4;
        }

        .ct-reference-contact {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 13px;
            margin-top: auto;
            padding-top: 14px;
        }

        .ct-reference-contact a {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #e8f4fc;
            font-size: 8px;
            font-weight: 650;
            text-decoration: none;
        }

        .ct-reference-social {
            display: flex;
            gap: 7px;
            margin-top: 9px;
        }

        .ct-reference-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 25px;
            height: 25px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 6px;
            color: #fff;
            background: rgba(255,255,255,.1);
            font-size: 13px;
            text-decoration: none;
        }

        .ct-reference-social a:hover {
            color: #fff;
            background: rgba(255,255,255,.22);
        }

        .ct-reference-form {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #e1e9ed;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 7px 20px rgba(30, 60, 75, .07);
        }

        .ct-reference-form .ct-form-card {
            display: block;
            height: 100%;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        .ct-reference-form .ct-form-head {
            padding: 12px 15px 9px;
            margin: 0;
            border-bottom: 1px solid #e9eef1;
        }

        .ct-reference-form .ct-form-head h2 {
            margin: 0;
            color: #2d4354;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0;
        }

        .ct-reference-form .ct-form-head h2::before {
            content: "\f0e0";
            margin-right: 6px;
            color: #2876a7;
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
        }

        .ct-reference-form .ct-form-head p {
            margin: 5px 0 0;
            color: #8a98a3;
            font-size: 8px;
        }

        .ct-reference-form form {
            padding: 10px 15px 12px;
        }

        .ct-reference-form .ct-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 12px;
        }

        .ct-reference-form .ct-field {
            margin-bottom: 8px;
        }

        .ct-reference-form .ct-field label {
            min-height: 0;
            margin-bottom: 4px;
            color: #45596a;
            font-size: 9px;
            font-weight: 700;
        }

        .ct-reference-form .ct-field input[type="text"],
        .ct-reference-form .ct-field input[type="email"],
        .ct-reference-form .ct-field input[type="tel"],
        .ct-reference-form .ct-field select,
        .ct-reference-form .ct-field textarea {
            min-height: 31px;
            padding: 6px 8px;
            border: 1px solid #dce5e9;
            border-radius: 5px;
            color: #354b5d;
            background: #fff;
            font-size: 9px;
        }

        .ct-reference-form .ct-field input:focus,
        .ct-reference-form .ct-field select:focus,
        .ct-reference-form .ct-field textarea:focus {
            border-color: #258d84;
            box-shadow: 0 0 0 2px rgba(37,141,132,.1);
        }

        .ct-reference-form .ct-field textarea {
            min-height: 53px;
            resize: vertical;
        }

        .ct-reference-form .ct-field.ct-full {
            grid-column: 1 / -1;
        }

        .ct-reference-form .ct-submit {
            min-height: 32px;
            padding: 7px 12px;
            border: 0;
            border-radius: 5px;
            color: #fff;
            background: #168b80;
            box-shadow: none;
            font-size: 9px;
        }

        .ct-reference-form .ct-submit:hover {
            transform: none;
            background: #11766e;
            box-shadow: none;
        }

        .ct-reference-form #contact-success-message,
        .ct-reference-form #contact-error-message {
            padding: 8px !important;
            margin: 8px 12px 0 !important;
            font-size: 9px;
        }

        .ct-reference-location-heading {
            margin: 16px 0 8px;
        }

        .ct-reference-location-heading h2 {
            margin: 0;
            color: #293f51;
            font-size: 14px;
            font-weight: 800;
        }

        .ct-reference-location-heading h2 i {
            margin-right: 5px;
            color: #2c75a5;
        }

        .ct-reference-bottom {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(270px, .75fr);
            gap: 14px;
            align-items: stretch;
        }

        .ct-reference-map-card,
        .ct-reference-offices {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #e0e8ec;
            border-radius: 9px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(30,60,75,.06);
        }

        .ct-reference-map-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-height: 34px;
            padding: 0 11px;
            border-bottom: 1px solid #e8edf0;
        }

        .ct-reference-map-toolbar span {
            color: #405669;
            font-size: 9px;
            font-weight: 750;
        }

        .ct-reference-map-toolbar span i {
            color: #2878aa;
        }

        .ct-reference-map-toolbar a {
            color: #2376a7;
            font-size: 8px;
            font-weight: 700;
            text-decoration: none;
        }

        .ct-reference-map {
            height: 270px;
            background: #e9eff2;
        }

        .ct-reference-map iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            filter: saturate(.82);
        }

        .ct-reference-map-caption {
            display: grid;
            gap: 3px;
            padding: 8px 11px;
            border-top: 1px solid #e8edf0;
        }

        .ct-reference-map-caption strong {
            color: #405669;
            font-size: 9px;
        }

        .ct-reference-map-caption span {
            color: #87949d;
            font-size: 8px;
        }

        .ct-reference-offices {
            padding-bottom: 7px;
        }

        .ct-reference-offices > h3 {
            display: flex;
            align-items: center;
            gap: 6px;
            min-height: 34px;
            padding: 0 11px;
            margin: 0;
            border-bottom: 1px solid #e8edf0;
            color: #405669;
            font-size: 10px;
            font-weight: 800;
        }

        .ct-reference-offices > h3 i {
            color: #2878aa;
        }

        .ct-reference-office {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 10px 11px;
            border-bottom: 1px solid #edf1f3;
        }

        .ct-reference-office-primary {
            margin: 7px 8px 1px;
            padding: 8px;
            border: 1px solid #d8e7f5;
            border-radius: 6px;
            background: #f0f7fd;
        }

        .ct-reference-office-icon {
            display: inline-flex;
            flex: 0 0 20px;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            border-radius: 5px;
            color: #2b78a9;
            background: #edf5fb;
            font-size: 9px;
        }

        .ct-reference-office > div {
            min-width: 0;
        }

        .ct-reference-office strong {
            display: block;
            margin-bottom: 3px;
            color: #405669;
            font-size: 9px;
            font-weight: 800;
        }

        .ct-reference-office p {
            margin: 0;
            color: #83919b;
            font-size: 8px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .ct-reference-office a {
            display: inline-block;
            margin-top: 3px;
            color: #2878aa;
            font-size: 8px;
            font-weight: 700;
            text-decoration: none;
        }

        .ct-reference-office-contact {
            display: grid;
            gap: 6px;
            padding: 9px 11px 2px;
        }

        .ct-reference-office-contact a {
            color: #617585;
            font-size: 8px;
            text-decoration: none;
        }

        .ct-reference-office-contact a i {
            width: 13px;
            color: #21877f;
        }

        @media (max-width: 850px) {
            .ct-reference-top {
                grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
            }

            .ct-reference-info {
                padding: 18px 16px 14px;
            }

            .ct-reference-bottom {
                grid-template-columns: minmax(0, 1.15fr) minmax(245px, .85fr);
            }
        }

        @media (max-width: 680px) {
            .ct-hero {
                padding: 26px 5% 75px;
            }

            .ct-section.ct-reference-page {
                padding: 0 4% 40px;
            }

            .ct-reference-container {
                margin-top: -58px;
            }

            .ct-reference-top,
            .ct-reference-bottom {
                grid-template-columns: minmax(0, 1fr);
            }

            .ct-reference-info {
                min-height: 280px;
                padding: 21px 19px 16px;
            }

            .ct-reference-form .ct-form-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ct-reference-map {
                height: 250px;
            }
        }

        @media (max-width: 440px) {
            .ct-hero h1 {
                font-size: 27px;
            }

            .ct-hero p {
                font-size: 10px;
            }

            .ct-reference-form form {
                padding: 10px 11px;
            }

            .ct-reference-form .ct-form-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .ct-reference-form .ct-field.ct-full {
                grid-column: 1;
            }

            .ct-reference-map {
                height: 220px;
            }
        }

        /* Keep compact form fields and office rows aligned at all widths. */
        .ct-reference-form *,
        .ct-reference-info *,
        .ct-reference-map-card *,
        .ct-reference-offices * {
            box-sizing: border-box;
        }

        .ct-reference-form .ct-field .text-danger {
            display: block;
            margin-top: 3px;
            font-size: 8px;
        }

        .ct-reference-form button:focus-visible,
        .ct-reference-contact a:focus-visible,
        .ct-reference-social a:focus-visible,
        .ct-reference-map-toolbar a:focus-visible,
        .ct-reference-office a:focus-visible {
            outline: 2px solid rgba(22,139,128,.4);
            outline-offset: 2px;
        }

        /* End screenshot-matched contact page styles. */



        /* CONTACT DETAILS CARDS - screenshot style */
        .ct-contact-strip {
            display: grid;
            grid-template-columns: 1fr 1.35fr 1fr 1fr;
            gap: 12px;
            margin-top: 12px;
        }
        .ct-contact-tile {
            min-width: 0;
            min-height: 82px;
            padding: 13px 14px;
            border: 1px solid #dce6eb;
            border-radius: 9px;
            background: #fff;
            box-shadow: 0 5px 16px rgba(30,60,75,.05);
        }
        .ct-contact-tile h3 {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0 0 10px;
            color: #405669;
            font-size: 10px;
            font-weight: 800;
        }
        .ct-contact-tile h3 i { color: #2878aa; }
        .ct-contact-tile p,
        .ct-contact-tile a {
            display: block;
            margin: 0 0 5px;
            color: #657989;
            font-size: 9px;
            line-height: 1.5;
            overflow-wrap: anywhere;
            text-decoration: none;
        }
        .ct-contact-tile a:hover { color: #168b80; }
        .ct-contact-tile .ct-contact-main-link {
            color: #2878aa;
            text-decoration: underline;
        }
        .ct-contact-socials {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .ct-contact-socials a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 23px;
            height: 23px;
            margin: 0;
            border-radius: 5px;
            color: #fff;
            background: #1877b5;
            font-size: 11px;
        }
        .ct-contact-socials a.ct-whatsapp { background: #20a66b; }
        .ct-contact-socials a.ct-x { background: black; }
        .ct-contact-socials a.ct-instagram { background: #d62976; }
        @media (max-width: 850px) {
            .ct-contact-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 480px) {
            .ct-contact-strip { grid-template-columns: minmax(0, 1fr); }
            .ct-contact-tile { min-height: auto; }
        }


        /* FINAL SPACING REFINEMENTS: roomy office layout, matching the reference screenshot */
        .ct-reference-container {
            max-width: 1320px;
            margin-top: -58px;
        }

        .ct-reference-location-heading {
            margin: 30px 0 14px;
        }

        .ct-reference-location-heading h2 {
            font-size: 17px;
            line-height: 1.4;
        }

        .ct-reference-bottom {
            grid-template-columns: minmax(0, 1.55fr) minmax(360px, .9fr);
            gap: 20px;
            align-items: stretch;
        }

        .ct-reference-map-card,
        .ct-reference-offices {
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(30, 60, 75, .07);
        }

        .ct-reference-map-toolbar,
        .ct-reference-offices > h3 {
            min-height: 48px;
            padding: 0 18px;
        }

        .ct-reference-map-toolbar span,
        .ct-reference-offices > h3 {
            font-size: 12px;
        }

        .ct-reference-map-toolbar a {
            font-size: 11px;
        }

        .ct-reference-map {
            height: 390px;
        }

        .ct-reference-map-caption {
            gap: 5px;
            padding: 13px 18px;
        }

        .ct-reference-map-caption strong { font-size: 12px; }
        .ct-reference-map-caption span { font-size: 11px; line-height: 1.5; }

        .ct-reference-offices {
            padding-bottom: 12px;
        }

        .ct-reference-office {
            gap: 12px;
            padding: 15px 18px;
        }

        .ct-reference-office-primary {
            margin: 12px 12px 2px;
            padding: 12px;
        }

        .ct-reference-office-icon {
            flex-basis: 30px;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            font-size: 12px;
        }

        .ct-reference-office strong {
            margin-bottom: 5px;
            font-size: 12px;
        }

        .ct-reference-office p {
            font-size: 10.5px;
            line-height: 1.55;
        }

        .ct-reference-office a {
            margin-top: 6px;
            font-size: 10px;
        }

        .ct-reference-office-contact {
            gap: 9px;
            padding: 14px 18px 4px;
        }

        .ct-reference-office-contact a {
            font-size: 10px;
        }

        .ct-contact-strip {
            grid-template-columns: minmax(0, .95fr) minmax(0, 1.3fr) minmax(0, .95fr) minmax(0, .95fr);
            gap: 18px;
            margin-top: 20px;
        }

        .ct-contact-tile {
            min-height: 118px;
            padding: 19px 20px;
            border-radius: 12px;
            box-shadow: 0 7px 20px rgba(30, 60, 75, .06);
        }

        .ct-contact-tile h3 {
            gap: 9px;
            margin-bottom: 14px;
            font-size: 12px;
        }

        .ct-contact-tile p,
        .ct-contact-tile a {
            margin-bottom: 7px;
            font-size: 10.5px;
            line-height: 1.6;
        }

        .ct-contact-socials { gap: 8px; }
        .ct-contact-socials a { width: 29px; height: 29px; font-size: 13px; }

        @media (max-width: 1000px) {
            .ct-reference-bottom {
                grid-template-columns: minmax(0, 1.2fr) minmax(300px, .9fr);
                gap: 15px;
            }
            .ct-reference-map { height: 360px; }
            .ct-contact-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 680px) {
            .ct-reference-container { margin-top: -48px; }
            .ct-reference-location-heading { margin: 24px 0 12px; }
            .ct-reference-bottom { grid-template-columns: minmax(0, 1fr); gap: 16px; }
            .ct-reference-map { height: 290px; }
            .ct-reference-office { padding: 14px 15px; }
            .ct-contact-strip { grid-template-columns: minmax(0, 1fr); gap: 12px; margin-top: 16px; }
            .ct-contact-tile { min-height: auto; padding: 17px 18px; }
        }

        /* CONTACT CARDS: restore readable typography and generous spacing */
        .ct-contact-strip {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr) minmax(0, 1fr) minmax(0, 1fr);
            gap: 18px;
            margin-top: 24px;
            align-items: stretch;
        }

        .ct-contact-tile {
            min-height: 145px;
            padding: 23px 24px;
            border: 1px solid #dce6eb;
            border-radius: 12px;
            box-shadow: 0 7px 22px rgba(30, 60, 75, .07);
        }

        .ct-contact-tile h3 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 18px;
            color: #405669;
            font-size: 14px;
            line-height: 1.4;
            font-weight: 800;
        }

        .ct-contact-tile h3 i {
            color: #168bba;
            font-size: 15px;
        }

        .ct-contact-tile p,
        .ct-contact-tile > a {
            display: block;
            margin: 0 0 9px;
            color: #657989;
            font-size: 12.5px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            text-decoration: none;
        }

        .ct-contact-tile p a {
            display: inline;
            margin: 0 0 0 5px;
            color: #657989;
            font-size: inherit;
            line-height: inherit;
        }

        .ct-contact-tile a:hover { color: #168b80; }

        .ct-contact-tile .ct-contact-main-link {
            display: inline-block;
            color: #2878aa;
            font-size: 12.5px;
            text-decoration: underline;
        }

        .ct-contact-socials {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 2px;
        }

        .ct-contact-socials a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            margin: 0;
            border-radius: 7px;
            color: #fff;
            background: #1877b5;
            font-size: 15px;
        }

        .ct-contact-socials a.ct-whatsapp { background: #20a66b; }
        .ct-contact-socials a.ct-instagram { background: #d62976; }

        @media (max-width: 1000px) {
            .ct-contact-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
            .ct-contact-tile { min-height: 135px; }
        }

        @media (max-width: 680px) {
            .ct-contact-strip { grid-template-columns: minmax(0, 1fr); gap: 14px; margin-top: 18px; }
            .ct-contact-tile { min-height: 115px; padding: 20px; }
            .ct-contact-tile h3 { margin-bottom: 13px; }
        }


        /* FINAL LAYOUT FIX: give the contact form more room and remove unused map/address space */
        .ct-reference-container {
            max-width: 1400px;
        }

        .ct-reference-top {
            grid-template-columns: minmax(0, .72fr) minmax(0, 1.28fr);
            gap: 22px;
            align-items: stretch;
        }

        .ct-reference-info {
            min-height: 440px;
            padding: 30px 28px 24px;
        }

        .ct-reference-form {
            min-width: 0;
            width: 100%;
            min-height: 440px;
        }

        .ct-reference-form .ct-form-card {
            min-height: 440px;
        }

        .ct-reference-form .ct-form-head {
            padding: 20px 24px 15px;
        }

        .ct-reference-form .ct-form-head h2 {
            font-size: 19px;
        }

        .ct-reference-form .ct-form-head p {
            font-size: 11px;
            margin-top: 6px;
        }

        .ct-reference-form form {
            padding: 20px 24px 24px;
        }

        .ct-reference-form .ct-form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 20px;
            row-gap: 4px;
        }

        .ct-reference-form .ct-field {
            margin-bottom: 15px;
        }

        .ct-reference-form .ct-field label {
            margin-bottom: 7px;
            font-size: 12px;
        }

        .ct-reference-form .ct-field input[type="text"],
        .ct-reference-form .ct-field input[type="email"],
        .ct-reference-form .ct-field input[type="tel"],
        .ct-reference-form .ct-field select {
            min-height: 43px;
            padding: 10px 12px;
            font-size: 12px;
            border-radius: 7px;
        }

        .ct-reference-form .ct-field textarea {
            min-height: 105px;
            padding: 11px 12px;
            font-size: 12px;
            border-radius: 7px;
        }

        .ct-reference-form .ct-submit {
            min-height: 43px;
            padding: 11px 16px;
            font-size: 12px;
            border-radius: 7px;
        }

        .ct-reference-location-heading {
            margin: 34px 0 16px;
        }

        .ct-reference-bottom {
            grid-template-columns: minmax(0, 1.55fr) minmax(360px, .9fr);
            gap: 20px;
            align-items: start;
        }

        .ct-reference-map-card {
            align-self: start;
            height: auto;
        }

        .ct-reference-map {
            height: 420px;
            min-height: 420px;
        }

        .ct-reference-map iframe {
            height: 420px;
            min-height: 420px;
        }

        .ct-reference-map-caption {
            padding: 14px 18px;
        }

        .ct-reference-offices {
            align-self: start;
            padding-bottom: 8px;
        }

        /* The office list ends after Dubai; no repeated email/phone block below it. */
        .ct-reference-office-contact {
            display: none !important;
        }

        @media (max-width: 1000px) {
            .ct-reference-top {
                grid-template-columns: minmax(0, .75fr) minmax(0, 1.25fr);
                gap: 16px;
            }

            .ct-reference-bottom {
                grid-template-columns: minmax(0, 1.2fr) minmax(300px, .9fr);
                align-items: start;
            }

            .ct-reference-map,
            .ct-reference-map iframe {
                height: 380px;
                min-height: 380px;
            }
        }

        @media (max-width: 680px) {
            .ct-reference-top {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .ct-reference-info {
                min-height: 0;
                padding: 24px 20px;
            }

            .ct-reference-form,
            .ct-reference-form .ct-form-card {
                min-height: 0;
            }

            .ct-reference-form .ct-form-head {
                padding: 16px 16px 12px;
            }

            .ct-reference-form form {
                padding: 16px;
            }

            .ct-reference-form .ct-form-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                column-gap: 12px;
            }

            .ct-reference-bottom {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .ct-reference-map,
            .ct-reference-map iframe {
                height: 290px;
                min-height: 290px;
            }
        }

        @media (max-width: 440px) {
            .ct-reference-form .ct-form-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .ct-reference-form .ct-field.ct-full {
                grid-column: 1;
            }
        }

    </style>

    {{-- PAGE INTRO --}}
    <section class="ct-hero">
        <div class="ct-hero-inner">
            <span class="ct-reference-kicker">CONTACT ATTENZ</span>
            <h1>Let's Start a Conversation</h1>
            <p>Tell us what your team needs. We'll help you find the right learning platform setup.</p>
        </div>
    </section>

    <section class="ct-section ct-reference-page">
        <div class="ct-reference-container">

            {{-- TOP ROW: INFORMATION CARD + CONTACT FORM --}}
            <div class="ct-reference-top">
                <div class="ct-reference-info">
                    <span class="ct-reference-badge">GET IN TOUCH</span>
                    <h2>Let's build a smarter learning culture</h2>
                    <p class="ct-reference-info-lead">
                        Share a few details and our team will reach out with the right next step for your organization.
                    </p>

                    <div class="ct-reference-benefits">
                        <div class="ct-reference-benefit">
                            <span class="ct-reference-check"><i class="fa-solid fa-check"></i></span>
                            <div>
                                <strong>Personalized walkthroughs</strong>
                                <small>See how AttenZ fits your team's learning needs.</small>
                            </div>
                        </div>
                        <div class="ct-reference-benefit">
                            <span class="ct-reference-check"><i class="fa-solid fa-check"></i></span>
                            <div>
                                <strong>Employee development solutions</strong>
                                <small>Learning plans, content and tracking in one place.</small>
                            </div>
                        </div>
                        <div class="ct-reference-benefit">
                            <span class="ct-reference-check"><i class="fa-solid fa-check"></i></span>
                            <div>
                                <strong>Support for teams of every size</strong>
                                <small>From growing startups to large organizations.</small>
                            </div>
                        </div>
                        <div class="ct-reference-benefit">
                            <span class="ct-reference-check"><i class="fa-solid fa-check"></i></span>
                            <div>
                                <strong>Partnerships &amp; careers</strong>
                                <small>Explore the right opportunity to work with us.</small>
                            </div>
                        </div>
                    </div>

                    <div class="ct-reference-contact">
                        <a href="mailto:sales@attenz.in"><i class="fa-solid fa-envelope"></i> sales@attenz.in</a>
                        <a href="tel:+918076363208"><i class="fa-solid fa-phone"></i> +91 80763 63208</a>
                         <a href="tel:+919211916583"><i class="fa-solid fa-phone"></i> +91 919211916583</a>
                    </div>

                    <div class="ct-reference-social">
                        <a href="https://wa.me/918076363208" target="_blank" rel="noopener noreferrer"
                           aria-label="Chat with us on WhatsApp" title="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"
                           aria-label="Visit Instagram" title="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <div class="ct-reference-form">
            {{-- CONTACT FORM --}}
            <div class="ct-form-card">

                <div class="ct-form-head">
                    <h2>Send Us a Message</h2>
                    <p>Fill in the form below and our team will get back to you.</p>
                </div>

{{-- CONTACT FORM --}}
{{-- Contact form status messages --}}
@if (session()->has('success'))
    <div id="contact-success-message" role="alert"
         style="padding: 15px; margin-bottom: 20px; background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; border-radius: 8px;">
        <strong>Success!</strong> {{ session('success') }}
    </div>
@endif

@if (session()->has('error'))
    <div id="contact-error-message" role="alert"
         style="padding: 15px; margin-bottom: 20px; background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; border-radius: 8px;">
        <strong>Error!</strong> {{ session('error') }}
    </div>
@endif

<form action="{{ route('landing.contact.submit') }}" method="POST">
    @csrf

    <input type="hidden" name="app_id" value="3">

    <div class="ct-form-grid">

        <div class="ct-field">
            <label for="name">Name</label>
            <input
                type="text"
                name="name"
                id="name"
                placeholder="Enter your name"
                value="{{ old('name') }}"
                maxlength="255"
                pattern="[A-Za-z ]+"
                title="Only alphabets and spaces are allowed"
                autocomplete="name"
                oninput="this.value = this.value.replace(/[^a-zA-Z ]/g, '')"
            >
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="ct-field">
            <label for="email">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                maxlength="255"
                
            >
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!--<div class="ct-field">-->
        <!--    <label for="mobile">Mobile <span class="required">*</span></label>-->
        <!--    <input-->
        <!--        type="text"-->
        <!--        name="mobile"-->
        <!--        id="mobile"-->
        <!--        placeholder="Enter your mobile number"-->
        <!--        value="{{ old('mobile') }}"-->
        <!--        maxlength="20"-->
        <!--        required-->
        <!--    >-->
        <!--    @error('mobile')-->
        <!--        <small class="text-danger">{{ $message }}</small>-->
        <!--    @enderror-->
        <!--</div>-->
<!--<div class="ct-field">-->
<!--            <label for="mobile">Mobile Number <span class="required">*</span></label>-->
<!--            <input-->
<!--                type="tel"-->
<!--                name="mobile"-->
<!--                id="mobile"-->
<!--                placeholder="Enter mobile number"-->
<!--                value="{{ old('mobile') }}"-->
<!--                inputmode="numeric"-->
<!--                pattern="[0-9]+"-->
<!--                maxlength="20"-->
<!--                oninput="this.value = this.value.replace(/[^0-9]/g, '')"-->
<!--                required-->
<!--            >-->
<!--            @error('mobile')-->
<!--                <small class="text-danger">{{ $message }}</small>-->
<!--            @enderror-->
<!--        </div>-->

<div class="ct-field">
    <label for="mobile">Mobile Number <span class="required">*</span></label>

    <input
        type="tel"
        name="mobile"
        id="mobile"
        placeholder="Enter mobile number (e.g. +91 9876543210)"
        value="{{ old('mobile') }}"
        inputmode="tel"
        maxlength="20"
        oninput="
            let value = this.value.replace(/[^0-9+]/g, '');
            value = value.replace(/\+/g, '');
            if (this.value.startsWith('+')) {
                value = '+' + value;
            }
            this.value = value;
        "
        required
    >

    @error('mobile')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

        <div class="ct-field">
            <label for="company">Company</label>
            <input
                type="text"
                name="company"
                id="company"
                placeholder="Enter your company name"
                value="{{ old('company') }}"
                maxlength="255"
            >
            @error('company')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="ct-field ct-full">
            <label for="inquiry_type">Inquiry Type</label>
            <select name="inquiry_type" id="inquiry_type" >

                @foreach ([
                    'General Enquiry',
                    'Technical Support',
                    'Feature Request',
                    'Sales Enquiry',
                    'Demo Request',
                    'Partnership'
                ] as $type)
                    <option
                        value="{{ $type }}"
                        {{ old('inquiry_type') === $type ? 'selected' : '' }}
                    >
                        {{ $type }}
                    </option>
                @endforeach
            </select>
            @error('inquiry_type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="ct-field ct-full">
            <label for="message">Message</label>
            <textarea
                name="message"
                id="message"
                rows="5"
                placeholder="Enter your message"
                
            >{{ old('message') }}</textarea>
            @error('message')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

    </div>

    <button type="submit" class="ct-submit">
        <i class="fa-solid fa-paper-plane"></i> Send Message
    </button>
</form>


            </div>
                </div>
            </div>

            {{-- BOTTOM ROW: MAP + OFFICE LOCATIONS --}}
            <div class="ct-reference-location-heading">
                <h2><i class="fa-solid fa-map-location-dot"></i> Our Office Locations</h2>
            </div>

            <div class="ct-reference-bottom">
                <div class="ct-reference-map-card">
                    <div class="ct-reference-map-toolbar">
                        <span><i class="fa-solid fa-location-dot"></i> Head Office - Noida</span>
                        <a href="https://www.google.com/maps/search/?api=1&query=B%2023%2C%20Sector%2063%2C%20Noida%2C%20Uttar%20Pradesh%20201301"
                           target="_blank" rel="noopener noreferrer">Open in Maps <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                    <div class="ct-reference-map">
                        <iframe
                            title="AttenZ Head Office Location - Sector 63, Noida"
                            src="https://www.google.com/maps?q=B-23%2C%20Sector%2063%2C%20B%20Block%2C%20Sector%2063%2C%20Noida%2C%20Uttar%20Pradesh%20201301&output=embed"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="ct-reference-map-caption">
                        <strong>Head Office - Noida</strong>
                        <span>B-23, Sector 63, Noida, U.P. 201301, India</span>
                    </div>
                </div>

                <aside class="ct-reference-offices">
                    <h3><i class="fa-solid fa-location-dot"></i> Find Us Here</h3>

                    <div class="ct-reference-office ct-reference-office-primary">
                        <span class="ct-reference-office-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <strong>Head Office - Noida</strong>
                            <p>B-23, Sector 63, Noida, U.P. 201301</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=B%2023%2C%20Sector%2063%2C%20Noida%2C%20Uttar%20Pradesh%20201301"
                               target="_blank" rel="noopener noreferrer">View on map <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        </div>
                    </div>

                    <div class="ct-reference-office">
                        <span class="ct-reference-office-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <strong>Ghaziabad Office</strong>
                            <p>406, 4th Floor, Orbit Plaza, Crossing Republic, Ghaziabad 201016, India</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=406%2C%204th%20Floor%2C%20Orbit%20Plaza%2C%20Crossing%20Republic%2C%20Ghaziabad%20201016" target="_blank" rel="noopener noreferrer">View on map <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        </div>
                    </div>

                    <div class="ct-reference-office">
                        <span class="ct-reference-office-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <strong>Pune Office</strong>
                            <p>3rd Floor, Mayuri Plaza, Dange Chowk, Pune 411033, India</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=3rd%20Floor%2C%20Mayuri%20Plaza%2C%20Dange%20Chowk%2C%20Pune%20411033" target="_blank" rel="noopener noreferrer">View on map <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        </div>
                    </div>

                    <div class="ct-reference-office">
                        <span class="ct-reference-office-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <strong>USA Office</strong>
                            <p>2779 Vineyard Park Pl, San Jose, California, USA</p>
                            <a href="tel:+14084611847"><i class="fa-solid fa-phone"></i> +1 408 461 1847</a><br>
                            <a href="https://www.google.com/maps/search/?api=1&query=2779%20Vineyard%20Park%20Pl%2C%20San%20Jose%2C%20California%2C%20USA" target="_blank" rel="noopener noreferrer">View on map <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        </div>
                    </div>

                    <div class="ct-reference-office">
                        <span class="ct-reference-office-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <strong>Dubai Office</strong>
                            <p>Unit 220, Street 1, Building 7, Discovery Garden, Dubai, UAE</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Unit%20220%2C%20Street%201%2C%20Building%207%2C%20Discovery%20Garden%2C%20Dubai" target="_blank" rel="noopener noreferrer">View on map <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        </div>
                    </div>

                </aside>
            </div>

            {{-- CONTACT DETAILS ROW: EMAIL, PHONE, WEBSITE AND SOCIAL LINKS --}}
            <div class="ct-contact-strip">

                <div class="ct-contact-tile">
                    <h3><i class="fa-regular fa-envelope"></i> Email us</h3>
                    <a class="ct-contact-main-link" href="mailto:sales@attenz.in">sales@attenz.in</a><br/>
                    <a class="ct-contact-main-link" href="mailto:sales@unibsglobal.in">sales@unibsglobal.com</a>
                    
                </div>

                <div class="ct-contact-tile">
                    <h3><i class="fa-solid fa-phone-volume"></i> Call / WhatsApp</h3>
                    <p>Mobile 1:
                        <a href="tel:+918076363208">+91 80763 63208</a>
                    </p>
                    <p>Mobile 2:
                        <a href="tel:+919211916583">+91 92119 16583</a>
                    </p>
                    <p>Office Landline:
                        <a href="tel:+911204007289">+91 120 400 7289</a>
                    </p>
                    <a href="https://wa.me/918076363208" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp us
                    </a>
                </div>

                <div class="ct-contact-tile">
                    <h3><i class="fa-solid fa-arrow-up-right-from-square"></i> Website</h3>
                    <a class="ct-contact-main-link" href="{{ url('/') }}" target="_blank" rel="noopener noreferrer">
                        {{ parse_url(url('/'), PHP_URL_HOST) ?? 'Visit AttenZ' }}
                    </a><br/>
                    <a class="ct-contact-main-link" href="https://unibsglobal.com/">www.unibsglobal.com</a>
                </div>

                <div class="ct-contact-tile">
                    <h3><i class="fa-solid fa-globe"></i> Follow us</h3>
                    <div class="ct-contact-socials">
                        <a href="https://www.linkedin.com/company/unibs-global-consulting" target="_blank" rel="noopener noreferrer"
                           aria-label="LinkedIn" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="https://www.facebook.com/people/UNIBS-Global-Consulting/61585612173987/" target="_blank" rel="noopener noreferrer"
                           aria-label="Facebook" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a class="ct-instagram" href="https://www.instagram.com/unibsglobal" target="_blank" rel="noopener noreferrer"
                           aria-label="Instagram" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a class="ct-whatsapp" href="https://wa.me/918076363208" target="_blank" rel="noopener noreferrer"
                           aria-label="WhatsApp" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="https://x.com/SolutionsUni" target="_blank" rel="noopener noreferrer"
   aria-label="X (Twitter)" title="X" class="ct-x"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>

            </div>

        </div>
    </section>




@endsection