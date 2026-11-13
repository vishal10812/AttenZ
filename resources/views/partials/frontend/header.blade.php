{{-- resources/views/partials/frontend/header.blade.php --}}

<style>
    header.az-header {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        width: 100%;
        padding: 15px 5%;
        background: rgba(8, 15, 32, .88);
        border-bottom: 1px solid rgba(148, 163, 184, .14);
        backdrop-filter: blur(18px) saturate(160%);
        -webkit-backdrop-filter: blur(18px) saturate(160%);
        transition: padding .25s ease, background .25s ease, box-shadow .25s ease;
    }

    header.az-header.is-scrolled {
        padding-top: 9px;
        padding-bottom: 9px;
        background: rgba(8, 15, 32, .97);
        box-shadow: 0 12px 32px rgba(2, 6, 23, .3);
    }

    .az-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        max-width: 1440px;
        margin: 0 auto;
    }

    /* Logo */
   .az-brand {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    /*width: 164px;*/
    /*height: 78px;*/
    padding: 0px 0px;
    overflow: hidden;
    border: 1px solid rgba(125, 211, 252, .45);
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 5px 18px rgba(2, 6, 23, .22),
                0 0 18px rgba(56, 189, 248, .1);
    text-decoration: none;
    transition: transform .2s ease, box-shadow .2s ease;
}

.az-brand:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 22px rgba(2, 6, 23, .28),
                0 0 22px rgba(56, 189, 248, .16);
}

