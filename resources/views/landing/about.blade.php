@extends('layouts.frontend.app')

@section('title', 'About Us - AttenZ')

@section('content')

    <style>
        /* Sab classes `ab-` prefix ke saath hain, Bootstrap CSS ya `frontend-container` par depend nahi karta. */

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
            padding: 100px 6% 110px;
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
            max-width: 850px;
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
            font-size: clamp(38px, 5.5vw, 66px);
            font-weight: 800;
            letter-spacing: -2.2px;
            line-height: 1.1;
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

        /* WHO WE ARE */
        .ab-who {
            background: #f8fafc;
            padding: 100px 6%;
        }

        .ab-two {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .ab-who h2,
        .ab-platform h2 {
            font-size: clamp(30px, 4vw, 42px);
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

        /* MISSION */
        .ab-mission {
            background: #fff;
            padding: 100px 6%;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }

        .ab-center {
            max-width: 700px;
            margin: 0 auto 50px;
            text-align: center;
        }

        .ab-center h2 {
            font-size: clamp(30px, 4vw, 42px);
            font-weight: 800;
            letter-spacing: -1.3px;
            line-height: 1.2;
            color: #0f172a;
            margin-bottom: 16px;
        }

        .ab-center p {
            color: #64748b;
            font-size: 16px;
            line-height: 1.8;
        }

        .ab-values {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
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
            margin-bottom: 10px;
        }

        .ab-value p {
            position: relative;
            z-index: 2;
            color: #64748b;
            font-size: 14.5px;
            line-height: 1.75;
        }

        /* PLATFORM */
        .ab-platform {
            background: #f8fafc;
            padding: 100px 6%;
        }

        .ab-platform .ab-two {
            grid-template-columns: .8fr 1.2fr;
            align-items: start;
        }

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
        }

        /* CTA */
        .ab-cta-sec {
            background: #f8fafc;
            padding: 0 6% 100px;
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
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .ab-cta p {
            color: #cbd5e1;
            line-height: 1.7;
            max-width: 520px;
        }

        .ab-cta .ab-btn {
            margin-top: 0;
            white-space: nowrap;
        }

        /* RESPONSIVE */
        @media (max-width: 950px) {

            .ab-two,
            .ab-platform .ab-two {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .ab-values {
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
        }
    </style>

    {{-- HERO --}}
    <section class="ab-hero">
        <div class="ab-hero-inner">
            <div class="ab-badge">
                <i class="fa-solid fa-circle-info"></i> About AttenZ
            </div>
            <h1>
                Smarter People Management.
                <span>Better Organizations.</span>
            </h1>
            <p>
                AttenZ is a modern employee management platform designed to simplify HR operations, improve workforce
                visibility, and help organizations build a more productive workplace.
            </p>
        </div>
    </section>


    {{-- WHO WE ARE --}}
    <section class="ab-who">
        <div class="ab-wrap">
            <div class="ab-two">

                <div>
                    <span class="ab-label">Who We Are</span>

                    <h2>One Platform for Your Entire Employee Lifecycle</h2>

                    <p>
                        Managing employees involves much more than maintaining employee records. Organizations need
                        connected processes for attendance, performance, HR operations, and employee lifecycle
                        management.
                    </p>

                    <p>
                        AttenZ brings these essential processes together in one centralized platform, helping HR teams
                        and managers work more efficiently while giving employees a better experience.
                    </p>

                    <p>
                        From onboarding to performance reviews and eventually offboarding, AttenZ helps organizations
                        manage every stage of the employee journey.
                    </p>
                </div>

                <div class="ab-card">
                    <div class="ab-card-icon"><i class="fa-solid fa-users-gear"></i></div>

                    <h3>Built for Modern HR Teams</h3>

                    <p>
                        Simplify everyday HR processes with centralized employee information, structured workflows,
                        performance tracking, and powerful management tools.
                    </p>

                    <div class="ab-checks">
                        <div><i class="fa-solid fa-check"></i> Employee Management</div>
                        <div><i class="fa-solid fa-check"></i> Attendance Management</div>
                        <div><i class="fa-solid fa-check"></i> Performance Management</div>
                        <div><i class="fa-solid fa-check"></i> HR Operations</div>
                        <div><i class="fa-solid fa-check"></i> Employee Offboarding</div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- OUR MISSION --}}
    <section class="ab-mission">
        <div class="ab-wrap">

            <div class="ab-center">
                <span class="ab-label">Our Mission</span>
                <h2>Making HR Management Simple and Effective</h2>
                <p>
                    Our mission is to help organizations spend less time managing administrative processes and more
                    time focusing on their people.
                </p>
            </div>

            <div class="ab-values">

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-bolt"></i></div>
                    <h3>Simplify</h3>
                    <p>
                        Make everyday HR processes easier with organized workflows and centralized employee
                        information.
                    </p>
                </div>

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-chart-line"></i></div>
                    <h3>Improve</h3>
                    <p>
                        Give managers and HR teams better visibility into workforce performance and employee
                        development.
                    </p>
                </div>

                <div class="ab-value">
                    <div class="ab-value-icon"><i class="fa-solid fa-people-group"></i></div>
                    <h3>Empower</h3>
                    <p>
                        Create a better employee experience by connecting people, processes, and organizational goals.
                    </p>
                </div>

            </div>

        </div>
    </section>


    {{-- THE ATTENZ PLATFORM --}}
    <section class="ab-platform">
        <div class="ab-wrap">
            <div class="ab-two">

                <div class="ab-platform-text">
                    <span class="ab-label">The AttenZ Platform</span>

                    <h2>Everything Your Workforce Needs</h2>

                    <p>
                        AttenZ provides a connected environment for managing your workforce and HR processes.
                    </p>

                    <a href="{{ route('landing.request-demo') }}" class="ab-btn">
                        Request a Demo <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="ab-platform-grid">

                    <div class="ab-item">
                        <i class="fa-solid fa-user-group"></i>
                        <div>
                            <h4>Employee Management</h4>
                            <p>Manage employee information and organizational details.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-calendar-check"></i>
                        <div>
                            <h4>Attendance</h4>
                            <p>Track employee attendance and workforce activity.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-chart-simple"></i>
                        <div>
                            <h4>Performance</h4>
                            <p>Manage KPIs, appraisals, ratings, and reviews.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-user-tie"></i>
                        <div>
                            <h4>HR Management</h4>
                            <p>Manage important HR workflows from one platform.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <div>
                            <h4>Offboarding</h4>
                            <p>Manage resignation and employee exit workflows.</p>
                        </div>
                    </div>

                    <div class="ab-item">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>
                            <h4>Secure Access</h4>
                            <p>Role-based access helps protect important employee information.</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>


    {{-- CTA --}}
    <section class="ab-cta-sec">
        <div class="ab-cta">
            <div>
                <span class="ab-label">Get Started</span>
                <h2>Ready to Simplify Your HR Operations?</h2>
                <p>Discover how AttenZ can help your organization manage employees more effectively.</p>
            </div>

            <a href="{{ route('landing.request-demo') }}" class="ab-btn">
                Request a Demo <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </section>

@endsection