<style>
    .ps-nav-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }

    .ps-nav-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        transition: all 0.16s ease;
    }

    .ps-nav-pill:hover {
        border-color: #2563eb;
        color: #2563eb;
    }

    .ps-nav-pill.active {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
    }

    body.dashboard-dark .ps-nav-pill:not(.active) {
        background: #111c33 !important;
        border-color: rgba(148, 163, 184, 0.2) !important;
        color: #cbd5e1 !important;
    }
</style>

<div class="ps-nav-bar">
    <a class="ps-nav-pill {{ request()->routeIs('payroll-settings.*') ? 'active' : '' }}"
       href="{{ route('payroll-settings.index') }}">
        <i class="fa-solid fa-sliders"></i> Statutory &amp; CTC Settings
    </a>

    <a class="ps-nav-pill {{ request()->routeIs('tds-tax-slabs.*') ? 'active' : '' }}"
       href="{{ route('tds-tax-slabs.index') }}">
        <i class="fa-solid fa-percent"></i> TDS Tax Slabs
    </a>

    <a class="ps-nav-pill {{ request()->routeIs('professional-tax-slabs.*') ? 'active' : '' }}"
       href="{{ route('professional-tax-slabs.index') }}">
        <i class="fa-solid fa-location-dot"></i> Professional Tax Slabs
    </a>

    <a class="ps-nav-pill {{ request()->routeIs('employee-tax-declarations.*') ? 'active' : '' }}"
       href="{{ route('employee-tax-declarations.index') }}">
        <i class="fa-solid fa-file-invoice"></i> Tax Declarations
    </a>
</div>
