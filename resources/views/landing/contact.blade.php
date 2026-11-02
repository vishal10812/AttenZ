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
    </style>

    {{-- HERO --}}
    <section class="ct-hero">
        <div class="ct-hero-inner">
            <!--<div class="ct-badge">-->
            <!--    <i class="fa-solid fa-headset"></i> We're here to help-->
            <!--</div>-->
            <!--<h1>Contact <span>Us</span></h1>-->
            <!--<p>Get in touch with the AttenZ team.</p>-->
        </div>
    </section>


    <section class="ct-section">

        <div class="ct-grid">

            {{-- LEFT CARD: MAP + VERTICAL OFFICE DETAILS --}}
            <div class="ct-location-card">

                {{-- GOOGLE MAP CARD --}}
                <div class="ct-map-card">
                    <iframe
                        title="AttenZ Office Location - B-23, Sector 63, Noida"
                        src="https://www.google.com/maps?q=B-23%2C%20Sector%2063%2C%20B%20Block%2C%20Sector%2063%2C%20Noida%2C%20Uttar%20Pradesh%20201301&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>

                {{-- OFFICE DETAILS COLUMN --}}
                <div class="ct-office-column">
                    <h2 style="font-size:22px;font-weight:800;color:#1e293b;line-height:1.2;margin:0 0 2px;">Office &amp; Contact Details</h2>

                    <div class="ct-office-card ct-office-primary">
                        <h3>Noida Office</h3>
                        <p>B 23, Sector 63 Road, B Block, Sector 63, Noida, Uttar Pradesh 201301, India</p>
                        <a class="ct-office-link" href="https://www.google.com/maps/search/?api=1&query=B%2023%2C%20Sector%2063%2C%20Noida%2C%20Uttar%20Pradesh%20201301" target="_blank" rel="noopener">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Open in Maps
                        </a>
                    </div>

                    <div class="ct-office-card">
                        <h3>Ghaziabad Office</h3>
                        <p>Suite 406, 4th Floor, Orbit Plaza, Crossing Republic, Ghaziabad 201016, India</p>
                    </div>

                    <div class="ct-office-card">
                        <h3>USA Office</h3>
                        <p>(C) 2779 Vineyard Park Pl, San Jose, CA 95148, USA</p>
                    </div>

                    <div class="ct-office-contact">
                        <h3>Contact UNIBS</h3>
                        <a href="mailto:sales@attenz.in">sales@attenz.in</a>
                        <a href="tel:+918076363208">+91 80763 63208</a>
                        <a href="tel:+911204007289">+91 120 4007289</a>
                    </div>
                </div>
            </div>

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

    </section>

@endsection