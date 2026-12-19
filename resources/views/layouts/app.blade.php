<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Attenz')</title>

    <link rel="icon" type="image/png" href="{{ asset('storage/logo/attenz-logoo.png') }}">

    <!-- Google Fonts: Inter & Plus Jakarta Sans (Enterprise Standard) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- DataTables & Select2 -->
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet"
        href="{{ asset('assets/css/styles.css') }}?v={{ file_exists(public_path('assets/css/styles.css')) ? filemtime(public_path('assets/css/styles.css')) : time() }}">

    @stack('styles')

    <style>
        :root {
            --sidebar-width: 255px;
            --sidebar-collapsed-width: 72px;
            --sidebar-bg: #ffffff;
            --sidebar-border: #e2e8f0;
            --primary-blue: #2563eb;
            --primary-blue-hover: #1d4ed8;
            --primary-soft-bg: #eff6ff;
            --text-heading: #0f172a;
            --text-main: #1e293b;
            --text-muted: #334155;
            --arrow-color: #64748b;
            --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
            --sidebar-transition: width 0.22s var(--ease-smooth), transform 0.22s var(--ease-smooth), margin-left 0.22s var(--ease-smooth);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
            margin: 0;
            background-color: #f8fafc;
            color: var(--text-main);
            letter-spacing: -0.015em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .admin-layout-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* -------------------------------------------------------------
           OfficeMitr Sidebar Container
        ------------------------------------------------------------- */
        #sidebar.sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background:
                radial-gradient(ellipse 140% 18% at 50% 0%, rgba(14, 165, 233, 0.22) 0%, transparent 70%),
                radial-gradient(ellipse 140% 20% at 50% 100%, rgba(37, 99, 235, 0.28) 0%, transparent 72%),
                linear-gradient(180deg, #081226 0%, #0d1d3a 52%, #071022 100%);
            border-right: 1px solid rgba(96, 165, 250, 0.16);
            z-index: 1050;
            display: flex;
            flex-direction: column;
            transition: var(--sidebar-transition);
            box-shadow: 6px 0 28px rgba(7, 16, 34, 0.35);
            overflow-x: hidden;
            user-select: none;
        }

        /* Header (Exact OfficeMitr Placement & Controls) */
        #sidebar .sidebar-header {
            height: 82px;
            min-height: 82px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 44px 0 10px;
            gap: 8px;
            flex-wrap: nowrap;
            border-bottom: none;
            flex-shrink: 0;
            background: transparent;
            transition: padding 0.2s ease;
            overflow: visible;
        }

        #sidebar .sidebar-header .brand-link {
            display: flex;
            align-items: center;
            justify-content: center;
            align-self: stretch;
            flex: 1 1 auto;
            min-width: 0;
            height: 100%;
            margin: 0;
            padding: 0 !important;
            background: transparent !important;
            background-color: transparent !important;
            box-shadow: none !important;
            overflow: visible;
        }

        #sidebar .sidebar-header .brand-link:hover,
        #sidebar .sidebar-header .brand-link:focus,
        #sidebar .sidebar-header .brand-link:active {
            background: transparent !important;
            background-color: transparent !important;
            box-shadow: none !important;
        }

        #sidebar .sidebar-logo {
            display: block;
            width: 180px;
            max-width: 192px;
            max-height: 66px;
            height: auto;
            object-fit: contain;
            object-position: center;
            margin: auto;
            vertical-align: middle;
            transform: none;
            transform-origin: center center;
            filter: invert(1) grayscale(1) brightness(1.55) contrast(1.4);
            mix-blend-mode: screen;
            transition: all 0.2s ease;
        }

        #sidebar .header-actions {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
            flex: 0 0 auto;
            margin: 0;
            flex-shrink: 0;
            z-index: 2;
        }

        #sidebar .sidebar-action-btn {
            width: 30px;
            height: 30px;
            min-width: 30px;
            border-radius: 7px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            padding: 0;
            font-size: 12px;
            flex-shrink: 0;
        }

        /* Hide separate Pin/Unpin button */
        #sidebar #sidebarPinToggle {
            display: none !important;
        }

        /* Pin / Unpin Toggle Button - Dark Navy Reference Style */
        #sidebar #sidebarCollapseToggle {
            display: inline-flex !important;
            position: relative;
            width: 30px;
            height: 30px;
            min-width: 30px;
            align-items: center;
            align-self: center;
            justify-content: center;
            margin: 0;
            padding: 0;
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
            box-shadow: none;
            cursor: pointer;
            flex-shrink: 0;
        }

        #sidebar #sidebarCollapseToggle i {
            display: none !important;
        }

        #sidebar #sidebarCollapseToggle::after {
            content: "«";
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -54%);
            font-family: Arial, sans-serif;
            font-size: 16px;
            line-height: 1;
            font-weight: 600;
            color: #cbd5e1;
        }

        body.sidebar-collapsed #sidebar #sidebarCollapseToggle::after {
            content: "»";
        }

        #sidebar #sidebarCollapseToggle:hover {
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(148, 163, 184, 0.38);
        }

        #sidebar .sidebar-action-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            border-color: #cbd5e1;
        }

        /* Pinned Active State (OfficeMitr Blue Capsule) */
        #sidebar .sidebar-action-btn.pinned-active {
            background: var(--primary-soft-bg);
            color: var(--primary-blue);
            border-color: #bfdbfe;
        }

        #sidebar .sidebar-action-btn.pinned-active i {
            transform: rotate(0deg);
            transition: transform 0.2s ease;
        }

        /* Unpinned State */
        #sidebar .sidebar-action-btn.unpinned {
            color: #64748b;
            background: #ffffff;
            border-color: #e2e8f0;
        }

        #sidebar .sidebar-action-btn.unpinned i {
            transform: rotate(45deg);
            transition: transform 0.2s ease;
        }

        /* Nav Scrollable Menu */
        #sidebar .sidebar-nav-container {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 10px 10px 24px 10px;
        }

        #sidebar .sidebar-nav-container::-webkit-scrollbar {
            width: 4px;
        }

        #sidebar .sidebar-nav-container::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.25);
            border-radius: 4px;
        }

        #sidebar .sidebar-nav-container::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.42);
        }

        /* -------------------------------------------------------------
           DARK NAVY SIDEBAR TYPOGRAPHY & LINKS
        ------------------------------------------------------------- */
        #sidebar .sidebar-link,
        #sidebar .sidebar-submenu-toggle {
            color: #dbe5f3 !important;
            font-weight: 600 !important;
            font-size: 13.5px !important;
            text-decoration: none !important;
            display: flex;
            align-items: center;
            padding: 9px 12px;
            border-radius: 10px;
            margin-bottom: 3px;
            line-height: 1.4;
            transition: background 0.15s ease, color 0.15s ease;
            white-space: nowrap;
            opacity: 1 !important;
        }

        #sidebar .sidebar-link .nav-text,
        #sidebar .sidebar-submenu-toggle .nav-text {
            color: #dbe5f3 !important;
            font-weight: 600 !important;
            font-size: 13.5px !important;
            opacity: 1 !important;
        }

        #sidebar .sidebar-link i.menu-icon,
        #sidebar .sidebar-submenu-toggle i.menu-icon {
            width: 20px;
            font-size: 14.5px !important;
            text-align: center;
            color: #94a3b8 !important;
            margin-right: 11px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
            opacity: 1 !important;
        }

        #sidebar .sidebar-link:hover,
        #sidebar .sidebar-submenu-toggle:hover {
            background-color: rgba(255, 255, 255, 0.08) !important;
        }

        #sidebar .sidebar-link:hover .nav-text,
        #sidebar .sidebar-submenu-toggle:hover .nav-text,
        #sidebar .sidebar-link:hover i.menu-icon,
        #sidebar .sidebar-submenu-toggle:hover i.menu-icon {
            color: #ffffff !important;
        }

        /* Active Item: Glowing Cyan-to-Blue Pill Highlight */
        #sidebar .sidebar-link.active:not([data-bs-toggle="collapse"]) {
            background: linear-gradient(90deg, #0ea5e9 0%, #2563eb 55%, #4f46e5 100%) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(147, 197, 253, 0.35) !important;
            border-radius: 12px !important;
            padding-left: 12px !important;
        }

        /* Sidebar Section Divider Labels */
        #sidebar .sidebar-section-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px 10px 6px 10px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(148, 163, 184, 0.78);
            white-space: nowrap;
        }

        #sidebar .sidebar-section-label::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(148, 163, 184, 0.28) 0%, rgba(148, 163, 184, 0.05) 100%);
        }

        /* Bottom Glassmorphic Company Card */
        #sidebar .sidebar-footer-company {
            padding: 10px 12px 14px;
            flex-shrink: 0;
        }

        #sidebar .sidebar-company-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(148, 163, 184, 0.2);
            backdrop-filter: blur(8px);
            text-decoration: none;
            color: #ffffff;
            transition: background 0.18s ease, border-color 0.18s ease;
        }

        #sidebar .sidebar-company-card:hover {
            background: rgba(37, 99, 235, 0.22);
            border-color: rgba(96, 165, 250, 0.45);
        }

        #sidebar .sidebar-company-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #93c5fd;
            font-size: 14px;
            flex-shrink: 0;
        }

        #sidebar .sidebar-company-meta {
            min-width: 0;
            flex: 1;
        }

        #sidebar .sidebar-company-meta small {
            display: block;
            font-size: 10px;
            color: #94a3b8;
            line-height: 1.2;
        }

        #sidebar .sidebar-company-meta strong {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #f8fafc;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #sidebar .sidebar-link.active:not([data-bs-toggle="collapse"]) .nav-text,
        #sidebar .sidebar-link.active:not([data-bs-toggle="collapse"]) i.menu-icon {
            color: #ffffff !important;
        }

        /* Dropdown Chevron */
        #sidebar .arrow-icon {
            margin-left: auto !important;
            font-size: 11px !important;
            color: #94a3b8 !important;
            transition: transform 0.2s var(--ease-smooth) !important;
        }

        #sidebar .sidebar-link[aria-expanded="true"] .arrow-icon,
        #sidebar .sidebar-submenu-toggle[aria-expanded="true"] .arrow-icon {
            transform: rotate(180deg) !important;
            color: #60a5fa !important;
        }

        /* Submenus with Tree Guide Line */
        #sidebar .collapse {
            position: relative;
            padding-left: 8px;
            margin-left: 18px;
            border-left: 1.5px solid rgba(148, 163, 184, 0.22) !important;
            margin-top: 2px;
            margin-bottom: 5px;
        }

        #sidebar .collapse .collapse {
            margin-left: 10px;
            padding-left: 6px;
            border-left: 1.5px solid rgba(148, 163, 184, 0.22) !important;
        }

        #sidebar .sidebar-submenu {
            color: #cbd5e1 !important;
            text-decoration: none !important;
            display: flex;
            align-items: center;
            padding: 6.5px 10px;
            font-size: 13px !important;
            border-radius: 7px;
            font-weight: 550 !important;
            margin-bottom: 1.5px;
            transition: all 0.15s ease;
            white-space: nowrap;
            opacity: 1 !important;
        }

        #sidebar .sidebar-submenu .nav-text {
            color: #cbd5e1 !important;
            font-weight: 550 !important;
            font-size: 13px !important;
        }

        #sidebar .sidebar-submenu i.menu-icon {
            font-size: 12.5px !important;
            width: 17px;
            margin-right: 8px;
            color: #94a3b8 !important;
            text-align: center;
        }

        #sidebar .sidebar-submenu:hover {
            background-color: rgba(255, 255, 255, 0.08) !important;
        }

        #sidebar .sidebar-submenu:hover .nav-text,
        #sidebar .sidebar-submenu:hover i.menu-icon {
            color: #ffffff !important;
        }

        #sidebar .sidebar-submenu.active {
            background-color: rgba(37, 99, 235, 0.24) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
        }

        #sidebar .sidebar-submenu.active .nav-text,
        #sidebar .sidebar-submenu.active i.menu-icon {
            color: #ffffff !important;
        }

        /* -------------------------------------------------------------
           Main Content & Navbar
        ------------------------------------------------------------- */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            flex: 1;
            min-width: 0;
            transition: var(--sidebar-transition);
            background: #f8fafc;
        }

        .navbar {
            position: relative;
            z-index: 1035;
            background-color: #ffffff !important;
            border-bottom: 1px solid var(--sidebar-border) !important;
            height: 64px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.02);
        }

        .sidebar-toggle-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            font-size: 14px;
            transition: all 0.15s ease;
        }

        .sidebar-toggle-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            border-color: #cbd5e1;
        }

        /* -------------------------------------------------------------
           EXACT OFFICEMITR PINNED / UNPINNED & HOVER SYSTEM
        ------------------------------------------------------------- */
        @media (min-width: 768px) {
            /* 1. When PINNED: Compact 72px Resting Rail */
            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) {
                width: var(--sidebar-collapsed-width) !important;
            }

            body.sidebar-collapsed .main-content {
                margin-left: var(--sidebar-collapsed-width) !important;
            }

            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .nav-text,
            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .arrow-icon,
            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .header-actions,
            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .collapse,
            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .sidebar-section-label,
            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .sidebar-company-meta,
            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .sidebar-company-arrow {
                display: none !important;
            }

            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .sidebar-header {
                justify-content: center !important;
                padding: 0 8px !important;
            }

            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .sidebar-logo {
                max-width: 36px !important;
                max-height: 36px !important;
                transform: none !important;
                margin: auto !important;
            }

            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .sidebar-link {
                width: 44px !important;
                height: 44px !important;
                padding: 0 !important;
                margin: 4px auto !important;
                justify-content: center !important;
                border-radius: 10px !important;
                border-left: none !important;
            }

            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .sidebar-link i.menu-icon {
                margin-right: 0 !important;
                font-size: 16px !important;
            }

            body.sidebar-collapsed #sidebar:not(.is-hover-expanded) .sidebar-link.active {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
                color: #ffffff !important;
                border-left: none !important;
            }

            /* 2. CURSOR MOVEMENT HOVER EXPANSION (Active ONLY when Pinned) */
            #sidebar.is-hover-expanded {
                width: var(--sidebar-width) !important;
                box-shadow: 6px 0 28px rgba(15, 23, 42, 0.12) !important;
                z-index: 1060 !important;
            }

            #sidebar.is-hover-expanded .sidebar-header {
                justify-content: space-between !important;
                padding: 0 16px !important;
            }

            #sidebar.is-hover-expanded .header-actions {
                display: flex !important;
            }

            #sidebar.is-hover-expanded .nav-text,
            #sidebar.is-hover-expanded .arrow-icon {
                display: inline-block !important;
            }

            #sidebar.is-hover-expanded .sidebar-link {
                width: auto !important;
                height: auto !important;
                padding: 8.5px 12px !important;
                margin: 2px 0 !important;
                justify-content: flex-start !important;
                border-radius: 9px !important;
            }

            #sidebar.is-hover-expanded .sidebar-link i.menu-icon {
                margin-right: 11px !important;
                font-size: 14.5px !important;
            }

            #sidebar.is-hover-expanded .sidebar-link.active:not([data-bs-toggle="collapse"]) {
                border-left: none !important;
                padding-left: 12px !important;
            }

            #sidebar.is-hover-expanded .collapse.show {
                display: block !important;
            }
        }

        /* Mobile Responsive */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1040;
        }

        @media (max-width: 767.98px) {
            #sidebar {
                transform: translateX(-100%);
                width: 270px !important;
            }

            #sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0 !important;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        /* ==================== GLOBAL DARK THEME ==================== */
        body.dashboard-dark {
            background-color: #070d1a !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .main-content {
            background:
                radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.14) 0%, transparent 36%),
                radial-gradient(circle at 88% 14%, rgba(124, 58, 237, 0.12) 0%, transparent 34%),
                linear-gradient(180deg, #070d1a 0%, #0b1324 50%, #080f1d 100%) !important;
        }

        body.dashboard-dark .navbar {
            background-color: #0f172a !important;
            border-bottom-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .navbar .text-dark,
        body.dashboard-dark .navbar .sidebar-toggle-btn,
        body.dashboard-dark .navbar #navbarFullscreenBtn,
        body.dashboard-dark .navbar #dashboardThemeToggle,
        body.dashboard-dark .navbar #dashboardThemeToggle span,
        body.dashboard-dark .navbar #notificationDropdownBtn {
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .navbar .sidebar-toggle-btn,
        body.dashboard-dark .navbar #navbarFullscreenBtn,
        body.dashboard-dark .navbar #dashboardThemeToggle {
            background: rgba(255, 255, 255, 0.08) !important;
            border-color: rgba(148, 163, 184, 0.22) !important;
        }

        body.dashboard-dark .card,
        body.dashboard-dark .modal-content,
        body.dashboard-dark .dropdown-menu,
        body.dashboard-dark .users-card,
        body.dashboard-dark .users-stat-card,
        body.dashboard-dark .ts-main-card,
        body.dashboard-dark .ts-table-card,
        body.dashboard-dark .ts-stat-card,
        body.dashboard-dark .ts-day-card,
        body.dashboard-dark .ts-kpi-card,
        body.dashboard-dark .pi-card,
        body.dashboard-dark .day-card,
        body.dashboard-dark .task-row,
        body.dashboard-dark .attset-card,
        body.dashboard-dark .attset-stat,
        body.dashboard-dark .attset-form-card,
        body.dashboard-dark .uas-card,
        body.dashboard-dark .uas-stat,
        body.dashboard-dark .uas-form-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .card-header,
        body.dashboard-dark .card-footer,
        body.dashboard-dark .modal-header,
        body.dashboard-dark .modal-footer,
        body.dashboard-dark .users-card-header,
        body.dashboard-dark .ts-table-toolbar,
        body.dashboard-dark .ts-day-header,
        body.dashboard-dark .ts-week-toolbar,
        body.dashboard-dark .ts-footer-bar,
        body.dashboard-dark .pi-footer-bar,
        body.dashboard-dark .day-card .card-header,
        body.dashboard-dark .day-card .task-container,
        body.dashboard-dark .attset-toolbar,
        body.dashboard-dark .attset-form-header,
        body.dashboard-dark .attset-form-footer,
        body.dashboard-dark .uas-toolbar,
        body.dashboard-dark .uas-form-header,
        body.dashboard-dark .uas-form-footer,
        body.dashboard-dark .bg-white,
        body.dashboard-dark .bg-light {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .ts-week-pill,
        body.dashboard-dark .attendance-summary .summary-item,
        body.dashboard-dark .ts-remarks-card {
            background: rgba(255, 255, 255, 0.05) !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e2e8f0;
            --bs-table-border-color: rgba(148, 163, 184, 0.14);
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .table thead th,
        body.dashboard-dark .table-light {
            background: #0b1324 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .table tbody td {
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }

        body.dashboard-dark .table tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.12) !important;
        }

        body.dashboard-dark .form-control,
        body.dashboard-dark .form-select,
        body.dashboard-dark .input-group-text,
        body.dashboard-dark .time-field select,
        body.dashboard-dark .select2-container--default .select2-selection--single,
        body.dashboard-dark .select2-dropdown {
            background-color: #0b1324 !important;
            border-color: rgba(148, 163, 184, 0.25) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .select2-container--default .select2-selection__rendered,
        body.dashboard-dark .select2-results__option,
        body.dashboard-dark .dropdown-item {
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .dropdown-item:hover,
        body.dashboard-dark .select2-results__option--highlighted {
            background-color: rgba(37, 99, 235, 0.25) !important;
        }

        body.dashboard-dark .time-unit {
            background: #0b1324 !important;
            color: #94a3b8 !important;
        }

        body.dashboard-dark h1,
        body.dashboard-dark h2,
        body.dashboard-dark h3,
        body.dashboard-dark h4,
        body.dashboard-dark h5,
        body.dashboard-dark h6,
        body.dashboard-dark label,
        body.dashboard-dark .form-label,
        body.dashboard-dark .text-dark,
        body.dashboard-dark .user-name,
        body.dashboard-dark .users-stat-card h4,
        body.dashboard-dark .users-card-header h5,
        body.dashboard-dark .day-header-inline .day-date,
        body.dashboard-dark .attendance-summary .summary-value {
            color: #f1f5f9 !important;
        }

        body.dashboard-dark .text-muted,
        body.dashboard-dark .text-secondary,
        body.dashboard-dark .user-email,
        body.dashboard-dark .filter-label,
        body.dashboard-dark .attendance-summary .summary-label {
            color: #94a3b8 !important;
        }

        body.dashboard-dark .page-link {
            background-color: #0f172a;
            border-color: rgba(148, 163, 184, 0.22);
            color: #cbd5e1;
        }

        body.dashboard-dark .page-item.active .page-link {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <script>
        if (localStorage.getItem('attenz_dashboard_theme') === 'dark') {
            document.body.classList.add('dashboard-dark');
        }
    </script>

    @if (isset($hideLayout) && $hideLayout === true)
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            @yield('content')
        </div>
    @else
        <div class="admin-layout-wrapper">
            <!-- Mobile Overlay -->
            <div class="sidebar-overlay" id="sidebarOverlay"></div>

            <!-- Sidebar Partial -->
            @include('partials.sidebar')

            <!-- Main Content Area -->
            <div class="main-content" id="mainContent">
                @include('partials.navbar')

                <main class="px-4 py-3">
                    @yield('content')
                </main>
            </div>
        </div>
    @endif

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Exact OfficeMitr Pin / Unpin & Hover Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const body = document.body;
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggleNavbarBtn = document.getElementById('toggleSidebar');
            const collapseBtn = document.getElementById('sidebarCollapseToggle');
            const pinBtn = document.getElementById('sidebarPinToggle');
            const toggleChevron = document.getElementById('toggleIconChevron');
            const brandLink = document.getElementById('brandLink');

            const PINNED_STORAGE_KEY = 'attenz_sidebar_pinned';

            // State: Default is unpinned (fully open), or user saved preference
            let isPinned = localStorage.getItem(PINNED_STORAGE_KEY) === 'true';
            let hoverTimer = null;

            // Synchronize Sidebar DOM according to current state
            function syncSidebarState() {
                clearTimeout(hoverTimer);
                if (sidebar) sidebar.classList.remove('is-hover-expanded');

                if (isPinned) {
                    // PINNED MODE: Compact 72px rail & auto cursor hover expansion
                    body.classList.add('sidebar-collapsed');
                    body.classList.add('sidebar-pinned');

                    if (pinBtn) {
                        pinBtn.classList.add('pinned-active');
                        pinBtn.classList.remove('unpinned');
                        pinBtn.setAttribute('title',
                            'Pinned: Auto-collapse on cursor movement. Click to Unpin (Keep Open).');
                    }

                    if (toggleChevron) {
                        toggleChevron.classList.remove('fa-chevron-left');
                        toggleChevron.classList.add('fa-chevron-right');
                    }

                    if (collapseBtn) {
                        collapseBtn.setAttribute('title', 'Unpin & Keep Open');
                    }
                } else {
                    // UNPINNED MODE: Fully open 255px proper
                    body.classList.remove('sidebar-collapsed');
                    body.classList.remove('sidebar-pinned');

                    if (pinBtn) {
                        pinBtn.classList.remove('pinned-active');
                        pinBtn.classList.add('unpinned');
                        pinBtn.setAttribute('title',
                            'Unpinned: Fixed Open. Click to Pin (Collapse & cursor movement).');
                    }

                    if (toggleChevron) {
                        toggleChevron.classList.remove('fa-chevron-right');
                        toggleChevron.classList.add('fa-chevron-left');
                    }

                    if (collapseBtn) {
                        collapseBtn.setAttribute('title', 'Pin & Collapse');
                    }
                }
            }

            syncSidebarState();

            // Cursor Movement Hover Expansion (Active ONLY when Pinned)
            if (sidebar) {
                sidebar.addEventListener('mouseenter', function() {
                    if (isPinned && window.innerWidth >= 768) {
                        clearTimeout(hoverTimer);
                        sidebar.classList.add('is-hover-expanded');
                    }
                });

                sidebar.addEventListener('mouseleave', function() {
                    if (isPinned && window.innerWidth >= 768) {
                        clearTimeout(hoverTimer);
                        hoverTimer = setTimeout(function() {
                            sidebar.classList.remove('is-hover-expanded');
                        }, 140); // 140ms graceful exit (Exact OfficeMitr)
                    }
                });
            }

            function togglePinState() {
                isPinned = !isPinned;
                localStorage.setItem(PINNED_STORAGE_KEY, isPinned ? 'true' : 'false');
                syncSidebarState();
            }

            // Pin / Unpin Button Handler
            if (pinBtn) {
                pinBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    togglePinState();
                });
            }

            // Collapse / Expand Chevron Button Handler
            if (collapseBtn) {
                collapseBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    togglePinState();
                });
            }

            // Navbar Hamburger Button Handler
            if (toggleNavbarBtn) {
                toggleNavbarBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (window.innerWidth < 768) {
                        if (sidebar) sidebar.classList.add('show');
                        if (overlay) overlay.classList.add('show');
                    } else {
                        togglePinState();
                    }
                });
            }

            // In compact rail mode, clicking logo unpins and opens sidebar
            if (brandLink) {
                brandLink.addEventListener('click', function(e) {
                    if (isPinned && window.innerWidth >= 768) {
                        e.preventDefault();
                        isPinned = false;
                        localStorage.setItem(PINNED_STORAGE_KEY, 'false');
                        syncSidebarState();
                    }
                });
            }

            // Mobile Overlay click
            if (overlay) {
                overlay.addEventListener('click', function() {
                    if (sidebar) sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                });
            }

            // Auto-close on mobile link click
            document.querySelectorAll('#sidebar a:not([data-bs-toggle="collapse"])').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 768) {
                        if (sidebar) sidebar.classList.remove('show');
                        if (overlay) overlay.classList.remove('show');
                    }
                });
            });

            // Global Light / Dark Theme Toggle
            syncGlobalTheme(localStorage.getItem('attenz_dashboard_theme') || 'light');
        });

        window.syncGlobalTheme = function(theme) {
            const isDark = theme === 'dark';
            document.body.classList.toggle('dashboard-dark', isDark);

            const themeIcon = document.getElementById('themeToggleIcon');
            const themeLabel = document.getElementById('themeToggleLabel');

            if (themeIcon) {
                themeIcon.className = isDark ? 'fa-solid fa-sun text-warning' : 'fa-solid fa-moon text-secondary';
            }
            if (themeLabel) {
                themeLabel.textContent = isDark ? 'Light' : 'Dark';
            }

            window.dispatchEvent(new CustomEvent('attenz:theme-changed', {
                detail: { theme: isDark ? 'dark' : 'light' }
            }));
        };

        window.toggleAttenzTheme = function() {
            const nextTheme = document.body.classList.contains('dashboard-dark') ? 'light' : 'dark';
            localStorage.setItem('attenz_dashboard_theme', nextTheme);
            window.syncGlobalTheme(nextTheme);
        };
    </script>

    @include('partials.ai-chat-widget')

    @stack('scripts')

</body>

</html>
