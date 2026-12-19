<aside class="sidebar" id="sidebar">

    @php
        $enabledModuleIds = collect(session('tenant_config.system_config.modules', []))
            ->map(function ($module) {
                if (is_object($module)) {
                    return isset($module->id) ? (int) $module->id : null;
                }
                if (is_array($module)) {
                    return isset($module['id']) ? (int) $module['id'] : null;
                }
                if (is_string($module)) {
                    $decoded = json_decode($module, true);
                    if (is_array($decoded) && isset($decoded['id'])) {
                        return (int) $decoded['id'];
                    }
                    return is_numeric($module) ? (int) $module : null;
                }
                if (is_numeric($module)) {
                    return (int) $module;
                }
                return null;
            })
            ->filter(fn($id) => $id !== null)
            ->values()
            ->toArray();
    @endphp

    <!-- Header: Brand Logo & Controls (Exact OfficeMitr Placement) -->
    <div class="sidebar-header">
        <a href="{{ route('dashboard.index') }}" class="brand-link text-decoration-none d-flex align-items-center"
            id="brandLink">
            <img src="{{ asset('assets/images/company-logo.png') }}" class="sidebar-logo" alt="Logo">
        </a>

        {{-- Pin / Unpin & Chevron Controls --}}
        <div class="header-actions d-none d-md-flex" id="sidebarHeaderActions">
            <button type="button" class="sidebar-action-btn unpinned" id="sidebarPinToggle"
                title="Unpinned: Fixed open. Click to Pin & collapse with cursor movement.">
                <i class="fa-solid fa-thumbtack" id="pinIcon"></i>
            </button>
            <button type="button" class="sidebar-action-btn" id="sidebarCollapseToggle" title="Toggle sidebar">
                <i class="fa-solid fa-chevron-left" id="toggleIconChevron"></i>
            </button>
        </div>
    </div>

    <!-- Scrollable Nav Menu Container -->
    <div class="sidebar-nav-container">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard.index') }}"
            class="sidebar-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
            <i class="fa fa-gauge menu-icon"></i>
            <span class="nav-text">Dashboard</span>
        </a>

        <div class="sidebar-section-label">Workforce</div>

        <a href="{{ route('biometric.index') }}"
            class="sidebar-link {{ request()->routeIs('biometric.*') ? 'active' : '' }}">
            <i class="fa-solid fa-fingerprint menu-icon"></i>
            <span class="nav-text">Biometric</span>
        </a>
        @auth

            {{-- User --}}
            @if (auth()->user()->hasRole(['admin', 'manager', 'employee', 'contractor']))
                <a href="{{ route('users.index') }}"
                    class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fa fa-user menu-icon"></i>
                    <span class="nav-text">User</span>
                </a>
            @endif

            {{-- Attendance: module id 74 --}}
            @if (in_array(74, $enabledModuleIds))
                <a data-bs-toggle="collapse" href="#attendanceMenu" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa-solid fa-calendar-check menu-icon"></i>
                    <span class="nav-text flex-grow-1">Attendance</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="attendanceMenu">

                    {{-- Punch --}}
                    <a data-bs-toggle="collapse" href="#punchMenu" class="sidebar-submenu-toggle" role="button"
                        aria-expanded="false">
                        <i class="fa-solid fa-user-clock menu-icon"></i>
                        <span class="nav-text flex-grow-1">Punch</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse" id="punchMenu">
                        <a href="{{ route('attendance.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                            <i class="fa fa-building menu-icon"></i>
                            <span class="nav-text">Punch</span>
                        </a>

                        @if (auth()->user()->hasRole(['admin', 'manager']))
                            <a href="{{ route('manager.attendance.requests') }}"
                                class="sidebar-submenu {{ request()->routeIs('manager.attendance.requests') ? 'active' : '' }}">
                                <i class="fa-solid fa-pen-to-square menu-icon"></i>
                                <span class="nav-text">Regularize</span>
                            </a>
                        @endif

                        <a href="{{ route('user.map-tracking') }}"
                            class="sidebar-submenu {{ request()->routeIs('user.map-tracking') ? 'active' : '' }}">
                            <i class="fa-solid fa-map-location-dot menu-icon"></i>
                            <span class="nav-text">Map Tracking</span>
                        </a>

                        @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('it admin'))
                            <a href="{{ route('face-request.index') }}"
                                class="sidebar-submenu {{ request()->routeIs('admin.punch-request.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-clock menu-icon"></i>
                                <span class="nav-text">Face Request</span>
                            </a>
                        @endif

                        <a href="{{ route('attendance-reports.punch-report.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('attendance-reports.punch-report.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-column menu-icon"></i>
                            <span class="nav-text">Reports</span>
                        </a>
                    </div>

                    {{-- Leave --}}
                    <a data-bs-toggle="collapse" href="#leaveMenu" class="sidebar-submenu-toggle" role="button"
                        aria-expanded="false">
                        <i class="fa-solid fa-calendar-minus menu-icon"></i>
                        <span class="nav-text flex-grow-1">Leave</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse" id="leaveMenu">
                        <a href="{{ route('leave-requests.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('leave-requests.index') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-circle-plus menu-icon"></i>
                            <span class="nav-text">Apply</span>
                        </a>
                        @if (auth()->user()->hasRole(['admin', 'manager', 'it admin']))
                            <a href="{{ route('leave-requests.manager') }}"
                                class="sidebar-submenu {{ request()->routeIs('leave-requests.manager') ? 'active' : '' }}">
                                <i class="fa-solid fa-user-check menu-icon"></i>
                                <span class="nav-text">Approve</span>
                            </a>
                        @endif


                        <a href="{{ route('attendance-reports.leave-report.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('attendance-reports.leave-report.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-line menu-icon"></i>
                            <span class="nav-text">Reports</span>
                        </a>
                    </div>

                    {{-- On Duty --}}
                    <a data-bs-toggle="collapse" href="#ondutyMenu" class="sidebar-submenu-toggle" role="button"
                        aria-expanded="false">
                        <i class="fa-solid fa-briefcase menu-icon"></i>
                        <span class="nav-text flex-grow-1">On Duty</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse" id="ondutyMenu">
                        <a href="{{ route('onduty.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('onduty.index') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-circle-plus menu-icon"></i>
                            <span class="nav-text">Apply</span>
                        </a>
                        @if (auth()->user()->hasRole(['admin', 'manager']))
                            <a href="{{ route('manager.onduty.requests') }}"
                                class="sidebar-submenu {{ request()->routeIs('manager.onduty.requests') ? 'active' : '' }}">
                                <i class="fa-solid fa-user-check menu-icon"></i>
                                <span class="nav-text">Approve</span>
                            </a>
                        @endif
                        <a href="{{ route('attendance-reports.on-duty-report.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('attendance-reports.on-duty-report.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-line menu-icon"></i>
                            <span class="nav-text">Reports</span>
                        </a>
                    </div>

                    {{-- WFH --}}
                    <a data-bs-toggle="collapse" href="#wfhMenu" class="sidebar-submenu-toggle" role="button"
                        aria-expanded="false">
                        <i class="fa-solid fa-house-laptop menu-icon"></i>
                        <span class="nav-text flex-grow-1">WFH</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse" id="wfhMenu">
                        <a href="{{ route('wfh.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('wfh.index') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-circle-plus menu-icon"></i>
                            <span class="nav-text">Apply</span>
                        </a>
                        @if (auth()->user()->hasRole(['admin', 'manager']))
                            <a href="{{ route('manager.wfh.requests') }}"
                                class="sidebar-submenu {{ request()->routeIs('manager.wfh.requests') ? 'active' : '' }}">
                                <i class="fa-solid fa-user-check menu-icon"></i>
                                <span class="nav-text">Approve</span>
                            </a>
                        @endif
                        <a href="{{ route('attendance-reports.wfh-report.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('attendance-reports.wfh-report.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-line menu-icon"></i>
                            <span class="nav-text">Reports</span>
                        </a>
                    </div>

                    {{-- Comp Off --}}
                    <a data-bs-toggle="collapse" href="#compoffMenu" class="sidebar-submenu-toggle" role="button"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-rotate menu-icon"></i>
                        <span class="nav-text flex-grow-1">Comp Off</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse" id="compoffMenu">
                        <a href="{{ route('compoff.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('compoff.index') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-circle-plus menu-icon"></i>
                            <span class="nav-text">Apply</span>
                        </a>
                        @if (auth()->user()->hasRole(['admin', 'manager']))
                            <a href="{{ route('manager.compoff.requests') }}"
                                class="sidebar-submenu {{ request()->routeIs('manager.compoff.requests') ? 'active' : '' }}">
                                <i class="fa-solid fa-user-check menu-icon"></i>
                                <span class="nav-text">Approve</span>
                            </a>
                        @endif
                        <a href="{{ route('attendance-reports.compoff-report.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('attendance-reports.compoff-report.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-line menu-icon"></i>
                            <span class="nav-text">Reports</span>
                        </a>
                    </div>

                    {{-- Holidays --}}
                    <a href="{{ route('holidays.index') }}"
                        class="sidebar-submenu {{ request()->routeIs('holidays.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-calendar-days menu-icon"></i>
                        <span class="nav-text">Holidays</span>
                    </a>

                    {{-- Reports --}}
                    <a data-bs-toggle="collapse" href="#attendanceReportMenu" class="sidebar-submenu-toggle"
                        role="button" aria-expanded="false">
                        <i class="fa-solid fa-chart-bar menu-icon"></i>
                        <span class="nav-text flex-grow-1">Reports</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse" id="attendanceReportMenu">
                        <a href="{{ route('attendance-reports.reports.daily') }}" class="sidebar-submenu">
                            <i class="fa fa-file menu-icon"></i>
                            <span class="nav-text">Daily Report</span>
                        </a>
                        <a href="{{ route('attendance-reports.reports.monthly') }}" class="sidebar-submenu">
                            <i class="fa fa-file menu-icon"></i>
                            <span class="nav-text">Monthly Report</span>
                        </a>

                        @if (auth()->user()->hasRole('admin'))
                            <a href="{{ route('attendance-reports.reports.recalculate') }}" class="sidebar-submenu">
                                <i class="fa fa-sync-alt menu-icon"></i>
                                <span class="nav-text">Recalculation</span>
                            </a>
                        @endif
                    </div>

                    {{-- Settings --}}
                    @if (auth()->user()->hasRole('admin'))
                        <a data-bs-toggle="collapse" href="#settingAttendanceMenu" class="sidebar-submenu-toggle"
                            role="button" aria-expanded="false">
                            <i class="fa-solid fa-gears menu-icon"></i>
                            <span class="nav-text flex-grow-1">Settings</span>
                            <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                        </a>

                        <div class="collapse" id="settingAttendanceMenu">
                            <a href="{{ route('leave-types.index') }}" class="sidebar-submenu">
                                <i class="fa-solid fa-tags menu-icon"></i>
                                <span class="nav-text">Leave Types</span>
                            </a>
                            <a href="{{ route('attendance-locations.index') }}" class="sidebar-submenu">
                                <i class="fa-solid fa-location-dot menu-icon"></i>
                                <span class="nav-text">Locations</span>
                            </a>
                            <a href="{{ route('attendance-settings.index') }}" class="sidebar-submenu">
                                <i class="fa fa-cog menu-icon"></i>
                                <span class="nav-text">Punch Settings</span>
                            </a>
                            <a href="{{ route('shift-schedule.index') }}" class="sidebar-submenu">
                                <i class="fa-solid fa-business-time menu-icon"></i>
                                <span class="nav-text">Shift Schedule</span>
                            </a>
                            <a href="{{ route('user-live-location-settings.index') }}" class="sidebar-submenu">
                                <i class="fa-solid fa-location-dot menu-icon"></i>
                                <span class="nav-text">User Location</span>
                            </a>
                            <a href="{{ route('working-day-hours') }}"
                                class="sidebar-submenu {{ request()->routeIs('working-day-hours') ? 'active' : '' }}">
                                <i class="fa-solid fa-clock menu-icon"></i>
                                <span class="nav-text">Working Day Hours</span>
                            </a>
                            <a href="{{ route('notifications.create') }}" class="sidebar-submenu">
                                <i class="fa-regular fa-bell menu-icon"></i>
                                <span class="nav-text">Notifications</span>
                            </a>
                        </div>
                    @endif

                </div>
            @endif

            {{-- Timesheet: module id 49 --}}
            @if (in_array(49, $enabledModuleIds) &&
                    auth()->user()->hasRole(['admin', 'contractor', 'employee', 'customer', 'it admin']))
                <a data-bs-toggle="collapse" href="#timesheetMenu" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa fa-clock menu-icon"></i>
                    <span class="nav-text flex-grow-1">Timesheets</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="timesheetMenu">
                    <a href="{{ route('timesheets.index') }}" class="sidebar-submenu">
                        <i class="fa fa-list menu-icon"></i>
                        <span class="nav-text">My Timesheets</span>
                    </a>

                    @if (auth()->user()->hasRole(['manager', 'admin']))
                        <a href="{{ route('timesheet-approvals.index') }}" class="sidebar-submenu">
                            <i class="fa fa-check-circle menu-icon"></i>
                            <span class="nav-text">Manager Approvals</span>
                        </a>

                        <a data-bs-toggle="collapse" href="#timesheetReportMenu" class="sidebar-submenu-toggle"
                            role="button" aria-expanded="false">
                            <i class="fa-chart-bar menu-icon fa fa-solid"></i>
                            <span class="nav-text flex-grow-1">Reports</span>
                            <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                        </a>

                        <div class="collapse" id="timesheetReportMenu">
                            <a href="{{ route('timesheet.summary-report') }}" class="sidebar-submenu">
                                <i class="fa fa-file menu-icon"></i>
                                <span class="nav-text">Summary Report</span>
                            </a>
                            <a href="{{ route('timesheet.status-report') }}" class="sidebar-submenu">
                                <i class="fa fa-user-times menu-icon"></i>
                                <span class="nav-text">Status Report</span>
                            </a>


                        </div>
                    @endif

                    @if (auth()->user()->hasRole('admin'))
                        <a data-bs-toggle="collapse" href="#timesheetSettingsMenu" class="sidebar-submenu-toggle"
                            role="button" aria-expanded="false">
                            <i class="fa fa-gear menu-icon"></i>
                            <span class="nav-text flex-grow-1">Settings</span>
                            <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                        </a>

                        <div class="collapse" id="timesheetSettingsMenu">
                            <a href="{{ route('projects.index') }}" class="sidebar-submenu">
                                <i class="fa fa-briefcase menu-icon"></i>
                                <span class="nav-text">Projects</span>
                            </a>
                            <a href="{{ route('activities.index') }}" class="sidebar-submenu">
                                <i class="fa fa-tasks menu-icon"></i>
                                <span class="nav-text">Activities</span>
                            </a>
                            <a href="{{ route('sub-activities.index') }}" class="sidebar-submenu">
                                <i class="fa fa-layer-group menu-icon"></i>
                                <span class="nav-text">Sub Activities</span>
                            </a>
                            <a href="{{ route('customer_contractor_mapping.index') }}" class="sidebar-submenu">
                                <i class="fa fa-handshake menu-icon"></i>
                                <span class="nav-text">Customer Contractor Mapping</span>
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            <div class="sidebar-section-label">Finance &amp; Operations</div>

            {{-- Expenses: module id 52 --}}
            @if (in_array(52, $enabledModuleIds) &&
                    auth()->user()->hasRole(['admin', 'employee', 'contractor', 'accounts', 'manager']))
                <a data-bs-toggle="collapse" href="#expensesMenuRoot" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa fa-wallet menu-icon"></i>
                    <span class="nav-text flex-grow-1">Expenses</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="expensesMenuRoot">
                    @if (auth()->user()->hasRole(['admin', 'employee', 'contractor', 'accounts', 'manager']))
                        <a data-bs-toggle="collapse" href="#expensesClaimsMenu" class="sidebar-submenu-toggle"
                            role="button" aria-expanded="false">
                            <i class="fa-file-invoice-dollar menu-icon fa fa-solid"></i>
                            <span class="nav-text flex-grow-1">Claims</span>
                            <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                        </a>

                        <div class="collapse" id="expensesClaimsMenu">
                            <a href="{{ route('expenses.index') }}" class="sidebar-submenu">
                                <i class="fa fa-briefcase menu-icon"></i>
                                <span class="nav-text">Requests</span>
                            </a>
                            @if (auth()->user()->hasRole(['admin', 'manager']))
                                <a href="{{ route('manager.requests') }}" class="sidebar-submenu">
                                    <i class="fa fa-tasks menu-icon"></i>
                                    <span class="nav-text">Approval</span>
                                </a>
                            @endif
                            @if (auth()->user()->hasRole(['admin', 'accounts']))
                                <a href="{{ route('accounts.requests') }}" class="sidebar-submenu">
                                    <i class="fa fa-gear menu-icon"></i>
                                    <span class="nav-text">Accounts</span>
                                </a>
                            @endif
                        </div>

                        <a data-bs-toggle="collapse" href="#advancesMenu" class="sidebar-submenu-toggle" role="button"
                            aria-expanded="false">
                            <i class="fa-solid fa-hand-holding-dollar menu-icon"></i>
                            <span class="nav-text flex-grow-1">Advances</span>
                            <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                        </a>

                        <div class="collapse" id="advancesMenu">
                            <a href="{{ route('advances.index') }}" class="sidebar-submenu">
                                <i class="fa fa-briefcase menu-icon"></i>
                                <span class="nav-text">Requests</span>
                            </a>
                            @if (auth()->user()->hasRole(['admin', 'manager']))
                                <a href="{{ route('manager.advances.index') }}" class="sidebar-submenu">
                                    <i class="fa fa-tasks menu-icon"></i>
                                    <span class="nav-text">Approval</span>
                                </a>
                            @endif
                            @if (auth()->user()->hasRole(['admin', 'accounts']))
                                <a href="{{ route('accounts.advances.requests') }}" class="sidebar-submenu">
                                    <i class="fa fa-gear menu-icon"></i>
                                    <span class="nav-text">Accounts</span>
                                </a>
                            @endif
                        </div>
                    @endif

                    @if (auth()->user()->hasRole(['admin', 'accounts', 'manager']))
                        <a href="{{ route('expense-categories.index') }}" class="sidebar-submenu">
                            <i class="fa fa-gear menu-icon"></i>
                            <span class="nav-text">Categories</span>
                        </a>
                    @endif
                </div>
            @endif

            {{-- Accounts: module id 53 --}}
            @if (in_array(53, $enabledModuleIds) &&
                    auth()->user()->hasRole(['admin', 'hr', 'accounts']))
                <a data-bs-toggle="collapse" href="#accountsMenu" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa fa-calculator menu-icon"></i>
                    <span class="nav-text flex-grow-1">Accounts</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="accountsMenu">
                    <a href="{{ route('invoices.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-file-invoice menu-icon"></i>
                        <span class="nav-text">Invoice</span>
                    </a>
                    <a href="{{ route('reviews.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-scale-balanced menu-icon"></i>
                        <span class="nav-text">Balance Sheet</span>
                    </a>
                </div>
            @endif

            {{-- Payroll: module id 72 --}}
            @if (in_array(72, $enabledModuleIds) &&
                    auth()->user()->hasRole(['admin', 'accounts']))
                <a data-bs-toggle="collapse" href="#payrollMenu" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa fa-money-bill-wave menu-icon"></i>
                    <span class="nav-text flex-grow-1">Payroll</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="payrollMenu">
                    <a href="{{ route('salary-structures.index') }}" class="sidebar-submenu">
                        <i class="fa fa-sitemap menu-icon"></i>
                        <span class="nav-text">Salary Structure</span>
                    </a>
                    <a href="{{ route('employee-salaries.index') }}" class="sidebar-submenu">
                        <i class="fa fa-user-tie menu-icon"></i>
                        <span class="nav-text">Employee Salary</span>
                    </a>
                    <a href="{{ route('payroll-periods.index') }}" class="sidebar-submenu">
                        <i class="fa fa-calendar menu-icon"></i>
                        <span class="nav-text">Payroll Period</span>
                    </a>
                    <a href="{{ route('payroll-runs.index') }}" class="sidebar-submenu">
                        <i class="fa fa-play-circle menu-icon"></i>
                        <span class="nav-text">Payroll Run</span>
                    </a>
                    <a href="{{ route('salary-components-list.index') }}" class="sidebar-submenu">
                        <i class="fa fa-list menu-icon"></i>
                        <span class="nav-text">Component List</span>
                    </a>
                    <a href="{{ route('payroll-settings.index') }}" class="sidebar-submenu">
                        <i class="fa fa-sliders-h menu-icon"></i>
                        <span class="nav-text">Payroll Settings</span>
                    </a>
                    <a href="{{ route('tds-tax-slabs.index') }}" class="sidebar-submenu">
                        <i class="fa fa-percentage menu-icon"></i>
                        <span class="nav-text">TDS Tax Slabs</span>
                    </a>
                    <a href="{{ route('professional-tax-slabs.index') }}" class="sidebar-submenu">
                        <i class="fa fa-map-marker-alt menu-icon"></i>
                        <span class="nav-text">PT Slabs</span>
                    </a>
                    <a href="{{ route('employee-tax-declarations.index') }}" class="sidebar-submenu">
                        <i class="fa fa-file-invoice menu-icon"></i>
                        <span class="nav-text">Tax Declarations</span>
                    </a>

                    <a data-bs-toggle="collapse" href="#salarySlipMenu" class="sidebar-submenu-toggle" role="button"
                        aria-expanded="false">
                        <i class="fa-file-invoice-dollar menu-icon fa fa-solid"></i>
                        <span class="nav-text flex-grow-1">Salary Slip</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse" id="salarySlipMenu">
                        <a href="{{ route('salary-slips.index') }}" class="sidebar-submenu">
                            <i class="fa fa-eye menu-icon"></i>
                            <span class="nav-text">View</span>
                        </a>
                        <a href="{{ route('salary-slip-templates.index') }}" class="sidebar-submenu">
                            <i class="fa fa-file-alt menu-icon"></i>
                            <span class="nav-text">Templates</span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- Performance: module id 51 --}}
            @if (in_array(51, $enabledModuleIds) &&
                    auth()->user()->hasRole(['employee', 'contractor', 'hr', 'manager', 'admin']))
                <a data-bs-toggle="collapse" href="#performanceMenu" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa fa-chart-line menu-icon"></i>
                    <span class="nav-text flex-grow-1">Performance</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="performanceMenu">
                    @if (auth()->user()->hasRole(['hr', 'admin']))
                        <a href="{{ route('hr-appraisals.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('hr-appraisals.*') ? 'active' : '' }}">
                            <i class="fa fa-check-circle menu-icon"></i>
                            <span class="nav-text">HR Appraisal</span>
                        </a>
                    @endif

                    @if (auth()->user()->hasRole(['manager', 'admin']))
                        <a href="{{ route('manager-appraisals.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('manager-appraisals.*') ? 'active' : '' }}">
                            <i class="fa fa-star menu-icon"></i>
                            <span class="nav-text">Manager Appraisal</span>
                        </a>
                    @endif

                    @if (auth()->user()->hasRole(['employee', 'manager']))
                        <a href="{{ route('user-appraisals.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('user-appraisals.*') ? 'active' : '' }}">
                            <i class="fa fa-users menu-icon"></i>
                            <span class="nav-text">User KPI</span>
                        </a>
                    @endif

                    @if (auth()->user()->hasRole(['admin', 'manager']))
                        <a data-bs-toggle="collapse" href="#performanceSettingsMenu" class="sidebar-submenu-toggle"
                            role="button" aria-expanded="false">
                            <i class="fa fa-gear menu-icon"></i>
                            <span class="nav-text flex-grow-1">Settings</span>
                            <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                        </a>

                        <div class="collapse" id="performanceSettingsMenu">
                            <a href="{{ route('appraisal-cycles.index') }}" class="sidebar-submenu">
                                <i class="fa fa-calendar-check menu-icon"></i>
                                <span class="nav-text">Appraisal Cycles</span>
                            </a>
                            <a href="{{ route('rating-master.index') }}" class="sidebar-submenu">
                                <i class="fa fa-star menu-icon"></i>
                                <span class="nav-text">Rating Master</span>
                            </a>
                            <a href="{{ route('kpi-templates.index') }}" class="sidebar-submenu">
                                <i class="fa fa-bullseye menu-icon"></i>
                                <span class="nav-text">KPI Template</span>
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Assets: module id 54 --}}
            @if (in_array(54, $enabledModuleIds) &&
                    auth()->user()->hasRole(['admin', 'accounts', 'manager']))
                <a data-bs-toggle="collapse" href="#assetMenu" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa fa-boxes-stacked menu-icon"></i>
                    <span class="nav-text flex-grow-1">Asset</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="assetMenu">
                    <a href="{{ route('asset.index') }}" class="sidebar-submenu">
                        <i class="fa fa-desktop menu-icon"></i>
                        <span class="nav-text">All Asset</span>
                    </a>
                    <a href="{{ route('asset_categories.index') }}" class="sidebar-submenu">
                        <i class="fa fa-gear menu-icon"></i>
                        <span class="nav-text">Asset Categories</span>
                    </a>
                    <a href="{{ route('vendors.index') }}" class="sidebar-submenu">
                        <i class="fa fa-handshake menu-icon"></i>
                        <span class="nav-text">Vendors</span>
                    </a>
                    <a href="{{ route('sim-recharges.index') }}" class="sidebar-submenu">
                        <i class="fa fa-bolt menu-icon"></i>
                        <span class="nav-text">SIM Recharges</span>
                    </a>

                    <a data-bs-toggle="collapse" href="#assetMdmSubmenu" class="sidebar-submenu-toggle" role="button"
                        aria-expanded="false">
                        <i class="fa-solid fa-mobile-screen-button menu-icon"></i>
                        <span class="nav-text flex-grow-1">MDM</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse" id="assetMdmSubmenu">
                        <a href="{{ route('policy.index') }}" class="sidebar-submenu">
                            <i class="fa-solid fa-shield-halved menu-icon"></i>
                            <span class="nav-text">Policy</span>
                        </a>
                        <a href="{{ route('policy-param-list.index') }}" class="sidebar-submenu">
                            <i class="fa-solid fa-sliders menu-icon"></i>
                            <span class="nav-text">Policy Param</span>
                        </a>
                        <a href="{{ route('mdm.commands.index') }}" class="sidebar-submenu">
                            <i class="fa-solid fa-terminal menu-icon"></i>
                            <span class="nav-text">Console Command</span>
                        </a>
                    </div>
                </div>
            @endif

            <div class="sidebar-section-label">Support &amp; People</div>

            {{-- Call Review: module id 55 --}}
            @if (in_array(55, $enabledModuleIds) &&
                    auth()->user()->hasRole(['admin', 'employee', 'contractor']))
                <a data-bs-toggle="collapse" href="#collReview" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa fa-phone menu-icon"></i>
                    <span class="nav-text flex-grow-1">Call Review</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="collReview">
                    <a href="{{ route('reviews.index') }}" class="sidebar-submenu">
                        <i class="fa fa-list menu-icon"></i>
                        <span class="nav-text">Call Log</span>
                    </a>

                    @if (auth()->user()->hasRole('admin', 'it admin'))
                        <a href="{{ route('reviews.call_activity_report.index') }}" class="sidebar-submenu">
                            <i class="fa-solid fa-chart-line menu-icon"></i>
                            <span class="nav-text">Activity Report</span>
                        </a>
                        <a href="{{ route('call-review-settings.index') }}" class="sidebar-submenu">
                            <i class="fa fa-gear menu-icon"></i>
                            <span class="nav-text">Settings</span>
                        </a>
                        <a href="{{ route('call-reviewer-user-access.index') }}" class="sidebar-submenu">
                            <i class="fa fa-user-check menu-icon"></i>
                            <span class="nav-text">Reviewer Access</span>
                        </a>
                    @endif
                </div>
            @endif

            {{-- Service Desk: module id 56 --}}
            @if (in_array(56, $enabledModuleIds))
                <a data-bs-toggle="collapse" href="#ticketMenu" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa-solid fa-ticket menu-icon"></i>
                    <span class="nav-text flex-grow-1">Service Desk</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="ticketMenu">
                    @if (auth()->user()->hasRole('admin'))
                        <a href="{{ route('categories.index') }}" class="sidebar-submenu">
                            <i class="fa-solid fa-tags menu-icon"></i>
                            <span class="nav-text">Categories</span>
                        </a>
                        <a href="{{ route('support-groups.index') }}" class="sidebar-submenu">
                            <i class="fa-solid fa-users menu-icon"></i>
                            <span class="nav-text">Support Groups</span>
                        </a>
                    @endif

                    <a href="{{ route('tickets.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-ticket menu-icon"></i>
                        <span class="nav-text">Tickets</span>
                    </a>

                    @if (auth()->user()->hasRole(['admin', 'manager']))
                        <a href="{{ route('sla-policies.index') }}" class="sidebar-submenu">
                            <i class="fa-solid fa-stopwatch menu-icon"></i>
                            <span class="nav-text">SLA Policies</span>
                        </a>

                        <a href="{{ route('group-types.index') }}" class="sidebar-submenu">
                            <i class="fa-solid fa-folder-tree menu-icon"></i>
                            <span class="nav-text">Group Types</span>
                        </a>
                    @endif
                    <a href="{{ route('watchers.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-eye menu-icon"></i>
                        <span class="nav-text">Watchers</span>
                    </a>
                </div>
            @endif



            {{-- HR CORNER MAIN MENU --}}
            @if (auth()->user()->hasRole(['admin', 'hr']))
                <a data-bs-toggle="collapse" href="#hrCornerMenu" class="sidebar-link" role="button"
                    aria-expanded="{{ request()->routeIs(
                        'onboarding.initiate.*',
                        'onboarding.tasks.*',
                        'onboarding.task-template.*',
                        'user-resignations.*',
                        'user-offboarding-tasks.*',
                        'resignation-reasons.*',
                        'offboarding-task-templates.*',
                        'branches.*',
                        'branch-transfer-requests.*',
                        'policy.*',
                        'policy-acceptance.*',
                        'user_violations.*',
                        'designation-master.*',
                    )
                        ? 'true'
                        : 'false' }}"
                    aria-controls="hrCornerMenu">

                    <i class="fa-solid fa-user-tie menu-icon"></i>
                    <span class="nav-text flex-grow-1">HR Corner</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse {{ request()->routeIs(
                    'onboarding.initiate.*',
                    'onboarding.tasks.*',
                    'onboarding.task-template.*',
                    'user-resignations.*',
                    'user-offboarding-tasks.*',
                    'resignation-reasons.*',
                    'offboarding-task-templates.*',
                    'branches.*',
                    'branch-transfer-requests.*',
                    'policy.*',
                    'policy-acceptance.*',
                    'user_violations.*',
                    'designation-master.*',
                )
                    ? 'show'
                    : '' }}"
                    id="hrCornerMenu">

                    {{-- 1. ONBOARDING --}}
                    <a data-bs-toggle="collapse" href="#onboardingMenu" class="sidebar-submenu-toggle" role="button"
                        aria-expanded="{{ request()->routeIs('onboarding.initiate.*', 'onboarding.tasks.*', 'onboarding.task-template.*')
                            ? 'true'
                            : 'false' }}"
                        aria-controls="onboardingMenu">

                        <i class="fa-solid fa-user-plus menu-icon"></i>
                        <span class="nav-text flex-grow-1">Onboarding</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse {{ request()->routeIs('onboarding.initiate.*', 'onboarding.tasks.*', 'onboarding.task-template.*')
                        ? 'show'
                        : '' }}"
                        id="onboardingMenu">

                        <a href="{{ route('onboarding.initiate.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('onboarding.initiate.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-user-check menu-icon"></i>
                            <span class="nav-text">Track</span>
                        </a>

                        <a href="{{ route('onboarding.tasks.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('onboarding.tasks.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-list-check menu-icon"></i>
                            <span class="nav-text">Report</span>
                        </a>

                        <a href="{{ route('onboarding.task-template.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('onboarding.task-template.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-lines menu-icon"></i>
                            <span class="nav-text">Task Template</span>
                        </a>

                    </div>

                    {{-- 2. OFFBOARDING --}}
                    <a data-bs-toggle="collapse" href="#offboardingMenu" class="sidebar-submenu-toggle" role="button"
                        aria-expanded="{{ request()->routeIs(
                            'user-resignations.*',
                            'user-offboarding-tasks.*',
                            'resignation-reasons.*',
                            'offboarding-task-templates.*',
                        )
                            ? 'true'
                            : 'false' }}"
                        aria-controls="offboardingMenu">

                        <i class="fa-solid fa-user-minus menu-icon"></i>
                        <span class="nav-text flex-grow-1">Offboarding</span>
                        <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                    </a>

                    <div class="collapse {{ request()->routeIs(
                        'user-resignations.*',
                        'user-offboarding-tasks.*',
                        'resignation-reasons.*',
                        'offboarding-task-templates.*',
                    )
                        ? 'show'
                        : '' }}"
                        id="offboardingMenu">

                        <a href="{{ route('user-resignations.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('user-resignations.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-person-walking-arrow-right menu-icon"></i>
                            <span class="nav-text">User Resignation</span>
                        </a>

                        <a href="{{ route('user-offboarding-tasks.index') }}"
                            class="sidebar-submenu {{ request()->routeIs('user-offboarding-tasks.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-list-check menu-icon"></i>
                            <span class="nav-text">Offboarding Tasks</span>
                        </a>

                        {{-- SETTINGS: ADMIN AND HR --}}
                        <a data-bs-toggle="collapse" href="#offboardingSettingsMenu" class="sidebar-submenu-toggle"
                            role="button"
                            aria-expanded="{{ request()->routeIs('resignation-reasons.*', 'offboarding-task-templates.*') ? 'true' : 'false' }}"
                            aria-controls="offboardingSettingsMenu">

                            <i class="fa-solid fa-gear menu-icon"></i>
                            <span class="nav-text flex-grow-1">Settings</span>
                            <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                        </a>

                        <div class="collapse {{ request()->routeIs('resignation-reasons.*', 'offboarding-task-templates.*') ? 'show' : '' }}"
                            id="offboardingSettingsMenu">

                            <a href="{{ route('resignation-reasons.index') }}"
                                class="sidebar-submenu {{ request()->routeIs('resignation-reasons.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-file-circle-xmark menu-icon"></i>
                                <span class="nav-text">Resignation Reasons</span>
                            </a>

                            <a href="{{ route('offboarding-task-templates.index') }}"
                                class="sidebar-submenu {{ request()->routeIs('offboarding-task-templates.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-list-check menu-icon"></i>
                                <span class="nav-text">Offboarding Task Template</span>
                            </a>

                        </div>
                    </div>

                    {{-- 3. HR CORNER KE EXISTING OPTIONS --}}

                    <a href="{{ route('branches.index') }}"
                        class="sidebar-submenu {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-code-branch menu-icon"></i>
                        <span class="nav-text">Branches</span>
                    </a>

                    <a href="{{ route('branch-transfer-requests.index') }}"
                        class="sidebar-submenu {{ request()->routeIs('branch-transfer-requests.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-code-branch menu-icon"></i>
                        <span class="nav-text">Transfer</span>
                    </a>

                    <a href="{{ route('policy.index') }}"
                        class="sidebar-submenu {{ request()->routeIs('policy.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-lines menu-icon"></i>
                        <span class="nav-text">Policies</span>
                    </a>

                    <a href="{{ route('policy-acceptance.index') }}"
                        class="sidebar-submenu {{ request()->routeIs('policy-acceptance.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-signature menu-icon"></i>
                        <span class="nav-text">Policy Acceptance</span>
                    </a>

                    <a href="{{ route('hr-documents.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-file-invoice menu-icon"></i>
                        <span class="nav-text">HR Documents</span>
                    </a>

                    <a href="{{ route('hr-documents.templates') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-file-code menu-icon"></i>
                        <span class="nav-text">Doc Templates</span>
                    </a>
                    <a href="{{ route('hr-documents.types') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-tags menu-icon"></i>
                        <span class="nav-text">Doc Types</span>
                    </a>

                    <a href="{{ route('doc-library.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-folder-open menu-icon"></i>
                        <span class="nav-text">Doc Library</span>
                    </a>

                    <a href="{{ route('user_violations.index') }}"
                        class="sidebar-submenu {{ request()->routeIs('user_violations.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-triangle-exclamation menu-icon"></i>
                        <span class="nav-text">Violations</span>
                    </a>

                    <a href="{{ route('designation-master.index') }}"
                        class="sidebar-submenu {{ request()->routeIs('designation-master.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-id-badge menu-icon"></i>
                        <span class="nav-text">Designation Master</span>
                    </a>

                </div>
            @endif


            {{-- UNIView: module id 73 --}}
            @if (in_array(73, $enabledModuleIds) &&
                    auth()->user()->hasRole(['admin', 'manager']))
                <a data-bs-toggle="collapse" href="#univiewMenu" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa-solid fa-eye menu-icon"></i>
                    <span class="nav-text flex-grow-1">UNIView</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="univiewMenu">
                    <a href="{{ route('uniview.overview') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-gauge-high menu-icon"></i>
                        <span class="nav-text">Overview</span>
                    </a>

                    <a href="{{ route('uniview.user-mappings') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-users-gear menu-icon"></i>
                        <span class="nav-text">User Mappings</span>
                    </a>

                    <a href="{{ route('uniview.livestream') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-tower-broadcast text-danger menu-icon"></i>
                        <span class="nav-text">Live Stream</span>
                    </a>
                    <a href="{{ route('uniview.screenshots') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-image menu-icon"></i>
                        <span class="nav-text">Screenshots</span>
                    </a>
                    <a href="{{ route('uniview.browser-activity') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-globe menu-icon"></i>
                        <span class="nav-text">Browser & Web</span>
                    </a>
                    <a href="{{ route('uniview.app-activity') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-window-restore menu-icon"></i>
                        <span class="nav-text">App & Software</span>
                    </a>
                    <a href="{{ route('desktop-settings.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-desktop menu-icon"></i>
                        <span class="nav-text">Settings</span>
                    </a>
                </div>
            @endif

        @endauth

        {{-- Settings --}}
        @auth
            @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('it admin'))
                <a data-bs-toggle="collapse" href="#settingGeneralMenu" class="sidebar-link" role="button"
                    aria-expanded="false">
                    <i class="fa-solid fa-gears menu-icon"></i>
                    <span class="nav-text flex-grow-1">Settings</span>
                    <i class="fa-solid fa-chevron-down ms-auto arrow-icon"></i>
                </a>

                <div class="collapse" id="settingGeneralMenu">
                    <a href="{{ route('teams.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-users menu-icon"></i>
                        <span class="nav-text">Team Management</span>
                    </a>
                    <a href="{{ route('invoice-settings.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-circle-dot menu-icon"></i>
                        <span class="nav-text">Invoice Settings</span>
                    </a>
                    <a href="{{ route('mobile-app-user-devices.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-mobile menu-icon"></i>
                        <span class="nav-text">Mobile Devices</span>
                    </a>
                    <a href="{{ route('customers.index') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-building menu-icon"></i>
                        <span class="nav-text">Customer</span>
                    </a>
                    <a href="{{ route('customer-setting.edit') }}" class="sidebar-submenu">
                        <i class="fa-solid fa-gear menu-icon"></i>
                        <span class="nav-text">System Settings</span>
                    </a>
                </div>
            @endif
        @endauth

        <!--{{-- API Documentation: module id 75 --}}-->
        <!--@if (in_array(75, $enabledModuleIds))
