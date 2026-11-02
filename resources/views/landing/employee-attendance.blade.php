@extends('layouts.frontend.app')

@section('title', 'Employee Attendance Management System | AttenZ')

@section('content')

    <style>
        /* Sab classes `ab-` prefix ke saath hain (About Us page jaisi), Bootstrap par depend nahi karta. */

        .ab-wrap {
            max-width: 1200px;
            margin: auto;
        }

        .ab-label {
            display: inline-block;
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        /* HERO */
        .ab-hero {
            position: relative;
            overflow: hidden;
            padding: 150px 6% 110px;
            text-align: center;
            color: #fff;
            background:
                radial-gradient(circle at 15% 20%, rgba(56, 189, 248, .18), transparent 28%),
                radial-gradient(circle at 85% 30%, rgba(99, 102, 241, .22), transparent 30%),
                linear-gradient(135deg, #020617 0%, #0f172a 50%, #172554 100%);
        }

        .ab-hero::before {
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

        .ab-hero-inner {
            position: relative;
            z-index: 2;
            max-width: 900px;
            margin: auto;
        }

        .ab-badge {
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
            margin-bottom: 24px;
        }

        .ab-hero h1 {
            font-size: clamp(32px, 4.8vw, 58px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1.12;
            margin-bottom: 24px;
        }

        .ab-hero h1 span {
            display: block;
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .ab-hero p {
            color: #cbd5e1;
            font-size: 18px;
            line-height: 1.8;
            max-width: 720px;
            margin: auto;
        }

        /* SECTIONS */
        .ab-who,
        .ab-platform {
            background: #f8fafc;
            padding: 100px 6%;
        }

        .ab-mission {
            background: #fff;
            padding: 100px 6%;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }

        .ab-two {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .ab-platform .ab-two {
            grid-template-columns: .8fr 1.2fr;
            align-items: start;
        }

        .ab-who h2,
        .ab-platform h2,
        .ab-center h2 {
            font-size: clamp(28px, 4vw, 40px);
            font-weight: 800;
            letter-spacing: -1.3px;
            line-height: 1.2;
            color: #0f172a;
            margin-bottom: 20px;
        }

        .ab-who p,
        .ab-platform-text p {
            color: #64748b;
            font-size: 15.5px;
            line-height: 1.8;
            margin-bottom: 16px;
        }

        .ab-who p strong,
        .ab-platform-text p strong,
        .ab-center p strong,
        .ab-value p strong {
            color: #0f172a;
        }

        .ab-who a.ab-link {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .ab-center {
            max-width: 760px;
            margin: 0 auto 50px;
            text-align: center;
        }

        .ab-center p {
            color: #64748b;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 14px;
        }

        /* IMAGE BOX */
        .ab-imgbox {
            padding: 28px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .08);
            text-align: center;
        }

        .ab-imgbox img {
            display: block;
            width: 100%;
            max-width: 560px;
            height: auto;
            margin: 0 auto;
            border-radius: 12px;
        }

        /* DARK CARD */
        .ab-card {
            position: relative;
            overflow: hidden;
            padding: 40px;
            border-radius: 22px;
            color: #fff;
            background:
                radial-gradient(circle at 85% 10%, rgba(99, 102, 241, .35), transparent 35%),
                linear-gradient(160deg, #0f172a 0%, #1e3a8a 100%);
            box-shadow: 0 25px 60px rgba(15, 23, 42, .25);
        }

        .ab-card-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            box-shadow: 0 10px 24px rgba(56, 189, 248, .3);
        }

        .ab-card h3 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .ab-card>p {
            color: #cbd5e1;
            font-size: 14.5px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .ab-checks {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .ab-checks div {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e2e8f0;
            font-size: 14.5px;
        }

        .ab-checks i {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #38bdf8;
            background: rgba(56, 189, 248, .15);
        }

        /* HIGHLIGHT */
        .ab-highlight {
            margin: 26px 0 0;
            padding: 22px 26px;
            border-left: 4px solid #2563eb;
            border-radius: 0 14px 14px 0;
            background: #eff6ff;
            color: #0f172a;
            font-weight: 700;
            line-height: 1.7;
            text-align: left;
        }

        /* VALUE CARDS / FEATURES */
        .ab-values {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-top: 40px;
        }

        .ab-value {
            position: relative;
            overflow: hidden;
            padding: 34px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            transition: .3s;
        }

        .ab-value::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #eff6ff;
            top: -38px;
            right: -38px;
        }

        .ab-value:hover {
            transform: translateY(-7px);
            background: #fff;
            border-color: #bfdbfe;
            box-shadow: 0 18px 40px rgba(15, 23, 42, .09);
        }

        .ab-value-icon {
            position: relative;
            z-index: 2;
            width: 56px;
            height: 56px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
            margin-bottom: 22px;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            box-shadow: 0 10px 24px rgba(56, 189, 248, .26);
        }

        .ab-value h3 {
            position: relative;
            z-index: 2;
            font-size: 21px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .ab-value p {
            position: relative;
            z-index: 2;
            color: #64748b;
            font-size: 14.5px;
            line-height: 1.75;
            margin-bottom: 12px;
        }

        .ab-value ul,
        .ab-list {
            position: relative;
            z-index: 2;
            list-style: none;
            padding: 0;
            margin: 6px 0 0;
        }

        .ab-value li,
        .ab-list li {
            position: relative;
            padding-left: 26px;
            margin-bottom: 9px;
            color: #475569;
            font-size: 14.5px;
            line-height: 1.6;
        }

        .ab-value li::before,
        .ab-list li::before {
            content: "\2713";
            position: absolute;
            left: 0;
            top: 1px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 800;
            color: #2563eb;
            background: #eff6ff;
        }

        .ab-value h4 {
            position: relative;
            z-index: 2;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin: 16px 0 8px;
        }

        /* Geo-fencing wide row */
        .ab-feature-wide {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .ab-feature-wide .ab-value:hover {
            transform: none;
        }

        /* PLATFORM ITEMS */
        .ab-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            text-decoration: none;
            color: #fff;
            font-weight: 700;
            font-size: 14.5px;
            padding: 14px 26px;
            border-radius: 50px;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            box-shadow: 0 12px 30px rgba(56, 189, 248, .25);
            transition: .25s;
        }

        .ab-btn i {
            font-size: 12px;
            transition: transform .25s;
        }

        .ab-btn:hover {
            transform: translateY(-3px);
            color: #fff;
        }

        .ab-btn:hover i {
            transform: translateX(4px);
        }

        .ab-platform-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .ab-platform-grid.ab-grid-one {
            grid-template-columns: 1fr;
        }

        .ab-platform-grid>.ab-item:last-child:nth-child(odd) {
            grid-column: 1 / -1;
        }

        .ab-item {
            display: flex;
            gap: 16px;
            padding: 22px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: .3s;
        }

        .ab-item:hover {
            transform: translateY(-4px);
            border-color: #bfdbfe;
            box-shadow: 0 14px 34px rgba(15, 23, 42, .08);
        }

        .ab-item>i {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #2563eb;
            background: #eff6ff;
        }

        .ab-item h4 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 5px;
        }

        .ab-item p {
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.6;
            margin: 0;
        }

        /* TWO LIST BOXES */
        .ab-lists {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-top: 40px;
        }

        .ab-listbox {
            padding: 30px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
        }

        .ab-listbox h3 {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 16px;
        }

        /* FAQ */
        .ab-faq {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .ab-faq-item {
            padding: 22px 26px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: .3s;
        }

        .ab-faq-item:hover {
            border-color: #bfdbfe;
            background: #fff;
            box-shadow: 0 14px 34px rgba(15, 23, 42, .07);
        }

        .ab-faq-item h3 {
            font-size: 17.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .ab-faq-item p {
            color: #64748b;
            font-size: 14.5px;
            line-height: 1.75;
            margin: 0;
        }

        /* CTA */
        .ab-cta-sec {
            background: #f8fafc;
            padding: 0 6% 100px;
        }

        .ab-cta-sec.ab-cta-top {
            padding-top: 100px;
        }

        .ab-cta {
            max-width: 1200px;
            margin: auto;
            padding: 55px 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            border-radius: 24px;
            color: #fff;
            background:
                radial-gradient(circle at 80% 20%, rgba(99, 102, 241, .25), transparent 30%),
                linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .ab-cta .ab-label {
            color: #7dd3fc;
        }

        .ab-cta h2 {
            font-size: clamp(26px, 4vw, 36px);
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .ab-cta p {
            color: #cbd5e1;
            line-height: 1.7;
            max-width: 560px;
            margin: 0;
        }

        .ab-cta .ab-btn {
            margin-top: 0;
            white-space: nowrap;
        }

        /* RESPONSIVE */
        @media (max-width: 950px) {

            .ab-two,
            .ab-platform .ab-two,
            .ab-feature-wide {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .ab-values,
            .ab-lists {
                grid-template-columns: 1fr;
            }

            .ab-cta {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 620px) {
            .ab-hero {
                padding: 125px 5% 80px;
            }

            .ab-hero p {
                font-size: 16px;
            }

            .ab-who,
            .ab-mission,
            .ab-platform {
                padding: 65px 5%;
            }

            .ab-cta-sec {
                padding: 0 5% 70px;
            }

            .ab-cta-sec.ab-cta-top {
                padding-top: 70px;
            }

            .ab-card {
                padding: 28px 22px;
            }

            .ab-value {
                padding: 28px 24px;
            }

            .ab-platform-grid {
                grid-template-columns: 1fr;
            }

            .ab-cta {
                padding: 38px 24px;
            }

            .ab-imgbox {
                padding: 18px;
            }
        }
    </style>

    {{-- HERO --}}
    <section class="ab-hero">
        <div class="ab-hero-inner">
            <div class="ab-badge">
                <i class="fa-solid fa-calendar-check"></i> Attendance Management System
            </div>
            <h1>
                Employee Attendance Management System:
                <span>How AttenZ Makes Attendance Smarter and Simpler</span>
            </h1>
            <p>
                Geo-Fencing, Punch In/Punch Out, remote attendance, shift tracking, leave management and automated
                notifications - all in one application by UNI Business Solutions.
            </p>
        </div>
    </section>


    {{-- INTRO --}}
    <section class="ab-who">
        <div class="ab-wrap">
            <div class="ab-two">

                <div>
                    <span class="ab-label">AttenZ Website</span>

                    <h2>Attendance Looks Simple. Until Your Organization Grows.</h2>

                    <p>
                        <strong>AttenZ Website &rarr;</strong>
                        <a class="ab-link" href="https://attenz.in" target="_blank">https://attenz.in</a>
                    </p>

                    <p>
                        Managing employee attendance may sound like a simple administrative task, but for a growing
                        organization, it can quickly become complicated.
                    </p>

                    <p>
                        Employees may work from different locations. Shifts may vary. Leave requests need to be
                        tracked. Working hours need to be recorded. HR teams need accurate attendance information,
                        while employees want an easy way to check their own records.
                    </p>

                    <p>
                        When attendance depends on registers, spreadsheets, emails, and manual follow-ups, even a
                        routine process can become time-consuming. This is where a modern
                        <strong>employee attendance management system</strong> can make a difference.
                    </p>

                    <p>
                        <strong>AttenZ</strong>, developed by <strong>UNI Business Solutions</strong>, brings everyday
                        attendance requirements together in one application, making attendance management simpler for
                        both employees and organizations.
                    </p>
                </div>

                <div class="ab-imgbox">
                    <img src="{{ asset('assets/images/attenz_logo2.jpeg') }}"
                        alt="AttenZ Employee Attendance Management System">
                </div>

            </div>
        </div>
    </section>


    {{-- WHY MODERN ORGANIZATIONS --}}
    <section class="ab-mission">
        <div class="ab-wrap">
            <div class="ab-center" style="margin-bottom:0;">
                <span class="ab-label">The Challenge</span>
                <h2>Why Modern Organizations Need Smarter Attendance Management</h2>

                <p>Traditional attendance management often involves multiple disconnected processes.</p>

                <p>
                    An employee records attendance. HR maintains records. Leave requests may arrive through email or
                    messages. Working hours may be tracked separately. Employees may need to contact HR whenever they
                    want to check their attendance or leave information.
                </p>

                <p>As an organization grows, managing all of this manually becomes increasingly difficult.</p>

                <p>
                    A digital attendance management system can bring these processes together and create a more
                    organized workflow.
                </p>

                <div class="ab-highlight">
                    The goal isn't simply to replace a paper register with an app. The real advantage is having
                    attendance information and related activities available through one connected system.
                </div>
            </div>
        </div>
    </section>


    {{-- MEET ATTENZ --}}
    <section class="ab-platform">
        <div class="ab-wrap">
            <div class="ab-two">

                <div class="ab-platform-text">
                    <span class="ab-label">Meet AttenZ</span>

                    <h2>Meet AttenZ by UNI Business Solutions</h2>

                    <p>
                        <strong>AttenZ is an all-in-one employee attendance management solution developed by UNI
                            Business Solutions.</strong>
                    </p>

                    <p>
                        It is designed around the everyday needs of employees, HR teams, and management. Whether
                        employees work from an office, work remotely, or follow different shifts, AttenZ provides a
                        convenient way to record attendance and access important attendance-related information.
                    </p>

                    <p>
                        This approach helps reduce dependence on manual attendance processes while giving employees
                        greater visibility into their own records.
                    </p>

                    <a href="{{ route('landing.request-demo') }}" class="ab-btn">
                        Request a Demo <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="ab-platform-grid">

                    <div class="ab-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <h4>Geo-Fencing</h4>
                            <p>Location-based attendance for your workplace.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-fingerprint"></i>
                        <div>
                            <h4>Punch In &amp; Punch Out</h4>
                            <p>Automatic daily attendance through the app.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-house-laptop"></i>
                        <div>
                            <h4>Remote Attendance</h4>
                            <p>Record attendance while working from home.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <div>
                            <h4>Attendance History</h4>
                            <p>Employees view their own records anytime.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-business-time"></i>
                        <div>
                            <h4>Shift &amp; Working Hours</h4>
                            <p>Track shift timings and working hours.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-plane-departure"></i>
                        <div>
                            <h4>Leave Applications</h4>
                            <p>Apply for leave and check status in-app.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-list-check"></i>
                        <div>
                            <h4>Leave History</h4>
                            <p>Leave history and request status in one place.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-envelope-circle-check"></i>
                        <div>
                            <h4>Email Notifications</h4>
                            <p>Automated updates for employees, managers and HR.</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>


    {{-- KEY FEATURES --}}
    <section class="ab-mission">
        <div class="ab-wrap">

            <div class="ab-center">
                <span class="ab-label">Key Features</span>
                <h2>Seven Ways AttenZ Simplifies Attendance</h2>
            </div>

            {{-- FEATURE 1 --}}
            <div class="ab-feature-wide">

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-location-crosshairs"></i></div>
                    <h3>1. Smart Geo-Fencing for Location-Based Attendance</h3>
                    <p>
                        One of the challenges organizations face with attendance is knowing whether an employee is
                        recording attendance from the expected workplace.
                    </p>
                    <p>AttenZ addresses this with <strong>Geo-Fencing</strong>.</p>
                    <p>
                        Organizations can define a geographical area around a workplace and use that location
                        boundary as part of their attendance process. This can help organizations:
                    </p>
                    <ul>
                        <li>Define workplace locations</li>
                        <li>Set a geographical radius</li>
                        <li>Support location-based attendance</li>
                        <li>Improve attendance accuracy</li>
                        <li>Maintain better visibility over workplace attendance</li>
                    </ul>
                    <p style="margin-top:14px;">
                        For organizations where location matters, Geo-Fencing adds another layer of control to the
                        attendance process.
                    </p>
                </div>

                <div class="ab-imgbox">
                    <img src="{{ asset('assets/images/attenz_logo2.jpeg') }}" alt="AttenZ Geo-Fencing Attendance">
                </div>

            </div>

            {{-- FEATURES 2-7 --}}
            <div class="ab-values">

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-fingerprint"></i></div>
                    <h3>2. Simple Punch In and Punch Out</h3>
                    <p>Attendance shouldn't require a complicated routine.</p>
                    <p>
                        AttenZ provides <strong>Punch In and Punch Out</strong> functionality that allows employees to
                        record the beginning and end of their workday through the application.
                    </p>
                    <p>
                        Instead of depending on manual registers or separate attendance processes, employees can
                        manage their daily attendance through the app.
                    </p>
                    <p>
                        For HR and management, this creates a more structured way to maintain attendance records. For
                        employees, it means a simpler everyday experience.
                    </p>
                </div>

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-house-laptop"></i></div>
                    <h3>3. Remote Attendance for Today's Flexible Workplace</h3>
                    <p>
                        Many organizations now support work-from-home and other remote working arrangements. This
                        creates an important question: how do you maintain consistent attendance tracking when
                        employees aren't physically in the office?
                    </p>
                    <p>
                        AttenZ supports <strong>remote attendance</strong>, allowing employees to Punch In and Punch
                        Out while working from home.
                    </p>
                    <p>
                        This gives organizations a way to maintain attendance records across different working
                        environments while giving employees the flexibility they need.
                    </p>
                    <div class="ab-highlight" style="position:relative;z-index:2;font-size:14.5px;">
                        Office or remote - your attendance stays connected with AttenZ.
                    </div>
                </div>

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <h3>4. Attendance History at Your Fingertips</h3>
                    <p>
                        Employees shouldn't always have to contact HR just to find out about their previous
                        attendance.
                    </p>
                    <p>
                        With AttenZ, employees can
                        <strong>view their attendance history directly through the application</strong>.
                    </p>
                    <p>
                        This gives employees greater visibility into their attendance records and helps them
                        understand their previous working days and attendance patterns.
                    </p>
                    <p>
                        Instead of relying on scattered information, employees can check their attendance information
                        from one place.
                    </p>
                </div>

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-business-time"></i></div>
                    <h3>5. Shift and Working-Hour Tracking</h3>
                    <p>Not every organization follows the same working schedule.</p>
                    <p>
                        Different employees may have different shifts, schedules, or working hours. Keeping track of
                        these details manually can add another layer of administrative work.
                    </p>
                    <p>
                        AttenZ helps employees and organizations track <strong>shift timings and working
                            hours</strong> as part of the attendance management process.
                    </p>
                    <p>
                        This gives employees better visibility into their working schedule while helping
                        organizations maintain more organized attendance and working-hour information.
                    </p>
                </div>

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-plane-departure"></i></div>
                    <h3>6. Leave Management Without the Paperwork</h3>
                    <p>Attendance and leave management are closely connected.</p>
                    <p>
                        In many organizations, employees still depend on emails, messages, or paper forms to request
                        leave. AttenZ brings <strong>leave management into the same application</strong>, so employees
                        can apply for leave and check the status of their requests. They can also view:
                    </p>
                    <ul>
                        <li>Total leaves taken</li>
                        <li>Available leave balance</li>
                        <li>Pending leave requests</li>
                        <li>Previous leave history</li>
                    </ul>
                    <h4>Simple for Employees. Organized for Management.</h4>
                    <p>
                        From submitting a leave request to checking leave history, employees can manage their leave
                        information from one place. For organizations, this creates a more structured approach to
                        handling leave-related activities.
                    </p>
                </div>

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-envelope-circle-check"></i></div>
                    <h3>7. Automated Email Notifications</h3>
                    <p>
                        Important attendance activities shouldn't depend entirely on manual communication.
                    </p>
                    <p>
                        AttenZ supports <strong>automated email notifications</strong> to help keep employees,
                        managers, and HR teams informed about relevant attendance-related activities and requests.
                    </p>
                    <p>
                        Automation can reduce repetitive communication and unnecessary follow-ups while helping
                        everyone stay updated.
                    </p>
                    <p>
                        This is particularly useful when organizations are managing attendance for a larger
                        workforce.
                    </p>
                </div>

            </div>

        </div>
    </section>


    {{-- ONE ATTENDANCE APP --}}
    <section class="ab-who">
        <div class="ab-wrap">

            <div class="ab-center">
                <span class="ab-label">All in One</span>
                <h2>One Attendance App for Everyday Requirements</h2>
                <p>
                    One of the biggest advantages of AttenZ is that organizations don't need to treat every
                    attendance activity as a separate process. AttenZ brings essential attendance functions together
                    in one application.
                </p>
            </div>

            <div class="ab-imgbox" style="max-width:900px;margin:0 auto;">
                <img src="{{ asset('assets/images/attenz_logo2.jpeg') }}" alt="AttenZ Attendance Management"
                    style="max-width:100%;">
            </div>

            <div class="ab-lists">

                <div class="ab-listbox">
                    <h3>Employees can use AttenZ to:</h3>
                    <ul class="ab-list">
                        <li>Punch In and Punch Out</li>
                        <li>View attendance history</li>
                        <li>Check shift and working hours</li>
                        <li>Record attendance while working remotely</li>
                        <li>Apply for leave</li>
                        <li>Check leave status and history</li>
                        <li>Stay informed through notifications</li>
                    </ul>
                </div>

                <div class="ab-listbox">
                    <h3>HR and management can use AttenZ to:</h3>
                    <ul class="ab-list">
                        <li>Manage employee attendance</li>
                        <li>Configure workplace Geo-Fencing</li>
                        <li>Monitor attendance and working hours</li>
                        <li>Maintain structured attendance records</li>
                        <li>Manage leave requests</li>
                        <li>Support remote attendance</li>
                        <li>Reduce manual attendance processes</li>
                        <li>Improve attendance visibility</li>
                        <li>Automate important notifications</li>
                    </ul>
                </div>

            </div>

            <p style="text-align:center;color:#64748b;margin-top:30px;">
                This shared approach helps create a more connected attendance experience.
            </p>

        </div>
    </section>


    {{-- OFFICE AND REMOTE --}}
    <section class="ab-mission">
        <div class="ab-wrap">
            <div class="ab-two">

                <div class="ab-who" style="background:transparent;padding:0;">
                    <span class="ab-label">Flexible Work</span>
                    <h2>AttenZ for Office and Remote Work</h2>

                    <p>Modern organizations often need flexibility.</p>

                    <p>
                        An employee might work from the office on Monday, work remotely on Tuesday, and follow a
                        different shift later in the week. Attendance management needs to keep up with these changing
                        work patterns.
                    </p>

                    <p>
                        AttenZ is designed to support both <strong>office-based and remote working
                            environments</strong>, helping organizations maintain a consistent attendance process even
                        when employees work from different locations.
                    </p>

                    <p>
                        This makes it suitable for organizations looking for an attendance solution that can adapt to
                        modern working practices.
                    </p>
                </div>

                <div class="ab-card">
                    <div class="ab-card-icon"><i class="fa-solid fa-building-user"></i></div>
                    <h3>Why Choose AttenZ?</h3>
                    <p>
                        The right solution should solve real everyday problems without making the process more
                        complicated. AttenZ focuses on five key principles.
                    </p>

                    <div class="ab-checks" style="gap:18px;">
                        <div style="align-items:flex-start;">
                            <i class="fa-solid fa-check" style="margin-top:2px;"></i>
                            <span><strong>Simple</strong> - an easy way to manage daily attendance and related
                                activities.</span>
                        </div>
                        <div style="align-items:flex-start;">
                            <i class="fa-solid fa-check" style="margin-top:2px;"></i>
                            <span><strong>Connected</strong> - attendance, working hours, shifts, leave, history and
                                notifications in one app.</span>
                        </div>
                        <div style="align-items:flex-start;">
                            <i class="fa-solid fa-check" style="margin-top:2px;"></i>
                            <span><strong>Flexible</strong> - remote attendance for employees outside the traditional
                                office.</span>
                        </div>
                        <div style="align-items:flex-start;">
                            <i class="fa-solid fa-check" style="margin-top:2px;"></i>
                            <span><strong>Transparent</strong> - employees can access their own attendance and leave
                                information.</span>
                        </div>
                        <div style="align-items:flex-start;">
                            <i class="fa-solid fa-check" style="margin-top:2px;"></i>
                            <span><strong>Practical</strong> - built around everyday requirements, not unnecessary
                                complexity.</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- BEYOND REGISTERS + EMPLOYEE EXPERIENCE + UNI APPROACH --}}
    <section class="ab-who">
        <div class="ab-wrap">

            <div class="ab-center">
                <span class="ab-label">Moving Forward</span>
                <h2>Beyond Registers, Towards a Better Experience</h2>
            </div>

            <div class="ab-values" style="grid-template-columns:repeat(3,1fr);margin-top:0;">

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-table-list"></i></div>
                    <h3>Moving Beyond Registers and Spreadsheets</h3>
                    <p>
                        For many organizations, spreadsheets have been a useful starting point. But as the workforce
                        grows, they become increasingly difficult to maintain.
                    </p>
                    <p>
                        Data may need to be entered manually. Multiple files may need to be updated. Remote
                        attendance can become harder to manage. Leave records may exist separately from attendance
                        records.
                    </p>
                    <p>
                        A dedicated <strong>employee attendance management system</strong> provides a more structured
                        alternative.
                    </p>
                </div>

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-face-smile"></i></div>
                    <h3>A Better Employee Experience</h3>
                    <p>
                        Attendance management isn't only an HR responsibility. Employees interact with attendance
                        systems every working day.
                    </p>
                    <p>
                        A complicated system can create frustration. A simple one can become almost invisible -
                        employees can Punch In, Punch Out, check their records, apply for leave, and continue with
                        their work.
                    </p>
                    <p><strong>That is the experience AttenZ aims to provide.</strong></p>
                </div>

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-lightbulb"></i></div>
                    <h3>The UNI Business Solutions Approach</h3>
                    <p>
                        AttenZ is developed by <strong>UNI Business Solutions</strong>, a technology solutions company
                        focused on creating practical digital solutions for modern business requirements.
                    </p>
                    <p>
                        The idea is simple: technology should solve everyday problems without unnecessarily
                        complicating them.
                    </p>
                    <p>
                        By bringing attendance and related activities into one application, AttenZ aims to create a
                        more efficient and convenient attendance experience.
                    </p>
                </div>

            </div>

        </div>
    </section>


    {{-- IS ATTENZ RIGHT --}}
    <section class="ab-platform">
        <div class="ab-wrap">
            <div class="ab-two">

                <div class="ab-platform-text">
                    <span class="ab-label">Is It Right for You?</span>

                    <h2>Is AttenZ Right for Your Organization?</h2>

                    <p>AttenZ may be worth exploring if your organization:</p>

                    <p>
                        Instead of trying to determine whether a long list of features sounds useful, the best
                        approach is to see how the system fits into your actual workflow.
                    </p>
                </div>

                <div class="ab-card">
                    <div class="ab-checks">
                        <div><i class="fa-solid fa-check"></i> Still relies heavily on manual attendance</div>
                        <div><i class="fa-solid fa-check"></i> Uses spreadsheets to maintain employee attendance</div>
                        <div><i class="fa-solid fa-check"></i> Has employees working remotely</div>
                        <div><i class="fa-solid fa-check"></i> Needs location-based attendance</div>
                        <div><i class="fa-solid fa-check"></i> Manages multiple shifts</div>
                        <div><i class="fa-solid fa-check"></i> Wants employees to access their own attendance history
                        </div>
                        <div><i class="fa-solid fa-check"></i> Wants to simplify leave applications and tracking</div>
                        <div><i class="fa-solid fa-check"></i> Wants to reduce repetitive attendance-related
                            communication</div>
                        <div><i class="fa-solid fa-check"></i> Is looking for an all-in-one attendance management
                            solution</div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- FREE DEMO CTA --}}
    <section class="ab-cta-sec ab-cta-top">
        <div class="ab-cta">
            <div>
                <span class="ab-label">Free Demo</span>
                <h2>Experience AttenZ With a Free Demo</h2>
                <p>
                    Choosing an attendance management system is an important decision because it becomes part of your
                    everyday operations. <strong>Book a FREE AttenZ demo</strong> and explore how Geo-Fencing, Punch
                    In/Punch Out, remote attendance, shift tracking, attendance history, leave management, and
                    automated notifications can fit into your workflow.
                </p>
            </div>

            <a href="{{ route('landing.request-demo') }}" class="ab-btn">
                Book FREE Demo <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </section>


    {{-- FAQ --}}
    <section class="ab-mission">
        <div class="ab-wrap">

            <div class="ab-center">
                <span class="ab-label">FAQ</span>
                <h2>Frequently Asked Questions About AttenZ</h2>
            </div>

            <div class="ab-faq">

                <div class="ab-faq-item">
                    <h3>What is an employee attendance management system?</h3>
                    <p>
                        An employee attendance management system is software that helps organizations record, manage,
                        and monitor employee attendance digitally. Depending on the solution, it can also include
                        features such as working-hour tracking, shifts, leave management, location-based attendance,
                        and notifications.
                    </p>
                </div>

                <div class="ab-faq-item">
                    <h3>What is AttenZ?</h3>
                    <p>
                        <strong>AttenZ</strong> is an all-in-one employee attendance management application developed
                        by UNI Business Solutions. It includes features such as Geo-Fencing, Punch In and Punch Out,
                        remote attendance, attendance history, shift-hour tracking, leave management, and automated
                        email notifications.
                    </p>
                </div>

                <div class="ab-faq-item">
                    <h3>Can employees use AttenZ while working from home?</h3>
                    <p>
                        Yes. AttenZ supports remote attendance, allowing employees to Punch In and Punch Out while
                        working from home.
                    </p>
                </div>

                <div class="ab-faq-item">
                    <h3>Does AttenZ support location-based attendance?</h3>
                    <p>
                        Yes. AttenZ includes Geo-Fencing functionality that allows organizations to define a workplace
                        location and geographical radius for location-based attendance management.
                    </p>
                </div>

                <div class="ab-faq-item">
                    <h3>Can employees view their attendance history?</h3>
                    <p>Yes. Employees can view their attendance history directly through the AttenZ application.</p>
                </div>

                <div class="ab-faq-item">
                    <h3>Can employees apply for leave through AttenZ?</h3>
                    <p>Yes. Employees can apply for leave through the app and view their leave status and history.</p>
                </div>

                <div class="ab-faq-item">
                    <h3>Does AttenZ support shift and working-hour tracking?</h3>
                    <p>
                        Yes. AttenZ provides shift and working-hour tracking to help employees and organizations
                        maintain better visibility into working schedules and attendance.
                    </p>
                </div>

                <div class="ab-faq-item">
                    <h3>Who developed AttenZ?</h3>
                    <p>
                        AttenZ was developed by <strong>UNI Business Solutions</strong> as an attendance management
                        solution for modern organizations.
                    </p>
                </div>

                <div class="ab-faq-item">
                    <h3>How can I see AttenZ in action?</h3>
                    <p>
                        You can request a <strong>FREE demo of AttenZ</strong> to explore the application and
                        understand how it can fit into your organization's attendance workflow.
                    </p>
                </div>

            </div>

        </div>
    </section>


    {{-- FINAL THOUGHTS --}}
    <section class="ab-who">
        <div class="ab-wrap">
            <div class="ab-center" style="margin-bottom:0;">
                <span class="ab-label">Final Thoughts</span>
                <h2>Employee Attendance Management Doesn't Have to Be Complicated</h2>

                <p>
                    Organizations need a solution that works for employees, supports HR and management, and can adapt
                    to both traditional and flexible working environments.
                </p>

                <p>
                    With <strong>Geo-Fencing, Punch In and Punch Out, remote attendance, attendance history,
                        shift-hour tracking, leave management, and automated notifications</strong>, AttenZ brings
                    essential attendance requirements together in one application.
                </p>

                <p>
                    Developed by <strong>UNI Business Solutions</strong>, AttenZ is built around a simple idea:
                </p>

                <div class="ab-highlight" style="text-align:center;border-left:0;border-radius:14px;">
                    Smart Attendance. Simple Management.
                </div>

                <p style="margin-top:26px;">
                    If you're ready to move beyond manual attendance registers, spreadsheets, and disconnected
                    processes, explore what AttenZ can do for your organization.
                </p>

                <p><strong>Book your FREE AttenZ demo today and experience a smarter way to manage employee
                        attendance.</strong></p>
            </div>
        </div>
    </section>


    {{-- FINAL CTA --}}
    <section class="ab-cta-sec">
        <div class="ab-cta">
            <div>
                <span class="ab-label">Get Started</span>
                <h2>Smart Attendance. Simple Management.</h2>
                <p>See how AttenZ can simplify attendance management for your organization.</p>
            </div>

            <a href="{{ route('landing.request-demo') }}" class="ab-btn">
                Request Free Demo <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </section>

@endsection