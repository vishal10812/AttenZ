@extends('layouts.frontend.app')

@section('title', 'AttenZ - Blogs')

@section('content')

    <style>
        /* Sab classes `bl-` prefix ke saath hain taaki layout ke global `.card` etc. se na takraye.
           Bootstrap CSS par depend nahi karta. */

        /* HERO */
        .bl-hero {
            position: relative;
            overflow: hidden;
            padding: 100px 6% 120px;
            text-align: center;
            color: #fff;
            background:
                radial-gradient(circle at 15% 20%, rgba(56, 189, 248, .18), transparent 28%),
                radial-gradient(circle at 85% 30%, rgba(99, 102, 241, .22), transparent 30%),
                linear-gradient(135deg, #020617 0%, #0f172a 50%, #172554 100%);
        }

        .bl-hero::before {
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

        .bl-hero-inner {
            position: relative;
            z-index: 2;
            max-width: 760px;
            margin: auto;
        }

        .bl-badge {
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

        .bl-hero h1 {
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1.1;
            margin-bottom: 18px;
        }

        .bl-hero h1 span {
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .bl-hero p {
            color: #cbd5e1;
            font-size: 18px;
            line-height: 1.7;
            max-width: 580px;
            margin: auto;
        }

        /* LIST */
        .bl-section {
            background: #f8fafc;
            padding: 0 6% 100px;
        }

        .bl-grid {
            max-width: 1200px;
            margin: -60px auto 0;
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .bl-card {
            display: flex;
            flex-direction: column;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
            transition: .3s;
        }

        .bl-card:hover {
            transform: translateY(-8px);
            border-color: #bfdbfe;
            box-shadow: 0 22px 45px rgba(15, 23, 42, .12);
        }

        .bl-thumb {
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 46px;
            color: rgba(255, 255, 255, .95);
            position: relative;
            overflow: hidden;
        }

        .bl-thumb::after {
            content: "";
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            top: -60px;
            right: -50px;
        }

        .bl-thumb.t1 { background: linear-gradient(135deg, #38bdf8, #6366f1); }
        .bl-thumb.t2 { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
        .bl-thumb.t3 { background: linear-gradient(135deg, #0ea5e9, #14b8a6); }

        .bl-body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 26px;
        }

        .bl-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
            font-size: 12px;
            color: #64748b;
        }

        .bl-tag {
            padding: 4px 11px;
            border-radius: 50px;
            background: #eff6ff;
            color: #2563eb;
            font-weight: 700;
        }

        .bl-body h3 {
            font-size: 19px;
            line-height: 1.35;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .bl-body p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .bl-link {
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            align-self: flex-start;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            padding: 11px 20px;
            border-radius: 50px;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            box-shadow: 0 8px 22px rgba(56, 189, 248, .22);
            transition: .25s;
        }

        .bl-link i {
            font-size: 12px;
            transition: transform .25s;
        }

        .bl-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(99, 102, 241, .35);
        }

        .bl-link:hover i {
            transform: translateX(4px);
        }

        .bl-link.soon {
            background: #f1f5f9;
            color: #64748b;
            box-shadow: none;
            cursor: default;
        }

        .bl-link.soon:hover {
            transform: none;
        }

        /* CTA */
        .bl-cta {
            max-width: 1200px;
            margin: 70px auto 0;
            padding: 50px 40px;
            text-align: center;
            border-radius: 24px;
            color: #fff;
            background:
                radial-gradient(circle at 80% 20%, rgba(99, 102, 241, .25), transparent 30%),
                linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .bl-cta h2 {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 12px;
        }

        .bl-cta p {
            color: #cbd5e1;
            max-width: 560px;
            margin: 0 auto 26px;
            line-height: 1.7;
        }

        .bl-cta a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #fff;
            font-weight: 700;
            padding: 14px 26px;
            border-radius: 50px;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            box-shadow: 0 12px 30px rgba(56, 189, 248, .25);
            transition: .25s;
        }

        .bl-cta a:hover {
            transform: translateY(-3px);
        }

        @media (max-width: 950px) {
            .bl-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 620px) {
            .bl-hero { padding: 125px 5% 100px; }
            .bl-section { padding: 0 5% 70px; }
            .bl-grid { grid-template-columns: 1fr; }
            .bl-cta { padding: 40px 22px; }
            .bl-cta h2 { font-size: 26px; }
        }
    </style>

    {{-- HERO --}}
    <section class="bl-hero">
        <div class="bl-hero-inner">
            <div class="bl-badge">
                <i class="fa-solid fa-pen-nib"></i> Insights &amp; Guides
            </div>
            <h1>AttenZ <span>Blogs</span></h1>
            <p>Insights and information about HR and employee management.</p>
        </div>
    </section>

    {{-- BLOG LIST --}}
    <section class="bl-section">

        <div class="bl-grid">

            <article class="bl-card">
                <div class="bl-thumb t1"><i class="fa-solid fa-user-clock"></i></div>
                <div class="bl-body">
                    <div class="bl-meta">
                        <span class="bl-tag">Attendance</span>
                        <span><i class="fa-regular fa-clock"></i> 5 min read</span>
                    </div>
                    <h3>Employee Attendance Management System</h3>
                    <p>
                        Managing employee attendance may sound like a simple administrative task, but for a growing
                        organization, it can quickly become complicated.
                    </p>
                    <a href="{{ route('landing.blog.employee-attendance') }}" class="bl-link">
                        Read More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>

            <article class="bl-card">
                <div class="bl-thumb t2"><i class="fa-solid fa-chart-line"></i></div>
                <div class="bl-body">
                    <div class="bl-meta">
                        <span class="bl-tag">Performance</span>
                        <span><i class="fa-regular fa-clock"></i> Coming soon</span>
                    </div>
                    <h3>Performance Management</h3>
                    <p>Improve employee performance with structured KPIs and appraisals.</p>
                    {{-- Blog ready hone par href="#" ko route se badal dena aur class se `soon` hata dena --}}
                    <a href="#" class="bl-link soon">
                        Coming Soon <i class="fa-regular fa-hourglass-half"></i>
                    </a>
                </div>
            </article>

            <article class="bl-card">
                <div class="bl-thumb t3"><i class="fa-solid fa-diagram-project"></i></div>
                <div class="bl-body">
                    <div class="bl-meta">
                        <span class="bl-tag">HR Process</span>
                        <span><i class="fa-regular fa-clock"></i> Coming soon</span>
                    </div>
                    <h3>Better HR Processes</h3>
                    <p>Discover ways technology can simplify everyday HR operations.</p>
                    <a href="#" class="bl-link soon">
                        Coming Soon <i class="fa-regular fa-hourglass-half"></i>
                    </a>
                </div>
            </article>

        </div>

        {{-- CTA --}}
        <div class="bl-cta">
            <h2>Simplify attendance &amp; payroll with AttenZ</h2>
            <p>Geo-fencing, automated punch in/out and payroll-ready reports. See it in action with a free demo.</p>
            <a href="{{ route('landing.request-demo') }}">
                Book a Free Demo <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </section>

@endsection