-->
        <!--    <a href="https://attenz.in/docs/api#/" target="_blank" rel="noopener noreferrer" class="sidebar-link">-->
        <!--        <i class="fa-solid fa-book menu-icon"></i>-->
        <!--        <span class="nav-text flex-grow-1">API Documentation</span>-->
        <!--        <i class="fa fa-arrow-up-right-from-square ms-auto arrow-icon small"></i>-->
        <!--    </a>-->
        <!--
@endif-->


        {{-- API Documentation: Only Admin --}}
        @if (in_array(75, $enabledModuleIds) && auth()->check() && auth()->user()->hasRole('admin'))
            <a href="https://attenz.in/docs/api#/" target="_blank" rel="noopener noreferrer" class="sidebar-link">

                <i class="fa-solid fa-book menu-icon"></i>
                <span class="nav-text flex-grow-1">API Documentation</span>
                <i class="fa fa-arrow-up-right-from-square ms-auto arrow-icon small"></i>
            </a>
        @endif

    </div>

    {{-- Bottom Company Card --}}
    @auth
        <div class="sidebar-footer-company">
            <a href="{{ route('dashboard.index') }}" class="sidebar-company-card">
                <span class="sidebar-company-icon">
                    <i class="fa-solid fa-building"></i>
                </span>
                <span class="sidebar-company-meta">
                    <small>Company</small>
                    <strong>{{ session('tenant_config.company_name') ?? 'UNI Business Solutions' }}</strong>
                </span>
                <i class="fa-solid fa-chevron-right sidebar-company-arrow text-secondary" style="font-size: 11px;"></i>
            </a>
        </div>
    @endauth

</aside>
