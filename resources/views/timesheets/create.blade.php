@extends('layouts.app')

@section('title', 'Create Timesheet | Unibs Tools')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

<style>
    /* Enterprise Timesheet Create UI */
    .ts-page-wrap {
        max-width: 1460px;
        margin: 0 auto;
        padding: 10px 4px 28px;
    }

    .ts-header-card {
        background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
        border-radius: 18px;
        padding: 20px 26px;
        color: #ffffff;
        box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);
        margin-bottom: 18px;
    }

    .ts-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.24);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #ffffff;
        flex-shrink: 0;
    }

    .ts-back-btn {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #ffffff;
        border-radius: 10px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }

    .ts-back-btn:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    .ts-main-card {
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .ts-week-toolbar {
        background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
        border: 1px solid #dbeafe;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 22px;
    }

    .ts-week-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        padding: 7px 14px;
        font-size: 13px;
        color: #334155;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.06);
    }

    /* Searchable NaukriMitr task dropdown */
    .task-row .select2-container {
        width: 100% !important;
    }

    .task-row .select2-container--default .select2-selection--single {
        height: 40px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        display: flex;
        align-items: center;
        background: #ffffff;
    }

    .task-row .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px;
        padding-left: 12px;
        padding-right: 30px;
        font-size: 13.5px;
        color: #1e293b;
    }

    .task-row .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px;
        right: 6px;
    }

    .task-row .select2-container--default.select2-container--focus .select2-selection--single,
    .task-row .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .select2-dropdown {
        border-color: #93c5fd;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.10);
    }

    .select2-search--dropdown .select2-search__field {
        padding: 7px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        outline: none;
    }

    .select2-results__option {
        font-size: 13.5px;
    }

    .task-row .form-control,
    .task-row .form-select {
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 13.5px;
        color: #1e293b;
        min-height: 40px;
    }

    .task-row .form-control:focus,
    .task-row .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .working-time-label {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 5px;
    }

    .working-time-box {
        display: flex;
        gap: 8px;
        width: 100%;
    }

    .time-field {
        position: relative;
        flex: 1;
        min-width: 0;
    }

    .time-field select {
        width: 100%;
        height: 40px;
        padding: 0 38px 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background-color: #fff;
        font-size: 13.5px;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
    }

    .time-field select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        outline: none;
    }

    .time-unit {
        position: absolute;
        right: 26px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        pointer-events: none;
        background: #fff;
    }

    /* Day Cards */
    .day-card {
        border: 1px solid #dbe3ef !important;
        border-left: 4px solid #2563eb !important;
        border-radius: 14px !important;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.035);
        transition: box-shadow 0.18s ease;
    }

    .day-card:hover {
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
    }

    .day-card .card-header {
        background: linear-gradient(90deg, #f8fafc 0%, #eff6ff 100%);
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 16px !important;
    }

    .day-card .task-container {
        background: #fbfcfe;
        padding: 16px;
    }

    .task-row {
        background: #ffffff;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 16px 48px 16px 16px !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.025);
    }

    .remove-task {
        cursor: pointer;
        z-index: 5;
        top: 12px !important;
        right: 12px !important;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }

    .remove-task:hover {
        background: #fee2e2;
        opacity: 1;
        transform: scale(1.05);
    }

    .add-task {
        border-radius: 9px;
        font-weight: 600;
        padding: 6px 14px;
        border-style: dashed;
    }

    .day-total {
        font-size: 13.5px;
        font-weight: 700;
        color: #1d4ed8;
    }

    #weekTotal {
        font-size: 20px;
        font-weight: 800;
    }

    .day-header-inline {
        display: flex;
        align-items: center;
        flex-wrap: nowrap !important;
        gap: 14px;
        min-width: 0;
        overflow-x: auto;
        white-space: nowrap;
    }

    .day-header-inline .day-date {
        flex: 0 0 auto;
        white-space: nowrap;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }

    .attendance-summary {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 1 0 auto;
        flex-wrap: nowrap !important;
        gap: 10px;
        min-width: max-content;
        margin: 0 !important;
        padding: 0 !important;
        background: transparent;
        border: 0;
        white-space: nowrap;
    }

    .attendance-summary .summary-item {
        display: inline-flex;
        align-items: center;
        flex: 0 0 auto;
        gap: 6px;
        min-width: max-content;
        white-space: nowrap;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 4px 10px;
    }

    .attendance-summary .summary-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
        display: inline;
        margin: 0;
        white-space: nowrap;
    }

    .attendance-summary .summary-value {
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
        display: inline;
        white-space: nowrap;
    }

    .attendance-summary .effort-limit-message {
        display: none;
        flex: 0 0 auto;
        margin: 0;
        color: #dc3545;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .attendance-summary.effort-exceeded .effort-limit-message {
        display: block;
    }

    .day-header-inline .day-total-wrap {
        flex: 0 0 auto;
        white-space: nowrap;
        font-size: 12.5px;
        margin-left: auto;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 4px 11px;
        color: #1e40af;
    }

    .day-card.effort-exceeded {
        border-color: #dc3545 !important;
        border-left-color: #dc3545 !important;
    }

    .attendance-summary.effort-exceeded {
        background: #fff0f0;
        border-radius: 8px;
        padding: 3px 8px !important;
    }

    .effort-limit-message {
        color: #dc3545;
        font-size: 13px;
        font-weight: 600;
        margin-top: 8px;
    }

    .subactivity-select.is-invalid,
    .task-select.is-invalid {
        border-color: #dc3545 !important;
    }

    .task-select {
        min-width: 0;
    }

    .task-api-error {
        display: none;
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .validation-summary {
        display: none;
        padding: 12px 16px;
        margin-bottom: 16px;
        color: #842029;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
    }

    .ts-footer-bar {
        background: linear-gradient(90deg, #f8fafc 0%, #eff6ff 100%);
        border: 1px solid #dbeafe;
        border-radius: 14px;
        padding: 14px 20px;
    }

    @media (max-width: 767.98px) {
        .day-header-inline {
            gap: 10px;
        }

        .attendance-summary {
            gap: 8px;
        }
    }
</style>

<div class="container-fluid ts-page-wrap">

    @include('partials.message')

    <div class="ts-header-card d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="ts-header-icon">
                <i class="fa-solid fa-calendar-week"></i>
            </span>
            <div>
                <h4 class="mb-0 fw-bold text-white">New Weekly Timesheet</h4>
                <small style="color: rgba(255,255,255,0.82);">Log daily tasks, project hours, and attendance-aligned work efforts</small>
            </div>
        </div>

        <a href="{{ route('timesheets.index') }}" class="ts-back-btn">
            <i class="fa fa-arrow-left"></i> Back to Timesheets
        </a>
    </div>

    <div class="card ts-main-card border-0">
        <div class="card-body p-3 p-md-4">

            <div class="ts-week-toolbar d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div>
                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 13px;">
                        Pick any date within the week
                    </label>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <input type="date"
                               id="weekPicker"
                               class="form-control"
                               style="width: 220px; border-radius: 9px; border-color: #cbd5e1;">

                        <button type="button"
                                id="copyPreviousWeek"
                                class="btn btn-outline-primary fw-semibold"
                                style="border-radius: 9px;">
                            <i class="fa fa-copy me-1"></i>
                            Copy from previous week
                        </button>
                    </div>
                </div>

                <div class="ts-week-pill">
                    <i class="fa-regular fa-calendar text-primary"></i>
                    <span>Selected Week: <strong id="weekRange" class="text-primary">-</strong></span>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('timesheets.store') }}"
                  id="timesheetForm">

                @csrf

                <input type="hidden" name="week_start" id="weekStart">
                <input type="hidden" name="week_end" id="weekEnd">

                <div id="validationSummary" class="validation-summary"></div>

                <div id="timesheetDays"></div>

                <div class="mb-4 mt-3">
                    <label class="form-label fw-semibold text-dark">
                        <i class="fa-regular fa-comment-dots text-primary me-1"></i> Overall Remarks
                    </label>

                    <textarea name="user_remarks"
                              class="form-control"
                              style="border-radius: 11px; border-color: #cbd5e1;"
                              placeholder="Add weekly summary or notes (optional)..."
                              rows="3">{{ old('user_remarks') }}</textarea>
                </div>

                <div class="ts-footer-bar d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted fw-semibold">Week Total:</span>
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-3" id="weekTotal">00 H 00 M</span>
                    </div>

                    <button type="submit" class="btn btn-success fw-semibold px-4 py-2 shadow-sm" style="border-radius: 10px;">
                        <i class="fa-solid fa-save me-1"></i>
                        Save Timesheet
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
   const projects = {{ Js::from($projects ?? []) }};