.az-brand img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
}

    .az-brand-mark {
        position: relative;
        display: grid;
        place-items: center;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        overflow: hidden;
        border: 1px solid rgba(125, 211, 252, .45);
        border-radius: 14px;
        background: linear-gradient(145deg, rgba(56, 189, 248, .22), rgba(99, 102, 241, .24));
        box-shadow: 0 0 24px rgba(56, 189, 248, .14),
                    inset 0 1px rgba(255, 255, 255, .15);
    }

    .az-brand-mark img {
        display: block;
        width: 100%;
        height: 100%;
        padding: 5px;
        object-fit: contain;
    }

    .az-brand-fallback {
        display: none;
        color: #fff;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .az-brand-name {
        display: flex;
        flex-direction: column;
        gap: 5px;
        line-height: 1;
    }

    .az-brand-name strong {
        color: #f8fafc;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: 1.7px;
    }

    .az-brand-name small {
        color: #7dd3fc;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.8px;
    }

    /* Desktop navigation */
    .az-links {
        display: flex;
        align-items: center;
        gap: 3px;
        padding: 5px;
        /*border: 1px solid rgba(255, 255, 255, .08);*/
        /*border-radius: 50px;*/
        /*background: rgba(255, 255, 255, .045);*/
    }

    .az-links a {
        position: relative;
        padding: 9px 13px;
        border-radius: 5px;
        color: #cbd5e1;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
        transition: color .2s ease, background .2s ease, box-shadow .2s ease;
    }

    .az-links a:hover {
        color: #fff;
        background: rgba(255, 255, 255, .08);
    }

    .az-links a.active {
        color: #fff;
        font-weight: 650;
        background: linear-gradient(135deg, rgba(56, 189, 248, .24), rgba(99, 102, 241, .3));
        box-shadow: inset 0 0 0 1px rgba(125, 211, 252, .25);
    }

    /* Header actions */
    .az-actions {
        display: flex;
        align-items: center;
        flex: 0 0 auto;
        gap: 10px;
    }

    .az-btn-login,
    .az-btn-start {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
        transition: transform .2s ease, background .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .az-btn-login {
        padding: 10px 16px;
        border: 1px solid rgba(255, 255, 255, .2);
        color: #e2e8f0;
        background: rgba(255, 255, 255, .025);
    }

    .az-btn-login:hover {
        border-color: rgba(255, 255, 255, .38);
        color: #fff;
        background: rgba(255, 255, 255, .09);
    }

    .az-btn-start {
        padding: 11px 17px;
        color: #fff;
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        box-shadow: 0 8px 24px rgba(56, 189, 248, .2);
    }

    .az-btn-start:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(99, 102, 241, .34);
    }

    .az-btn-start i {
        font-size: 11px;
        transition: transform .2s ease;
    }

    .az-btn-start:hover i {
        transform: translateX(3px);
    }

    /* Mobile menu button */
    .az-toggle {
        display: none;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 12px;
        color: #fff;
        background: rgba(255, 255, 255, .06);
        font-size: 17px;
        cursor: pointer;
    }

    /* Mobile menu */
    .az-mobile {
        display: none;
        max-width: 1440px;
        max-height: 0;
        margin: 0 auto;
        overflow: hidden;
        transition: max-height .3s ease, margin .3s ease;
    }

    .az-mobile.open {
        max-height: 560px;
        margin-top: 13px;
    }

    .az-mobile-inner {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 12px;
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: 16px;
        background: rgba(15, 23, 42, .98);
        box-shadow: 0 16px 36px rgba(2, 6, 23, .22);
    }

    .az-mobile-inner a.az-m-link {
        padding: 12px 14px;
        border-radius: 10px;
        color: #cbd5e1;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: color .2s ease, background .2s ease;
    }

    .az-mobile-inner a.az-m-link:hover,
    .az-mobile-inner a.az-m-link.active {
        color: #fff;
        background: rgba(99, 102, 241, .24);
    }

    .az-m-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 9px;
        margin-top: 8px;
    }

    .az-m-actions a {
        padding-right: 10px;
        padding-left: 10px;
    }

    @media (max-width: 1180px) {
        .az-links a {
            padding-right: 10px;
            padding-left: 10px;
            font-size: 12px;
        }

        /*.az-brand {*/
        /*    min-width: 155px;*/
        /*}*/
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
            padding: 11px 5%;
        }

        header.az-header.is-scrolled {
            padding-top: 7px;
            padding-bottom: 7px;
        }

        .az-brand {
            min-width: 0;
            gap: 9px;
        }

        .az-brand-mark {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
            border-radius: 12px;
        }

        .az-brand-name strong {
            font-size: 15px;
        }

        .az-brand-name small {
            font-size: 8px;
            letter-spacing: 1.5px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .az-header *,
        .az-header *::before,
        .az-header *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<header class="az-header" id="azHeader">
    <div class="az-bar">

        {{-- LOGO --}}
        <a href="{{ route('landing.home') }}" class="az-brand" aria-label="Attenz home">
            <span class="az-brand-mark">
                <img src="{{ asset('assets/images/attenz-logo.png') }}"
                    alt="Attenz"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                >
                <span class="az-brand-fallback" aria-hidden="true">A</span>
            </span>

           
        </a>

        {{-- DESKTOP NAVIGATION --}}
        <nav class="az-links" aria-label="Main navigation">
            <a href="{{ route('landing.home') }}"
               class="{{ request()->routeIs('landing.home') ? 'active' : '' }}">Home</a>

            <a href="{{ route('landing.blogs') }}"
               class="{{ request()->routeIs('landing.blogs*') ? 'active' : '' }}">Blogs</a>

            <a href="{{ route('landing.features') }}"
               class="{{ request()->routeIs('landing.features') ? 'active' : '' }}">Features</a>

            <a href="{{ route('landing.about') }}"
               class="{{ request()->routeIs('landing.about') ? 'active' : '' }}">About Us</a>

            <a href="{{ route('landing.contact') }}"
               class="{{ request()->routeIs('landing.contact') ? 'active' : '' }}">Contact Us</a>

            <a href="{{ route('landing.request-demo') }}"
               class="{{ request()->routeIs('landing.request-demo') ? 'active' : '' }}">Request Demo</a>
        </nav>

        {{-- DESKTOP ACTIONS --}}
        <div class="az-actions">
            <a href="{{ route('login', ['customer_code' => 'uni']) }}" class="az-btn-login">
                <i class="fa-regular fa-user" aria-hidden="true"></i>
                <span>Login</span>
            </a>

            <a href="{{ route('landing.request-demo') }}" class="az-btn-start">
                <span>Get Started</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        {{-- MOBILE MENU BUTTON --}}
        <button
            class="az-toggle"
            id="azToggle"
            type="button"
            aria-label="Open menu"
            aria-expanded="false"
            aria-controls="azMobile"
        >
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
    </div>

    {{-- MOBILE MENU --}}
    <div class="az-mobile" id="azMobile">
        <div class="az-mobile-inner">
            <a class="az-m-link {{ request()->routeIs('landing.home') ? 'active' : '' }}"
               href="{{ route('landing.home') }}">Home</a>

            <a class="az-m-link {{ request()->routeIs('landing.blogs*') ? 'active' : '' }}"
               href="{{ route('landing.blogs') }}">Blogs</a>

            <a class="az-m-link {{ request()->routeIs('landing.features') ? 'active' : '' }}"
               href="{{ route('landing.features') }}">Features</a>

            <a class="az-m-link {{ request()->routeIs('landing.about') ? 'active' : '' }}"
               href="{{ route('landing.about') }}">About Us</a>

            <a class="az-m-link {{ request()->routeIs('landing.contact') ? 'active' : '' }}"
               href="{{ route('landing.contact') }}">Contact Us</a>

            <a class="az-m-link {{ request()->routeIs('landing.request-demo') ? 'active' : '' }}"
               href="{{ route('landing.request-demo') }}">Request Demo</a>

            <div class="az-m-actions">
                <a href="{{ route('login', ['customer_code' => 'uni']) }}" class="az-btn-login">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                    <span>Login</span>
                </a>

                <a href="{{ route('landing.request-demo') }}" class="az-btn-start">
                    <span>Get Started</span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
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

        if (!header || !toggle || !panel) {
            return;
        }

        function onScroll() {
            header.classList.toggle('is-scrolled', window.scrollY > 20);
        }

        function closeMenu() {
            panel.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Open menu');
            toggle.innerHTML = '<i class="fa-solid fa-bars" aria-hidden="true"></i>';
        }

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        toggle.addEventListener('click', function () {
            var isOpen = panel.classList.toggle('open');

            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            toggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
            toggle.innerHTML = isOpen
                ? '<i class="fa-solid fa-xmark" aria-hidden="true"></i>'
                : '<i class="fa-solid fa-bars" aria-hidden="true"></i>';
        });

        panel.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1000) {
                closeMenu();
            }
        });
    })();
</script>