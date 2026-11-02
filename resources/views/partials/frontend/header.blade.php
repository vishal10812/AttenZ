{{-- resources/views/partials/frontend/header.blade.php --}}

<style>
    /* Layout ke global `header`, `nav`, `.login-btn` rules ko override karne ke liye
       sab classes `az-` prefix ke saath hain */
    header.az-header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        padding: 16px 6%;
        background: rgba(15, 23, 42, .78);
        backdrop-filter: blur(18px) saturate(160%);
        -webkit-backdrop-filter: blur(18px) saturate(160%);
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        transition: padding .3s ease, background .3s ease, box-shadow .3s ease;
    }

    header.az-header.is-scrolled {
        padding: 9px 6%;
        background: rgba(15, 23, 42, .96);
        box-shadow: 0 10px 30px rgba(2, 6, 23, .35);
    }

    .az-bar {
        max-width: 1400px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    /* Links */
    .az-links {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 5px;
        border-radius: 50px;
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .07);
    }

    .az-links a {
        position: relative;
        color: #cbd5e1;
        text-decoration: none;
        padding: 9px 16px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 500;
        transition: color .25s, background .25s;
    }

    .az-links a:hover {
        color: #fff;
        background: rgba(255, 255, 255, .08);
    }

    .az-links a.active {
        color: #fff;
        font-weight: 600;
        background: linear-gradient(135deg, rgba(56, 189, 248, .25), rgba(99, 102, 241, .35));
        box-shadow: inset 0 0 0 1px rgba(125, 211, 252, .28);
    }

    /* Actions */
    .az-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .az-btn-login {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: #e2e8f0;
        padding: 10px 20px;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        transition: .25s;
    }

    .az-btn-login:hover {
        color: #fff;
        background: rgba(255, 255, 255, .1);
        border-color: rgba(255, 255, 255, .35);
    }

    .az-btn-start {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: #fff;
        padding: 11px 22px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 700;
        background: linear-gradient(135deg, #38bdf8, #6366f1);
        box-shadow: 0 8px 25px rgba(56, 189, 248, .25);
        transition: .25s;
    }

    .az-btn-start i {
        font-size: 12px;
        transition: transform .25s;
    }

    .az-btn-start:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(99, 102, 241, .4);
    }

    .az-btn-start:hover i {
        transform: translateX(3px);
    }

    /* Hamburger */
    .az-toggle {
        display: none;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, .18);
        background: rgba(255, 255, 255, .06);
        color: #fff;
        font-size: 18px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
    }

    /* Mobile panel */
    .az-mobile {
        display: none;
        max-width: 1400px;
        margin: 0 auto;
        overflow: hidden;
        max-height: 0;
        transition: max-height .35s ease, margin .35s ease;
    }

    .az-mobile.open {
        max-height: 520px;
        margin-top: 14px;
    }

    .az-mobile-inner {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 12px;
        border-radius: 16px;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .1);
    }

    .az-mobile-inner a.az-m-link {
        color: #cbd5e1;
        text-decoration: none;
        padding: 12px 14px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 500;
    }

    .az-mobile-inner a.az-m-link:hover,
    .az-mobile-inner a.az-m-link.active {
        color: #fff;
        background: rgba(99, 102, 241, .28);
    }

    .az-m-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 8px;
    }

    .az-m-actions a {
        justify-content: center;
    }

    @media (max-width: 1000px) {

        .az-links,
        .az-actions {
            display: none;
        }

        .az-toggle {
            display: inline-flex;
        }

        .az-mobile {
            display: block;
        }
    }

    @media (max-width: 600px) {
        header.az-header {
            padding: 12px 5%;
        }

        header.az-header.is-scrolled {
            padding: 8px 5%;
        }
    }
</style>

<header class="az-header" id="azHeader">

    <div class="az-bar">

        {{-- LOGO --}}
        <a href="{{ route('landing.home') }}" class="logo" aria-label="Attenz home">
            <span class="logo-badge">
                <img src="{{ asset('assets/images/attenz_transparent.png') }}" alt="ATTENZ" class="logo-img">
            </span>
        </a>

        {{-- DESKTOP NAV --}}
        <div class="az-links" role="navigation" aria-label="Main">
            <a href="{{ route('landing.home') }}" class="{{ request()->routeIs('landing.home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('landing.blogs') }}" class="{{ request()->routeIs('landing.blogs*') ? 'active' : '' }}">Blogs</a>
            <a href="{{ route('landing.features') }}" class="{{ request()->routeIs('landing.features') ? 'active' : '' }}">Features</a>
            <a href="{{ route('landing.about') }}" class="{{ request()->routeIs('landing.about') ? 'active' : '' }}">About Us</a>
            <a href="{{ route('landing.contact') }}" class="{{ request()->routeIs('landing.contact') ? 'active' : '' }}">Contact Us</a>
            <a href="{{ route('landing.request-demo') }}" class="{{ request()->routeIs('landing.request-demo') ? 'active' : '' }}">Request Demo</a>
        </div>

        {{-- ACTIONS --}}
        <div class="az-actions">
            {{-- route('login') ko customer_code chahiye --}}
            <a href="{{ route('login', ['customer_code' => 'uni']) }}" class="az-btn-login">
                <i class="fa-regular fa-user"></i> Login
            </a>
            <a href="{{ route('landing.request-demo') }}" class="az-btn-start">
                Get Started <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        {{-- HAMBURGER --}}
        <button class="az-toggle" id="azToggle" type="button" aria-label="Menu" aria-expanded="false"
            aria-controls="azMobile">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    {{-- MOBILE MENU --}}
    <div class="az-mobile" id="azMobile">
        <div class="az-mobile-inner">
            <a class="az-m-link {{ request()->routeIs('landing.home') ? 'active' : '' }}" href="{{ route('landing.home') }}">Home</a>
            <a class="az-m-link {{ request()->routeIs('landing.blogs*') ? 'active' : '' }}" href="{{ route('landing.blogs') }}">Blogs</a>
            <a class="az-m-link {{ request()->routeIs('landing.features') ? 'active' : '' }}" href="{{ route('landing.features') }}">Features</a>
            <a class="az-m-link {{ request()->routeIs('landing.about') ? 'active' : '' }}" href="{{ route('landing.about') }}">About Us</a>
            <a class="az-m-link {{ request()->routeIs('landing.contact') ? 'active' : '' }}" href="{{ route('landing.contact') }}">Contact Us</a>
            <a class="az-m-link {{ request()->routeIs('landing.request-demo') ? 'active' : '' }}" href="{{ route('landing.request-demo') }}">Request Demo</a>

            <div class="az-m-actions">
                <a href="{{ route('login', ['customer_code' => 'uni']) }}" class="az-btn-login">
                    <i class="fa-regular fa-user"></i> Login
                </a>
                <a href="{{ route('landing.request-demo') }}" class="az-btn-start">
                    Get Started <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    (function () {
        var header = document.getElementById('azHeader');
        var toggle = document.getElementById('azToggle');
        var panel = document.getElementById('azMobile');

        function onScroll() {
            header.classList.toggle('is-scrolled', window.scrollY > 20);
        }
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        toggle.addEventListener('click', function () {
            var open = panel.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.innerHTML = open
                ? '<i class="fa-solid fa-xmark"></i>'
                : '<i class="fa-solid fa-bars"></i>';
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1000) {
                panel.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
            }
        });
    })();
</script>