const customers = {{ Js::from($customers ?? []) }};
const attendanceMetrics = {{ Js::from($attendanceMetrics ?? []) }};
const approvedLeaves = {{ Js::from($approvedLeaves ?? []) }};
const isContractor = @json(auth()->user()->hasRole('contractor'));

    /*
    |--------------------------------------------------------------------------
    | Date helpers
    |--------------------------------------------------------------------------
    */

    function parseDate(dateString) {
        const [year, month, day] = dateString.split('-').map(Number);
        return new Date(year, month - 1, day);
    }

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function displayDate(date) {
        return date.toLocaleDateString('en-GB', {
            weekday: 'long',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    /*
    |--------------------------------------------------------------------------
    | Time helpers
    |--------------------------------------------------------------------------
    */

    function formatTime(hours, minutes) {
        return String(hours).padStart(2, '0') +
            ' H ' +
            String(minutes).padStart(2, '0') +
            ' M';
    }

    function formatMinutes(totalMinutes) {
        const minutes = Math.max(0, Math.round(totalMinutes));

        return formatTime(
            Math.floor(minutes / 60),
            minutes % 60
        );
    }

    function decimalHoursToMinutes(value) {
        return Math.max(0, Math.round((Number(value) || 0) * 60));
    }

    /*
    |--------------------------------------------------------------------------
    | Week picker: Monday to Sunday
    |--------------------------------------------------------------------------
    */

    $('#weekPicker').on('change', function () {
        buildWeek(this.value);
    });

    function buildWeek(selectedDate) {
        if (!selectedDate) return;

        const date = parseDate(selectedDate);
        const dayNumber = date.getDay() || 7;

        date.setDate(date.getDate() - dayNumber + 1);

        const start = new Date(date);
        const end = new Date(date);

        end.setDate(start.getDate() + 6);

        document.getElementById('weekStart').value = formatDate(start);
        document.getElementById('weekEnd').value = formatDate(end);

        document.getElementById('weekRange').textContent =
            formatDate(start) + ' → ' + formatDate(end);

        document.getElementById('timesheetDays').innerHTML = '';
        hideValidation();

        for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
            addDayCard(new Date(d));
        }

        calculateTotals();
    }

    /*
    |--------------------------------------------------------------------------
    | Day card
    |--------------------------------------------------------------------------
    */

    function addDayCard(date) {
        const iso = formatDate(date);

        if (document.querySelector(`[data-day="${iso}"]`)) {
            return;
        }

        document.getElementById('timesheetDays').insertAdjacentHTML(
            'beforeend',
            `
            <div class="card mb-3 day-card" data-day="${iso}">

                <div class="card-header day-header-inline">
                    <strong class="day-date">${displayDate(date)}</strong>

                    <div class="attendance-summary"
                         data-attendance-minutes="0"
                         data-summary-ready="1">

                        <div class="summary-item">
                            <span class="summary-label">Average Attendance</span>
                            <span class="summary-value attendance-value">-</span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">On Duty Hours</span>
                            <span class="summary-value on-duty-value">-</span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">WFH</span>
                            <span class="summary-value wfh-value">-</span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Leave</span>
                            <span class="summary-value leave-value">-</span>
                        </div>

                        <div class="effort-limit-message"></div>
                    </div>

                    <span class="day-total-wrap">
                        Day total: <strong class="day-total">00 H 00 M</strong>
                    </span>
                </div>

                <div class="card-body task-container">
                    ${taskRowTemplate(iso)}

                    <button type="button"
                            class="btn btn-outline-primary btn-sm mt-2 add-task">
                        <i class="fa fa-plus"></i>
                        Add Task
                    </button>
                </div>

            </div>
            `
        );

        initializeTaskSearchDropdowns(
            document.querySelector(`[data-day="${iso}"]`)
        );

        loadDaySummary(iso);
    }

    /*
    |--------------------------------------------------------------------------
    | Load daily attendance, On Duty, WFH and Leave
    |--------------------------------------------------------------------------
    */

    function loadDaySummary(date) {
        const card = document.querySelector(`[data-day="${date}"]`);

        if (!card) return;

        const summary = card.querySelector('.attendance-summary');
        const metric = attendanceMetrics[date] || null;

        const attendanceMinutes = metric
            ? decimalHoursToMinutes(metric.avg_hours)
            : 0;

        const dutyMinutes = metric
            ? decimalHoursToMinutes(metric.on_duty_hours)
            : 0;

        const wfhMinutes = metric
            ? decimalHoursToMinutes(metric.wfh_hours)
            : 0;

        summary.dataset.attendanceMinutes = String(attendanceMinutes);
        summary.dataset.summaryReady = '1';

        // Average Attendance
        summary.querySelector('.attendance-value').textContent = metric
            ? formatMinutes(attendanceMinutes)
            : 'No record';

        // On Duty Hours
        summary.querySelector('.on-duty-value').textContent = metric
            ? formatMinutes(dutyMinutes)
            : 'No record';

        // WFH Hours — this assignment was missing
        summary.querySelector('.wfh-value').textContent = metric
            ? formatMinutes(wfhMinutes)
            : 'No record';

        // Approved Leave
        const dayLeaves = approvedLeaves.filter(leave =>
            String(leave.start_date || '').substring(0, 10) <= date &&
            String(leave.end_date || '').substring(0, 10) >= date
        );

        const leaveText = dayLeaves.map(leave => {
            const type = escapeHtml(leave.type || 'Leave');

            const duration = leave.duration
                ? ` (${escapeHtml(leave.duration)})`
                : '';

            return type + duration;
        }).join(', ');

        summary.querySelector('.leave-value').textContent =
            leaveText || 'None';

        calculateTotals();
    }

    /*
    |--------------------------------------------------------------------------
    | Dropdown options
    |--------------------------------------------------------------------------
    */

    function projectOptions(selectedId = '') {
        let html = '<option value="">Project</option>';

        projects.forEach(project => {
            html += `
                <option value="${project.id}"
                    ${String(project.id) === String(selectedId) ? 'selected' : ''}>
                    ${escapeHtml(project.name)}
                </option>
            `;
        });

        return html;
    }

    function customerOptions(selectedId = '') {
        let html = '<option value="">Customer</option>';

        customers.forEach(customer => {
            html += `
                <option value="${customer.id}"
                    ${String(customer.id) === String(selectedId) ? 'selected' : ''}>
                    ${escapeHtml(customer.customer)}
                </option>
            `;
        });

        return html;
    }

    function getActivities(projectId) {
        const project = projects.find(
            p => String(p.id) === String(projectId)
        );

        return project && Array.isArray(project.activities)
            ? project.activities
            : [];
    }

    function getSubActivities(projectId, activityId) {
        const project = projects.find(
            p => String(p.id) === String(projectId)
        );

        if (!project) return [];

        const activity = (project.activities || []).find(
            a => String(a.id) === String(activityId)
        );

        return activity && Array.isArray(activity.sub_activities)
            ? activity.sub_activities
            : [];
    }

    function activityOptions(projectId, selectedId = '') {
        let html = '<option value="">Activity</option>';

        getActivities(projectId).forEach(activity => {
            html += `
                <option value="${activity.id}"
                    ${String(activity.id) === String(selectedId) ? 'selected' : ''}>
                    ${escapeHtml(activity.name)}
                </option>
            `;
        });

        return html;
    }

    function subActivityOptions(projectId, activityId, selectedId = '') {
        let html = '<option value="">Sub Activity</option>';

        getSubActivities(projectId, activityId).forEach(sub => {
            html += `
                <option value="${sub.id}"
                    ${String(sub.id) === String(selectedId) ? 'selected' : ''}>
                    ${escapeHtml(sub.name)}
                </option>
            `;
        });

        return html;
    }

    /*
    |--------------------------------------------------------------------------
    | NaukriMitr tasks
    |--------------------------------------------------------------------------
    */

    const naukriMitrTasksUrl = @json(route('naukri-mitr.tasks'));
    let naukriMitrTasks = [];
    let naukriMitrTasksLoaded = false;
    let naukriMitrTasksLoading = false;

    /*
     * Supports both controller response formats:
     * 1. { status: true, data: { success: true, data: [...] } }
     * 2. { status: true, data: [...] }
     */
    function normalizeNaukriMitrTasks(payload) {
        const possibleRows = [
            payload?.data?.data,
            payload?.data,
            payload?.tasks,
            payload?.data?.tasks
        ];

        const taskRows = possibleRows.find(Array.isArray);

        if (!taskRows) {
            console.error('Unexpected NaukriMitr task response structure:', payload);
            return [];
        }

        return taskRows
            .filter(item =>
                item &&
                (item.TaskID !== undefined && item.TaskID !== null ||
                 item.task_id !== undefined && item.task_id !== null ||
                 item.id !== undefined && item.id !== null)
            )
            .map(item => ({
                id: String(item.TaskID ?? item.task_id ?? item.id),
                title: String(item.TaskTitle ?? item.task_title ?? item.title ?? 'Untitled task')
            }));
    }

    function taskOptions(selectedId = '') {
        let html = '<option value="">Select Task</option>';

        naukriMitrTasks.forEach(task => {
            html += `
                <option value="${escapeHtml(task.id)}"
                    ${String(task.id) === String(selectedId) ? 'selected' : ''}>
                    ${escapeHtml(task.id)} - ${escapeHtml(task.title)}
                </option>
            `;
        });

        return html;
    }

    // Initialize Select2 on task dropdowns so users can search by Task ID or title.
    function initializeTaskSearchDropdowns(scope = document) {
        if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2) {
            console.error('Select2 is not loaded. Check the Select2 CDN and jQuery load order.');
            return;
        }

        const $scope = jQuery(scope);

        $scope.find('.task-select').addBack('.task-select').each(function () {
            const $select = jQuery(this);

            if ($select.hasClass('select2-hidden-accessible')) {
                return;
            }

            $select.select2({
                width: '100%',
                placeholder: 'Search task by ID or title',
                allowClear: true,
                minimumResultsForSearch: 0
            });
        });
    }

    function refreshTaskDropdowns() {
        document.querySelectorAll('.task-select').forEach(select => {
            const selectedId =
                select.value || select.dataset.selectedTaskId || '';

            // Destroy Select2 before replacing the option list.
            if (window.jQuery && jQuery.fn && jQuery.fn.select2 &&
                jQuery(select).hasClass('select2-hidden-accessible')) {
                jQuery(select).select2('destroy');
            }

            select.innerHTML = taskOptions(selectedId);
            select.dataset.selectedTaskId = '';
        });

        initializeTaskSearchDropdowns();
    }

    function showTaskApiError(message) {
        document.querySelectorAll('.task-api-error').forEach(element => {
            element.textContent = message;
            element.style.display = 'block';
        });
    }

    function clearTaskApiErrors() {
        document.querySelectorAll('.task-api-error').forEach(element => {
            element.textContent = '';
            element.style.display = 'none';
        });
    }

    async function loadNaukriMitrTasks(forceReload = false) {
        if (naukriMitrTasksLoading) return;

        if (naukriMitrTasksLoaded && !forceReload) {
            refreshTaskDropdowns();
            return;
        }

        naukriMitrTasksLoading = true;
        clearTaskApiErrors();

        try {
            const response = await fetch(naukriMitrTasksUrl, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const responseText = await response.text();
            let payload = {};

            try {
                payload = responseText ? JSON.parse(responseText) : {};
            } catch (parseError) {
                console.error('NaukriMitr endpoint returned non-JSON response.');
                throw new Error(
                    `Task endpoint returned invalid JSON (HTTP ${response.status}).`
                );
            }

            // Safe diagnostics: do not log credentials or bearer tokens.
            console.info('NaukriMitr task endpoint status:', response.status);

            if (response.status === 401) {
                throw new Error(
                    'AttenZ authentication failed (401). Please sign in again or check the API route authentication.'
                );
            }

            if (response.status === 403) {
                throw new Error(
                    'You are not authorized to access the task list (403).'
                );
            }

            if (!response.ok) {
                throw new Error(
                    payload.message ||
                    payload.error ||
                    `Unable to fetch tasks (HTTP ${response.status}).`
                );
            }

            if (payload.status === false || payload.success === false) {
                throw new Error(
                    payload.message || 'NaukriMitr task request was unsuccessful.'
                );
            }

            naukriMitrTasks = normalizeNaukriMitrTasks(payload);
            naukriMitrTasksLoaded = true;
            refreshTaskDropdowns();

            if (naukriMitrTasks.length === 0) {
                showTaskApiError('No tasks found for your registered email.');
            }
        } catch (error) {
            console.error('Unable to load NaukriMitr tasks:', error);
            showTaskApiError(error.message || 'Unable to load tasks.');
        } finally {
            naukriMitrTasksLoading = false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Task row
    |--------------------------------------------------------------------------
    */

    function taskRowTemplate(day, row = {}) {
        const hours = row.hours ?? '';
        const minutes = row.minutes ?? '';

        // let hourOptions = '<option value="">00</option>';
        let hourOptions = '';

        for (let h = 0; h <= 24; h++) {
            hourOptions += `
                <option value="${h}"
                    ${String(hours) === String(h) ? 'selected' : ''}>
                    ${String(h).padStart(2, '0')}
                </option>
            `;
        }

        // let minuteOptions = '<option value="">00</option>';
        let minuteOptions = '';

        for (let m = 0; m < 60; m++) {
            minuteOptions += `
                <option value="${m}"
                    ${String(minutes) === String(m) ? 'selected' : ''}>
                    ${String(m).padStart(2, '0')}
                </option>
            `;
        }

        return `
        <div class="task-row border rounded p-3 mb-3 position-relative">

            <span class="remove-task text-danger position-absolute top-0 end-0 p-2">
                <i class="fa fa-trash"></i>
            </span>

            <div class="row g-3 align-items-start">

                <div class="col-md-3">
                    <select name="tasks[${day}][project_id][]"
                            class="form-select project-select">
                        ${projectOptions(row.project_id)}
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="tasks[${day}][activity_id][]"
                            class="form-select activity-select">
                        ${activityOptions(row.project_id, row.activity_id)}
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="tasks[${day}][sub_activity_id][]"
                            class="form-select subactivity-select">
                        ${subActivityOptions(
                            row.project_id,
                            row.activity_id,
                            row.sub_activity_id
                        )}
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="tasks[${day}][task_id][]"
                            class="form-select task-select"
                            data-selected-task-id="${escapeHtml(row.task_id ?? '')}">
                        ${taskOptions(row.task_id)}
                    </select>
                    <small class="task-api-error"></small>
                </div>

                <div class="col-md-4">
                    <label class="working-time-label">Customer</label>
                    <select name="tasks[${day}][customer_id][]"
                            class="form-select customer-select">
                        ${customerOptions(row.customer_id)}
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="working-time-label">Request ID</label>
                    <input type="text"
                           name="tasks[${day}][request_id][]"
                           class="form-control"
                           placeholder="Request ID"
                           value="${escapeHtml(row.request_id ?? '')}">
                </div>

                <div class="col-md-4">
                    <label class="working-time-label">Working Time</label>

                    <div class="working-time-box">
                        <div class="time-field">
                            <select name="tasks[${day}][hours][]"
                                    class="form-select hours-input">
                                ${hourOptions}
                            </select>
                            <span class="time-unit">H</span>
                        </div>

                        <div class="time-field">
                            <select name="tasks[${day}][minutes][]"
                                    class="form-select minutes-input">
                                ${minuteOptions}
                            </select>
                            <span class="time-unit">M</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mt-2">
                    <textarea name="tasks[${day}][description][]"
                              class="form-control"
                              placeholder="Description">${escapeHtml(row.description ?? '')}</textarea>
                </div>

            </div>
        </div>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | Add and remove task rows
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {
        const addButton = event.target.closest('.add-task');

        if (addButton) {
            const card = addButton.closest('.day-card');

            addButton.insertAdjacentHTML(
                'beforebegin',
                taskRowTemplate(card.dataset.day)
            );

            initializeTaskSearchDropdowns(
                addButton.previousElementSibling
            );

            calculateTotals();
            return;
        }

        const removeButton = event.target.closest('.remove-task');

        if (removeButton) {
            removeButton.closest('.task-row').remove();
            calculateTotals();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Project / activity changes
    |--------------------------------------------------------------------------
    */

    document.addEventListener('change', function (event) {
        const row = event.target.closest('.task-row');

        if (!row) return;

        if (event.target.classList.contains('project-select')) {
            const projectId = event.target.value;

            row.querySelector('.activity-select').innerHTML =
                activityOptions(projectId);

            row.querySelector('.subactivity-select').innerHTML =
                '<option value="">Sub Activity</option>';

            row.querySelector('.subactivity-select')
                .classList.remove('is-invalid');
        }

        if (event.target.classList.contains('activity-select')) {
            const projectId = row.querySelector('.project-select').value;
            const activityId = event.target.value;

            row.querySelector('.subactivity-select').innerHTML =
                subActivityOptions(projectId, activityId);

            row.querySelector('.subactivity-select')
                .classList.remove('is-invalid');
        }

        if (event.target.classList.contains('subactivity-select')) {
            event.target.classList.remove('is-invalid');
        }

        if (
            event.target.classList.contains('hours-input') ||
            event.target.classList.contains('minutes-input')
        ) {
            checkSubActivityRequirement(row);
            calculateTotals();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Check whether Sub Activity is required
    |--------------------------------------------------------------------------
    */

    function checkSubActivityRequirement(row) {
        if (!row) return;

        const hours = parseInt(
            row.querySelector('.hours-input')?.value || 0,
            10
        );

        const minutes = parseInt(
            row.querySelector('.minutes-input')?.value || 0,
            10
        );

        const subActivity = row.querySelector('.subactivity-select');

        if (!subActivity) return;

        if ((hours * 60) + minutes > 0 && !subActivity.value) {
            subActivity.classList.add('is-invalid');
        } else {
            subActivity.classList.remove('is-invalid');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate totals and update daily effort warnings
    |--------------------------------------------------------------------------
    */

    function calculateTotals() {
        let weekTotalMinutes = 0;

        document.querySelectorAll('.day-card').forEach(card => {
            let dayMinutes = 0;

            card.querySelectorAll('.task-row').forEach(row => {
                const hours = parseInt(
                    row.querySelector('.hours-input')?.value || 0,
                    10
                );

                const minutes = parseInt(
                    row.querySelector('.minutes-input')?.value || 0,
                    10
                );

                dayMinutes += (hours * 60) + minutes;
            });

            weekTotalMinutes += dayMinutes;

            const dayTotal = card.querySelector('.day-total');

            if (dayTotal) {
                dayTotal.textContent = formatMinutes(dayMinutes);
            }

            updateDailyEffortValidation(card, dayMinutes);
        });

        document.getElementById('weekTotal').textContent =
            formatMinutes(weekTotalMinutes);
    }

    function updateDailyEffortValidation(card, effortMinutes) {
        const summary = card.querySelector('.attendance-summary');

        if (!summary) return;

        const attendanceMinutes = Math.max(
            0,
            Number(summary.dataset.attendanceMinutes || 0)
        );

        const message = summary.querySelector('.effort-limit-message');

        if (attendanceMinutes > 0 && effortMinutes > attendanceMinutes) {
            card.classList.add('effort-exceeded');
            summary.classList.add('effort-exceeded');

            message.textContent =
                `Effort ${formatMinutes(effortMinutes)} exceeds attendance limit ${formatMinutes(attendanceMinutes)}.`;
        } else {
            card.classList.remove('effort-exceeded');
            summary.classList.remove('effort-exceeded');

            message.textContent = '';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Form submit validation
    |--------------------------------------------------------------------------
    */

    document.getElementById('timesheetForm').addEventListener('submit', function (event) {
        let firstError = '';
        let firstErrorElement = null;

        document.querySelectorAll('.day-card').forEach(card => {
            const date = card.dataset.day;
            const summary = card.querySelector('.attendance-summary');

            let effortMinutes = 0;

            card.querySelectorAll('.task-row').forEach(row => {
                const hours = parseInt(
                    row.querySelector('.hours-input')?.value || 0,
                    10
                );

                const minutes = parseInt(
                    row.querySelector('.minutes-input')?.value || 0,
                    10
                );

                const subActivity = row.querySelector('.subactivity-select');
                const rowMinutes = (hours * 60) + minutes;

                effortMinutes += rowMinutes;

                if (rowMinutes > 0 && (!subActivity || !subActivity.value)) {
                    subActivity?.classList.add('is-invalid');

                    if (!firstError) {
                        firstError =
                            `${date}: Please select Sub Activity for every task with working time.`;

                        firstErrorElement = subActivity || row;
                    }
                }
            });

            if (!summary) {
                if (!firstError) {
                    firstError = `${date}: Attendance summary is missing.`;
                    firstErrorElement = card;
                }

                return;
            }

            const attendanceMinutes = Math.max(
                0,
                Number(summary.dataset.attendanceMinutes || 0)
            );

            if (attendanceMinutes > 0 && effortMinutes > attendanceMinutes) {
                updateDailyEffortValidation(card, effortMinutes);

                // Contractor: show the attendance warning but allow submission.
                // Other users: keep the existing attendance limit validation.
                if (!isContractor && !firstError) {
                    firstError =
                        `${date}: Entered effort ${formatMinutes(effortMinutes)} exceeds attendance ${formatMinutes(attendanceMinutes)}.`;

                    firstErrorElement = card;
                }
            }
        });

        if (firstError) {
            event.preventDefault();

            const validationSummary =
                document.getElementById('validationSummary');

            validationSummary.textContent = firstError;
            validationSummary.style.display = 'block';

            validationSummary.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            if (firstErrorElement) {
                firstErrorElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                if (typeof firstErrorElement.focus === 'function') {
                    firstErrorElement.focus({ preventScroll: true });
                }
            }

            alert(firstError);
            return false;
        }

        hideValidation();
    });

    function hideValidation() {
        const element = document.getElementById('validationSummary');

        if (element) {
            element.textContent = '';
            element.style.display = 'none';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Copy previous week
    |--------------------------------------------------------------------------
    */

    document.getElementById('copyPreviousWeek').addEventListener('click', async function () {
        const weekStart = document.getElementById('weekStart').value;

        if (!weekStart) {
            alert('Please select a week first.');
            return;
        }

        if (!confirm('Copy tasks from the previous week into this week?')) {
            return;
        }

        try {
            const response = await fetch(
                "{{ route('timesheets.previous-week') }}?week_start=" +
                encodeURIComponent(weekStart),
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Could not load previous week.');
            }

            const data = await response.json();

            if (!data || Object.keys(data).length === 0) {
                alert('No previous week timesheet found.');
                return;
            }

            const start = parseDate(weekStart);
            const container = document.getElementById('timesheetDays');

            container.innerHTML = '';

            for (let i = 0; i < 7; i++) {
                const date = new Date(start);
                date.setDate(start.getDate() + i);

                addDayCard(date);
            }

            Object.keys(data).forEach(index => {
                const date = new Date(start);
                date.setDate(start.getDate() + parseInt(index, 10));

                const iso = formatDate(date);
                const card = document.querySelector(`[data-day="${iso}"]`);

                if (!card || !Array.isArray(data[index])) return;

                const taskContainer = card.querySelector('.task-container');
                taskContainer.querySelector('.task-row')?.remove();

                const addButton = taskContainer.querySelector('.add-task');

                data[index].forEach(row => {
                    addButton.insertAdjacentHTML(
                        'beforebegin',
                        taskRowTemplate(iso, row)
                    );

                    const newRow = addButton.previousElementSibling;

                    initializeTaskSearchDropdowns(newRow);

                    const projectSelect =
                        newRow.querySelector('.project-select');

                    const activitySelect =
                        newRow.querySelector('.activity-select');

                    const subActivitySelect =
                        newRow.querySelector('.subactivity-select');

                    projectSelect.dispatchEvent(
                        new Event('change', { bubbles: true })
                    );

                    activitySelect.innerHTML =
                        activityOptions(row.project_id, row.activity_id);

                    subActivitySelect.innerHTML =
                        subActivityOptions(
                            row.project_id,
                            row.activity_id,
                            row.sub_activity_id
                        );
                });
            });

            calculateTotals();

        } catch (error) {
            console.error(error);
            alert('Unable to copy previous week timesheet.');
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Initialize with today's week
    |--------------------------------------------------------------------------
    */

    $(document).ready(function () {
        const picker = document.getElementById('weekPicker');

        if (!picker.value) {
            picker.value = formatDate(new Date());
        }

        buildWeek(picker.value);
        loadNaukriMitrTasks();
    });
</script>
@endpush