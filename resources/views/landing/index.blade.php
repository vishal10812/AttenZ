@extends('layouts.frontend.app')

@section('title', 'AttenZ - Home')

@section('content')

     <!-- HERO -->

        <section class="hero" id="home">

            <div class="hero-container">

                <div class="hero-content">

                    <div class="hero-badge">
                        <i class="fa-solid fa-circle-check"></i>
                        Smart HR Management Platform
                    </div>

                    <h1>
                        Manage Your
                        <span>Workforce Smarter.</span>
                    </h1>

                    <p class="hero-description">
                        Attenz brings employee management, attendance,
                        timesheets, leave, expenses, assets and workforce
                        operations together in one powerful HRMS platform.
                    </p>

                    <div class="hero-buttons">

                        <a href="{{ route('login', ['customer_code' => 'uni']) }}" class="primary-btn">
                            Start Managing
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="#modules" class="secondary-btn">
                            <i class="fa-solid fa-play"></i>
                            Explore Platform
                        </a>

                    </div>

                </div>


                <!-- Dashboard Preview -->

                <div class="dashboard-wrapper">

                    <div class="dashboard-card">

                        <div class="dashboard-inner">

                            <div class="dashboard-top">
                                <div class="dash-brand">ATTENZ HRMS</div>
                                <div class="dash-user"><i class="fa-solid fa-user"></i></div>
                            </div>

                            <div class="dashboard-body">

                                <div class="welcome-box">
                                    <h4>Good Morning, Admin 👋</h4>
                                    <p>Here's what's happening with your workforce today.</p>
                                </div>

                                <div class="mini-stats">

                                    <div class="mini-stat">
                                        <i class="fa-solid fa-users"></i>
                                        <h5>524</h5>
                                        <span>Total Employees</span>
                                    </div>

                                    <div class="mini-stat">
                                        <i class="fa-solid fa-user-check"></i>
                                        <h5>486</h5>
                                        <span>Present Today</span>
                                    </div>

                                    <div class="mini-stat">
                                        <i class="fa-solid fa-clock"></i>
                                        <h5>92%</h5>
                                        <span>Attendance</span>
                                    </div>

                                </div>

                                <div class="chart-box">
                                    <div class="chart-title">Weekly Attendance</div>

                                    <div class="bars">
                                        <div class="bar"></div>
                                        <div class="bar"></div>
                                        <div class="bar"></div>
                                        <div class="bar"></div>
                                        <div class="bar"></div>
                                        <div class="bar"></div>
                                        <div class="bar"></div>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="floating-card floating-one">
                        <div class="floating-icon">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                        Attendance
                        <br>
                        92% Today
                    </div>


                    <div class="floating-card floating-two">
                        <div class="floating-icon">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        Workforce
                        <br>
                        Analytics
                    </div>

                </div>

            </div>

        </section>


        <!-- TRUST -->

        <section class="trust">

            <div class="trust-content">

                <span>
                    <strong>One Platform.</strong>
                    Complete Workforce Management.
                </span>

                <span>
                    <i class="fa-solid fa-shield-halved"></i>
                    Secure
                </span>

                <span>
                    <i class="fa-solid fa-bolt"></i>
                    Fast
                </span>

                <span>
                    <i class="fa-solid fa-chart-line"></i>
                    Data Driven
                </span>

                <span>
                    <i class="fa-solid fa-mobile-screen"></i>
                    Mobile Ready
                </span>

            </div>

        </section>


        <!-- MODULES -->

        <section class="modules" id="modules">

            <div class="section-header">

                <div class="section-label">Powerful Modules</div>

                <h2>Everything Your HR Team Needs</h2>

                <p>
                    From employee records to attendance, expenses and
                    workforce operations, Attenz gives you everything
                    required to run your organization efficiently.
                </p>

            </div>


            <div class="card-grid">

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <h3>Employee Data</h3>
                    <p>
                        Manage employee profiles, departments, roles and workforce information.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h3>Timesheet</h3>
                    <p>
                        Track working hours, productivity and employee time efficiently.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-laptop"></i>
                    </div>
                    <h3>Asset Management</h3>
                    <p>
                        Assign, track and manage company assets throughout their lifecycle.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-fingerprint"></i>
                    </div>
                    <h3>Punch In / Out</h3>
                    <p>
                        Record employee attendance with accurate punch-in and punch-out tracking.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <h3>Call Review</h3>
                    <p>
                        Review employee calls and analyze communication performance.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-mobile-screen"></i>
                    </div>
                    <h3>MDM</h3>
                    <p>
                        Manage organizational devices and maintain complete device visibility.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h3>Attendance</h3>
                    <p>
                        Monitor attendance, late arrivals, early exits and employee presence.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-plane-departure"></i>
                    </div>
                    <h3>Leave Management</h3>
                    <p>
                        Manage leave requests, approvals, balances and employee time off.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-house-laptop"></i>
                    </div>
                    <h3>Work From Home</h3>
                    <p>
                        Manage remote work requests and monitor distributed teams.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <h3>On Duty</h3>
                    <p>
                        Track employees working outside the office and manage duty requests.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>
                    <h3>Expense Management</h3>
                    <p>
                        Submit, review and approve employee expenses with complete visibility.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <h3>Accounts</h3>
                    <p>
                        Connect workforce operations with organized financial management.
                    </p>
                </div>

            </div>

        </section>


        <!-- STATS -->

        <section class="stats">

            <div class="stats-grid">

                <div class="stat-box">
                    <i class="fa-solid fa-users"></i>
                    <h3>500+</h3>
                    <p>Employees Managed</p>
                </div>

                <div class="stat-box">
                    <i class="fa-solid fa-calendar-check"></i>
                    <h3>99%</h3>
                    <p>Attendance Accuracy</p>
                </div>

                <div class="stat-box">
                    <i class="fa-solid fa-chart-line"></i>
                    <h3>24/7</h3>
                    <p>Workforce Visibility</p>
                </div>

                <div class="stat-box">
                    <i class="fa-solid fa-shield-halved"></i>
                    <h3>100%</h3>
                    <p>Centralized Control</p>
                </div>

            </div>

        </section>


        <!-- CTA -->

        <section class="cta" id="features">

            <div class="cta-box">

                <h2>Ready to Simplify HR?</h2>

                <p>
                    Bring your employee operations, attendance,
                    leave, expenses, assets and workforce management
                    into one powerful platform.
                </p>

                <a href="#" class="primary-btn">
                    Get Started With Attenz
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </section>


    <!-- FREQUENTLY ASKED QUESTIONS -->
    <section class="attenz-faq-section" id="faq">
        <div class="attenz-faq-container">

            <div class="attenz-faq-heading">
                <span class="attenz-faq-label">HELP CENTER</span>
                <h2>Frequently Asked Questions</h2>
                <p>
                    Everything you need to know about AttenZ and how it helps
                    simplify employee attendance and workforce management.
                </p>
            </div>

            <div class="attenz-faq-layout">

                <!-- LEFT: QUESTIONS -->
                <div class="attenz-faq-questions" role="tablist" aria-label="Frequently asked questions">
                    <button type="button" class="attenz-faq-question active"
                        data-faq="0" role="tab" aria-selected="true">
                        <span class="attenz-faq-number">01</span>
                        <span>What is AttenZ?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <button type="button" class="attenz-faq-question"
                        data-faq="1" role="tab" aria-selected="false">
                        <span class="attenz-faq-number">02</span>
                        <span>Who can use AttenZ?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <button type="button" class="attenz-faq-question"
                        data-faq="2" role="tab" aria-selected="false">
                        <span class="attenz-faq-number">03</span>
                        <span>Can employees mark attendance using AttenZ?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <button type="button" class="attenz-faq-question"
                        data-faq="3" role="tab" aria-selected="false">
                        <span class="attenz-faq-number">04</span>
                        <span>Does AttenZ support geo-fencing?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <button type="button" class="attenz-faq-question"
                        data-faq="4" role="tab" aria-selected="false">
                        <span class="attenz-faq-number">05</span>
                        <span>Does AttenZ have face recognition?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <button type="button" class="attenz-faq-question"
                        data-faq="5" role="tab" aria-selected="false">
                        <span class="attenz-faq-number">06</span>
                        <span>Can I manage employee leave through AttenZ?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <button type="button" class="attenz-faq-question"
                        data-faq="6" role="tab" aria-selected="false">
                        <span class="attenz-faq-number">07</span>
                        <span>Does AttenZ include payroll management?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <button type="button" class="attenz-faq-question"
                        data-faq="7" role="tab" aria-selected="false">
                        <span class="attenz-faq-number">08</span>
                        <span>Can AttenZ send email notifications?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <button type="button" class="attenz-faq-question"
                        data-faq="8" role="tab" aria-selected="false">
                        <span class="attenz-faq-number">09</span>
                        <span>How can I get an AttenZ demo?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>

                <!-- RIGHT: ANSWERS -->
                <div class="attenz-faq-answer-box" aria-live="polite">
                    <div class="attenz-faq-answer-content">
                        <div class="attenz-faq-answer-icon">
                            <i class="fa-solid fa-circle-question"></i>
                        </div>

                        <span class="attenz-faq-answer-label">FREQUENTLY ASKED QUESTION</span>
                        <h3 id="attenzFaqTitle">What is AttenZ?</h3>

                        <p id="attenzFaqAnswer">
                            AttenZ is an employee attendance and workforce management solution designed to help businesses manage attendance digitally. It offers features such as punch-in/punch-out, geo-fencing, face recognition, attendance history, leave management, working-hours tracking, payroll, and email notifications.
                        </p>

                        <div class="attenz-faq-answer-footer">
                            <i class="fa-solid fa-check-circle"></i>
                            <span>Here to help you manage your workforce smarter.</span>
                        </div>

                        <div class="attenz-faq-navigation">
                            <button type="button" id="attenzFaqPrev" aria-label="Previous question" disabled>
                                <i class="fa-solid fa-arrow-left"></i>
                                Previous
                            </button>

                            <span id="attenzFaqCount">01 / 09</span>

                            <button type="button" id="attenzFaqNext">
                                Next
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- BOTTOM CTA -->
            <div class="attenz-faq-cta">
                <div>
                    <h3>Still Have Questions?</h3>
                    <p>
                        We're happy to help you understand how AttenZ fits your
                        organization's employee management process.
                    </p>
                </div>

                <a href="mailto:sales@attenz.in" class="attenz-faq-cta-btn">
                    Book Your Demo
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </section>

    <style>
        .attenz-faq-section {
            padding: 40px 20px;
            background: #f7f9fc;
            font-family: inherit;
        }

        .attenz-faq-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .attenz-faq-heading {
            max-width: 700px;
            margin: 0 auto 48px;
            text-align: center;
        }

        .attenz-faq-label {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 15px;
            border-radius: 30px;
            background: #e8efff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .attenz-faq-heading h2 {
            margin: 0 0 15px;
            color: #13213c;
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 800;
            line-height: 1.2;
        }

        .attenz-faq-heading p {
            margin: 0;
            color: #667085;
            font-size: 16px;
            line-height: 1.8;
        }

        .attenz-faq-layout {
            display: grid;
            grid-template-columns: .92fr 1.08fr;
            align-items: stretch;
            gap: 28px;
        }

        .attenz-faq-questions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .attenz-faq-question {
            display: grid;
            grid-template-columns: 35px minmax(0, 1fr) 20px;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 17px 18px;
            border: 1px solid #e5eaf2;
            border-radius: 12px;
            background: #fff;
            color: #26344d;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.5;
            text-align: left;
            cursor: pointer;
            transition: all .25s ease;
        }

        .attenz-faq-question:hover {
            border-color: #8caeff;
            background: #fafdff;
        }

        .attenz-faq-question.active {
            border-color: #2458d3;
            background: #2458d3;
            color: #fff;
            box-shadow: 0 8px 22px rgba(36, 88, 211, .16);
        }

        .attenz-faq-number {
            color: #7a8aa5;
            font-size: 12px;
            font-weight: 800;
        }

        .attenz-faq-question.active .attenz-faq-number {
            color: #dce7ff;
        }

        .attenz-faq-question > i {
            opacity: 0;
            transform: translateX(-5px);
            font-size: 13px;
            transition: all .25s ease;
        }

        .attenz-faq-question:hover > i,
        .attenz-faq-question.active > i {
            opacity: 1;
            transform: translateX(0);
        }

        .attenz-faq-answer-box {
            min-width: 0;
            min-height: 100%;
            padding: 38px;
            border: 1px solid #e5eaf2;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 12px 40px rgba(23, 43, 77, .04);
        }

        .attenz-faq-answer-content {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-height: 100%;
        }

        .attenz-faq-answer-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin-bottom: 25px;
            border-radius: 16px;
            background: #edf2ff;
            color: #2458d3;
            font-size: 25px;
        }

        .attenz-faq-answer-label {
            margin-bottom: 13px;
            color: #2458d3;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .attenz-faq-answer-box h3 {
            margin: 0 0 18px;
            color: #152541;
            font-size: clamp(22px, 3vw, 30px);
            font-weight: 800;
            line-height: 1.35;
        }

        .attenz-faq-answer-box p {
            margin: 0;
            color: #65728a;
            font-size: 15px;
            line-height: 1.9;
        }

        .attenz-faq-answer-footer {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            box-sizing: border-box;
            width: 100%;
            margin-top: 28px;
            padding: 15px;
            border-radius: 10px;
            background: #f3f7ff;
            color: #425574;
            font-size: 13px;
            line-height: 1.6;
        }

        .attenz-faq-answer-footer i {
            margin-top: 3px;
            color: #2458d3;
        }

        .attenz-faq-navigation {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            margin-top: auto;
            padding-top: 23px;
            border-top: 1px solid #edf0f5;
        }

        .attenz-faq-navigation button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border: 1px solid #dce5f6;
            border-radius: 8px;
            background: #fff;
            color: #2458d3;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .attenz-faq-navigation button:hover:not(:disabled) {
            background: #2458d3;
            color: #fff;
        }

        .attenz-faq-navigation button:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        #attenzFaqCount {
            color: #748199;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .attenz-faq-cta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin-top: 35px;
            padding: 30px 35px;
            border-radius: 18px;
            background: #132b56;
            color: #fff;
        }

        .attenz-faq-cta h3 {
            margin: 0 0 8px;
            color: #fff;
            font-size: 23px;
            font-weight: 800;
        }

        .attenz-faq-cta p {
            margin: 0;
            color: #d1dbed;
            font-size: 14px;
            line-height: 1.7;
        }

        .attenz-faq-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            gap: 12px;
            padding: 14px 22px;
            border-radius: 9px;
            background: #fff;
            color: #173a79;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
            transition: .25s ease;
        }

        .attenz-faq-cta-btn:hover {
            transform: translateY(-2px);
            background: #e8efff;
            color: #173a79;
        }

        .attenz-faq-question:focus-visible,
        .attenz-faq-navigation button:focus-visible,
        .attenz-faq-cta-btn:focus-visible {
            outline: 3px solid #8caeff;
            outline-offset: 3px;
        }

        @media (max-width: 900px) {
            .attenz-faq-layout {
                grid-template-columns: 1fr;
            }

            .attenz-faq-questions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .attenz-faq-answer-box {
                min-height: 350px;
            }
        }

        @media (max-width: 576px) {
            .attenz-faq-section {
                padding: 60px 15px;
            }

            .attenz-faq-heading {
                margin-bottom: 30px;
            }

            .attenz-faq-questions {
                grid-template-columns: 1fr;
            }

            .attenz-faq-question {
                padding: 14px;
            }

            .attenz-faq-answer-box {
                min-height: 0;
                padding: 24px 20px;
            }

            .attenz-faq-navigation {
                gap: 6px;
                margin-top: 28px;
            }

            .attenz-faq-navigation button {
                padding: 9px;
                font-size: 12px;
            }

            .attenz-faq-cta {
                flex-direction: column;
                align-items: flex-start;
                padding: 25px 22px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const questions = [
                {
                    title: 'What is AttenZ?',
                    answer: 'AttenZ is an employee attendance and workforce management solution designed to help businesses manage attendance digitally. It offers features such as punch-in/punch-out, geo-fencing, face recognition, attendance history, leave management, working-hours tracking, payroll, and email notifications.'
                },
                {
                    title: 'Who can use AttenZ?',
                    answer: 'AttenZ can be used by startups, small and medium-sized businesses, corporate organizations, and other teams looking for a more organized way to manage employee attendance and related HR activities.'
                },
                {
                    title: 'Can employees mark attendance using AttenZ?',
                    answer: 'Yes. AttenZ supports digital employee attendance through its punch-in and punch-out functionality. Depending on the organization’s configuration, additional verification features such as geo-fencing and face recognition may also be available.'
                },
                {
                    title: 'Does AttenZ support geo-fencing?',
                    answer: 'Yes. AttenZ includes a geo-fencing facility that can support location-based attendance verification for designated workplaces or other configured locations.'
                },
                {
                    title: 'Does AttenZ have face recognition?',
                    answer: 'Yes. AttenZ includes a face recognition facility that can support employee identity verification during attendance activities, where enabled and configured.'
                },
                {
                    title: 'Can I manage employee leave through AttenZ?',
                    answer: 'Yes. AttenZ includes a leave management facility that helps organizations manage supported employee leave activities digitally.'
                },
                {
                    title: 'Does AttenZ include payroll management?',
                    answer: 'Yes. Payroll is one of the features available in AttenZ. The exact payroll functions available may depend on the current product configuration.'
                },
                {
                    title: 'Can AttenZ send email notifications?',
                    answer: 'Yes. AttenZ includes an email notification facility to support communication around selected employee management activities. Available notification types depend on the system configuration.'
                },
                {
                    title: 'How can I get an AttenZ demo?',
                    answer: 'You can contact the AttenZ team to request a product demonstration and learn how the available features can fit your organization’s requirements. Email: sales@attenz.in. Phone: +91 8076363208 / +91 120 4007289.'
                }
            ];

            const questionButtons = document.querySelectorAll('.attenz-faq-question');
            const title = document.getElementById('attenzFaqTitle');
            const answer = document.getElementById('attenzFaqAnswer');
            const count = document.getElementById('attenzFaqCount');
            const prev = document.getElementById('attenzFaqPrev');
            const next = document.getElementById('attenzFaqNext');

            if (!questionButtons.length || !title || !answer || !count) {
                return;
            }

            let currentIndex = 0;

            function showFaq(index, moveToQuestion = false) {
                currentIndex = Math.max(0, Math.min(index, questions.length - 1));

                title.textContent = questions[currentIndex].title;
                answer.textContent = questions[currentIndex].answer;
                count.textContent =
                    String(currentIndex + 1).padStart(2, '0') + ' / ' +
                    String(questions.length).padStart(2, '0');

                questionButtons.forEach(function (button, i) {
                    const isActive = i === currentIndex;
                    button.classList.toggle('active', isActive);
                    button.setAttribute('aria-selected', String(isActive));
                    button.setAttribute('tabindex', isActive ? '0' : '-1');
                });

                if (prev) {
                    prev.disabled = currentIndex === 0;
                }

                if (next) {
                    next.disabled = currentIndex === questions.length - 1;
                }

                if (moveToQuestion && questionButtons[currentIndex]) {
                    questionButtons[currentIndex].scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });
                }
            }

            questionButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    showFaq(Number(button.dataset.faq));
                });
            });

            if (prev) {
                prev.addEventListener('click', function () {
                    if (currentIndex > 0) {
                        showFaq(currentIndex - 1, true);
                    }
                });
            }

            if (next) {
                next.addEventListener('click', function () {
                    if (currentIndex < questions.length - 1) {
                        showFaq(currentIndex + 1, true);
                    }
                });
            }

            showFaq(0);
        });
    </script>

@endsection