@extends('layouts.app')

@section('title', 'Edit Timesheet | Unibs Tools')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

<style>
    /* Searchable NaukriMitr task dropdown */
    .task-select + .select2-container {
        width: 100% !important;
    }

    .task-select + .select2-container .select2-selection--single {
        height: 38px;
        border: 1px solid #dee2e6;
        border-radius: 7px;
        display: flex;
        align-items: center;
    }

    .task-select + .select2-container .select2-selection__rendered {
        line-height: 36px;
        padding-left: 12px;
        padding-right: 30px;
        font-size: 14px;
        color: #343a40;
    }

    .task-select + .select2-container .select2-selection__arrow {
        height: 36px;
        right: 6px;
    }

    .task-select + .select2-container.select2-container--focus .select2-selection--single {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .10);
    }

    .select2-dropdown {
        border: 1px solid #dee2e6;
        border-radius: 7px;
        overflow: hidden;
    }

    .select2-search--dropdown .select2-search__field {
        padding: 7px 10px;
        border: 1px solid #ced4da;
        border-radius: 5px;
        outline: none;
    }

    .select2-results__option {
        font-size: 14px;
        padding: 8px 12px;
    }

    .working-time-label {
        font-size: 13px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 6px;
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
        height: 38px;
        padding: 0 38px 0 12px;
        border: 1px solid #dee2e6;
        border-radius: 7px;
        background-color: #fff;
        font-size: 14px;
        font-weight: 500;
        color: #343a40;
        cursor: pointer;
    }

    .time-field select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .10);
        outline: none;
    }

    .time-unit {
        position: absolute;
        right: 28px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 11px;
        font-weight: 700;
        color: #6c757d;
        pointer-events: none;
        background: #fff;
    }

    .day-card {
        border: 1px solid #e5e7eb !important;
        border-radius: 8px;
        overflow: hidden;
    }

    .day-card .card-header {
        background: #f8f9fa;
        padding: 10px 15px;
    }

    .task-row {
        background: #fff;
        border-color: #e5e7eb !important;
    }

    .remove-task {
        cursor: pointer;
        z-index: 5;
    }

    .remove-task:hover {
        opacity: .7;
    }

    .day-total {
        font-size: 14px;
        font-weight: 600;
    }

    #weekTotal {
        font-size: 20px;
    }

    .day-header-inline {
        display: flex;
        align-items: center;
        flex-wrap: nowrap !important;
        gap: 18px;
        padding: 10px 14px !important;
        min-width: 0;
        overflow-x: auto;
        white-space: nowrap;
    }

    .day-header-inline .day-date {
        flex: 0 0 auto;
        white-space: nowrap;
        font-size: 14px;
    }

    .attendance-summary {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 1 0 auto;
        flex-wrap: nowrap !important;
        gap: 24px;
        min-width: max-content;
        margin: 0 !important;
        padding: 0 !important;
        background: transparent;
        border: 0;
        border-radius: 0;
        white-space: nowrap;
    }

    .attendance-summary .summary-item {
        display: inline-flex;
        align-items: center;
        flex: 0 0 auto;
        gap: 6px;
        min-width: max-content;
        white-space: nowrap;
    }

    .attendance-summary .summary-label {
        color: #64748b;
        font-size: 14px;
        display: inline;
        margin: 0;
        white-space: nowrap;
    }

    .attendance-summary .summary-value {
        font-size: 15px;
        font-weight: 700;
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
        font-size: 14px;
        margin-left: auto;
    }

    .day-card.effort-exceeded {
        border-color: #dc3545 !important;
    }

    .attendance-summary.effort-exceeded {
        background: #fff0f0;
        border-color: #dc3545;
    }

    .effort-warning {
        display: none;
        flex: 0 0 auto;
        margin: 0;
        color: #dc3545;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .attendance-summary.effort-exceeded {
        background: #fff0f0;
        border-color: #dc3545;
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
        padding: 12px;
        margin-bottom: 16px;
        color: #842029;
        background: #f8d7da;
        border: 1px solid #f5c2c7;
        border-radius: 6px;
    }

    @media (max-width: 767.98px) {
        .day-header-inline {
            gap: 14px;
        }

        .attendance-summary {
            gap: 18px;
        }
    }
</style>

<div class="container-fluid">

    @include('partials.message')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-semibold">
            <i class="fa-solid fa-calendar-week me-2 text-primary"></i>
            Edit Weekly Timesheet
        </h4>

        <a href="{{ route('timesheets.index') }}"
           class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left"></i>
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="mb-4">
                <label class="form-label fw-semibold">Pick any date within the week</label>

                <div class="d-flex align-items-end gap-2 flex-wrap">
                    <div>
                        <input type="date"
                               id="weekPicker"
                               class="form-control"
                               style="max-width:300px;">
                    </div>

                    <button type="button"
                            id="copyPreviousWeek"
                            class="btn btn-outline-primary">
                        <i class="fa fa-copy me-1"></i>
                        Copy from previous week
                    </button>
                </div>

                <div class="text-muted mt-2">
                    Week: <strong id="weekRange">-</strong>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('timesheets.update', $timesheet->id ?? 0) }}"
                  id="timesheetForm">

                @csrf
                @method('PUT')

                <input type="hidden" name="week_start" id="weekStart">
                <input type="hidden" name="week_end" id="weekEnd">

                <div id="timesheetDays"></div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Overall Remarks
                    </label>

                    <textarea name="user_remarks"
                              class="form-control"
                              rows="3">{{ old('user_remarks', $timesheet->user_remarks ?? '') }}</textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center border-top pt-3 flex-wrap gap-3">
                    <h5 class="mb-0">
                        Week Total:
                        <strong class="text-primary">
                            <span id="weekTotal">00 H 00 M</span>
                        </strong>
                    </h5>

                    <div>
                        <a href="{{ route('timesheets.index') }}"
                           class="btn btn-outline-secondary me-2">
                            <i class="fa fa-times me-1"></i>
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-success px-4">
                            <i class="fa-solid fa-save me-1"></i>
                            Update
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    const projects = {{ Illuminate\Support\Js::from($projects ?? []) }};
    const customers = {{ Illuminate\Support\Js::from($customers ?? []) }};
    const timesheetData = {{ Illuminate\Support\Js::from($timesheetData ?? []) }};
    const dailySummary = {{ Illuminate\Support\Js::from($dailySummary ?? []) }};
    const isContractor = @json(auth()->user()->hasRole('contractor'));

    /*
    |--------------------------------------------------------------------------
    | Date and time helpers
    |--------------------------------------------------------------------------
    */

    function parseLocalDate(dateString) {
        if (!dateString) return null;

        const parts = dateString.split('-');

        if (parts.length !== 3) {
            return new Date(dateString);
        }

        return new Date(
            parseInt(parts[0], 10),
            parseInt(parts[1], 10) - 1,
            parseInt(parts[2], 10)
        );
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

    function decimalHoursToMinutes(value) {
        return Math.round((parseFloat(value) || 0) * 60);
    }

    function formatMinutes(totalMinutes) {
        const minutes = Math.max(0, Math.round(totalMinutes));

        return String(Math.floor(minutes / 60)).padStart(2, '0')
            + ' H '
            + String(minutes % 60).padStart(2, '0')
            + ' M';
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    /*
    |--------------------------------------------------------------------------
    | Daily attendance, on-duty, WFH and leave display
    |--------------------------------------------------------------------------
    */

    function dailySummaryHtml(date) {
        const summary = dailySummary[date] || {};

        const attendance = Number(summary.attendance_hours || 0);
        const onDuty = Number(summary.on_duty_hours || 0);
        const wfh = Number(summary.wfh_hours || 0);

        const leaves = Array.isArray(summary.leave) ? summary.leave : [];
        const leaveText = leaves.length
            ? leaves.map(leave => {
                const type = escapeHtml(leave.type || 'Leave');
                const duration = leave.duration
                    ? ' (' + escapeHtml(String(leave.duration)) + ')'
                    : '';
                return type + duration;
            }).join(', ')
            : 'None';

        return `
            <div class="summary-item">
                <span class="summary-label">Average Attendance</span>
                <span class="summary-value">${formatMinutes(decimalHoursToMinutes(attendance))}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">On Duty Hours</span>
                <span class="summary-value">${formatMinutes(decimalHoursToMinutes(onDuty))}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">WFH</span>
                <span class="summary-value">${formatMinutes(decimalHoursToMinutes(wfh))}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Leave</span>
                <span class="summary-value">${leaveText}</span>
            </div>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | Week picker
    |--------------------------------------------------------------------------
    */

    $('#weekPicker').on('change', function() {
        buildWeek($(this).val());
    });

    function buildWeek(selectedDate) {
        if (!selectedDate) return;

        const date = parseLocalDate(selectedDate);
        const day = date.getDay() || 7;

        date.setDate(date.getDate() - day + 1);

        const start = new Date(date);
        const end = new Date(date);

        end.setDate(start.getDate() + 6);

        document.getElementById('weekStart').value = formatDate(start);
        document.getElementById('weekEnd').value = formatDate(end);

        document.getElementById('weekRange').innerText =
            formatDate(start) + ' → ' + formatDate(end);

        const container = document.getElementById('timesheetDays');
        container.innerHTML = '';

        for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
            addDayCard(new Date(d));
        }

        populateExistingData();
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

        const container = document.getElementById('timesheetDays');

        container.insertAdjacentHTML('beforeend', `
            <div class="card mb-3 day-card" data-day="${iso}">

                <div class="card-header day-header-inline">
                    <strong class="day-date">${displayDate(date)}</strong>

                    <div class="attendance-summary">
                        ${dailySummaryHtml(iso)}
                        <div class="effort-warning effort-limit-message"></div>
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
        `);
    }

    /*
    |--------------------------------------------------------------------------
    | Select options
    |--------------------------------------------------------------------------
    */

    function hourOptions(selectedValue = '') {
        let html = '<option value="">00</option>';

        for (let i = 0; i <= 24; i++) {
            html += `
                <option value="${i}"
                    ${String(selectedValue) === String(i) ? 'selected' : ''}>
                    ${String(i).padStart(2, '0')}
                </option>
            `;
        }

        return html;
    }

    function minuteOptions(selectedValue = '') {
        let html = '<option value="">00</option>';

        for (let i = 0; i < 60; i++) {
            html += `
                <option value="${i}"
                    ${String(selectedValue) === String(i) ? 'selected' : ''}>
                    ${String(i).padStart(2, '0')}
                </option>
            `;
        }

        return html;
    }

    function projectOptions(selectedId = null) {
        let html = '<option value="">Project</option>';

        projects.forEach(project => {
            html += `
                <option value="${project.id}"
                    ${project.id == selectedId ? 'selected' : ''}>
                    ${escapeHtml(project.name)}
                </option>
            `;
        });

        return html;
    }

    function customerOptions(selectedId = null) {
        let html = '<option value="">Customer</option>';

        customers.forEach(customer => {
            html += `
                <option value="${customer.id}"
                    ${customer.id == selectedId ? 'selected' : ''}>
                    ${escapeHtml(customer.customer)}
                </option>
            `;
        });

        return html;
    }

    function getActivities(projectId) {
        const project = projects.find(p => p.id == projectId);
        return project ? project.activities : [];
    }

    function getSubActivities(projectId, activityId) {
        const project = projects.find(p => p.id == projectId);

        if (!project) return [];

        const activity = project.activities.find(a => a.id == activityId);

        return activity ? activity.sub_activities : [];
    }

    function activityOptions(projectId, selectedId = null) {
        let html = '<option value="">Activity</option>';

        if (!projectId) return html;

        getActivities(projectId).forEach(activity => {
            html += `
                <option value="${activity.id}"
                    ${activity.id == selectedId ? 'selected' : ''}>
                    ${escapeHtml(activity.name)}
                </option>
            `;
        });

        return html;
    }

    function subActivityOptions(projectId, activityId, selectedId = null) {
        let html = '<option value="">Sub Activity</option>';

        if (!projectId || !activityId) return html;

        getSubActivities(projectId, activityId).forEach(sub => {
            html += `
                <option value="${sub.id}"
                    ${sub.id == selectedId ? 'selected' : ''}>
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

    function normalizeNaukriMitrTasks(payload) {
        const possibleRows = [payload?.data?.data, payload?.data, payload?.tasks, payload?.data?.tasks];
        const taskRows = possibleRows.find(Array.isArray);
        if (!taskRows) return [];

        return taskRows.filter(item => item && (
            item.TaskID !== undefined && item.TaskID !== null ||
            item.task_id !== undefined && item.task_id !== null ||
            item.id !== undefined && item.id !== null
        )).map(item => ({
            id: String(item.TaskID ?? item.task_id ?? item.id),
            title: String(item.TaskTitle ?? item.task_title ?? item.title ?? 'Untitled task')
        }));
    }

    function taskOptions(selectedId = '') {
        let html = '<option value="">Select Task</option>';
        naukriMitrTasks.forEach(task => {
            html += `<option value="${escapeHtml(task.id)}" ${String(task.id) === String(selectedId) ? 'selected' : ''}>${escapeHtml(task.id)} - ${escapeHtml(task.title)}</option>`;
        });
        return html;
    }

    function initializeTaskSearchDropdowns(scope = document) {
        if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2) {
            console.error('Select2 is not loaded. Check that jQuery loads before Select2.');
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
            const selectedId = select.value || select.dataset.selectedTaskId || '';
            const $select = window.jQuery ? jQuery(select) : null;

            if ($select && $select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }

            select.innerHTML = taskOptions(selectedId);
            select.dataset.selectedTaskId = selectedId;
        });

        initializeTaskSearchDropdowns();
    }

    function showTaskApiError(message) {
        document.querySelectorAll('.task-api-error').forEach(element => {
            element.textContent = message;
            element.style.display = 'block';
        });
    }

    async function loadNaukriMitrTasks(forceReload = false) {
        if (naukriMitrTasksLoading) return;
        if (naukriMitrTasksLoaded && !forceReload) {
            refreshTaskDropdowns();
            return;
        }

        naukriMitrTasksLoading = true;
        try {
            const response = await fetch(naukriMitrTasksUrl, {
                method: 'GET', credentials: 'same-origin',
                headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
            });
            const responseText = await response.text();
            let payload = {};
            try {
                payload = responseText ? JSON.parse(responseText) : {};
            } catch (error) {
                throw new Error(`Task endpoint returned invalid JSON (HTTP ${response.status}).`);
            }
            if (!response.ok) {
                throw new Error(payload.message || payload.error || `Unable to fetch tasks (HTTP ${response.status}).`);
            }
            if (payload.status === false || payload.success === false) {
                throw new Error(payload.message || 'NaukriMitr task request was unsuccessful.');
            }
            naukriMitrTasks = normalizeNaukriMitrTasks(payload);
            naukriMitrTasksLoaded = true;
            refreshTaskDropdowns();
            if (!naukriMitrTasks.length) showTaskApiError('No tasks found for your registered email.');
        } catch (error) {
            console.error('Unable to load NaukriMitr tasks:', error);
            showTaskApiError(error.message || 'Unable to load tasks.');
        } finally {
            naukriMitrTasksLoading = false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Task row template
    |--------------------------------------------------------------------------
    */

    function taskRowTemplate(day, row = {}) {
        const hours = row.hours ?? '';
        const minutes = row.minutes ?? '';

        return `
            <div class="task-row border rounded p-3 mb-3 position-relative">

                <span class="remove-task text-danger position-absolute top-0 end-0 p-2">
                    <i class="fa fa-trash"></i>
                </span>

                <div class="row g-2">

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
                            ${taskOptions(row.task_id ?? '')}
                        </select>
                        <small class="task-api-error text-danger" style="display:none;"></small>
                    </div>

                    <div class="col-md-4">
                        <select name="tasks[${day}][customer_id][]"
                                class="form-select customer-select">
                            ${customerOptions(row.customer_id)}
                        </select>
                    </div>

                    <div class="col-md-4">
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
                                    ${hourOptions(hours)}
                                </select>
                                <span class="time-unit">H</span>
                            </div>

                            <div class="time-field">
                                <select name="tasks[${day}][minutes][]"
                                        class="form-select minutes-input">
                                    ${minuteOptions(minutes)}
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
    | Populate saved entries
    |--------------------------------------------------------------------------
    */

    function populateExistingData() {
        if (!timesheetData || Object.keys(timesheetData).length === 0) {
            calculateTotals();
            return;
        }

        Object.keys(timesheetData).forEach(workDate => {
            const rows = timesheetData[workDate];

            const card = document.querySelector(`[data-day="${workDate}"]`);

            if (!card) return;

            const container = card.querySelector('.task-container');

            container.querySelector('.task-row')?.remove();

            const addBtn = container.querySelector('.add-task');

            rows.forEach(row => {
                addBtn.insertAdjacentHTML(
                    'beforebegin',
                    taskRowTemplate(workDate, row)
                );
            });
        });

        calculateTotals();
    }

    /*
    |--------------------------------------------------------------------------
    | Daily effort validation
    |--------------------------------------------------------------------------
    */

    function validateDailyEffort(showAlert = false) {
        let isValid = true;
        let firstError = '';
        let firstWarning = null;

        document.querySelectorAll('.day-card').forEach(card => {
            const date = card.dataset.day;
            const summary = dailySummary[date] || {};

            const attendanceMinutes = decimalHoursToMinutes(
                summary.attendance_hours || 0
            );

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

                effortMinutes += (hours * 60) + minutes;
            });

            const warning = card.querySelector('.effort-warning');

            if (attendanceMinutes > 0 && effortMinutes > attendanceMinutes) {
                const message =
                    `${date}: Entered effort ${formatMinutes(effortMinutes)} ` +
                    `exceeds attendance ${formatMinutes(attendanceMinutes)}.`;

                // Contractor: show warning but allow submission.
                // Other users: keep the existing attendance limit validation.
                if (!isContractor) {
                    isValid = false;

                    if (!firstError) {
                        firstError = message;
                        firstWarning = warning;
                    }
                }

                if (warning) {
                    warning.textContent = message;
                    warning.style.display = 'block';
                }
            } else if (warning) {
                warning.textContent = '';
                warning.style.display = 'none';
            }
        });

        if (!isValid && showAlert) {
            alert(firstError);

            if (firstWarning) {
                firstWarning.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }

        return isValid;
    }

    /*
    |--------------------------------------------------------------------------
    | Totals
    |--------------------------------------------------------------------------
    */

    function calculateTotals() {
        let weekTotalMinutes = 0;

        document.querySelectorAll('.day-card').forEach(card => {
            let dayTotalMinutes = 0;

            card.querySelectorAll('.task-row').forEach(row => {
                const hours = parseInt(
                    row.querySelector('.hours-input')?.value || 0,
                    10
                );

                const minutes = parseInt(
                    row.querySelector('.minutes-input')?.value || 0,
                    10
                );

                dayTotalMinutes += (hours * 60) + minutes;
            });

            const dayTotal = card.querySelector('.day-total');

            if (dayTotal) {
                dayTotal.innerText = formatMinutes(dayTotalMinutes);
            }

            weekTotalMinutes += dayTotalMinutes;
        });

        document.getElementById('weekTotal').innerText =
            formatMinutes(weekTotalMinutes);

        validateDailyEffort(false);
    }

    /*
    |--------------------------------------------------------------------------
    | Add / remove task rows
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', event => {
        const addButton = event.target.closest('.add-task');

        if (addButton) {
            const card = addButton.closest('.day-card');

            addButton.insertAdjacentHTML(
                'beforebegin',
                taskRowTemplate(card.dataset.day)
            );

            const newTaskRow = addButton.previousElementSibling;
            if (newTaskRow) initializeTaskSearchDropdowns(newTaskRow);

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
    | Working time changes
    |--------------------------------------------------------------------------
    */

    document.addEventListener('change', event => {
        if (
            event.target.classList.contains('hours-input') ||
            event.target.classList.contains('minutes-input')
        ) {
            event.target.classList.remove('is-invalid');
            calculateTotals();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Project / activity changes
    |--------------------------------------------------------------------------
    */

    document.addEventListener('change', event => {
        const row = event.target.closest('.task-row');

        if (!row) return;

        if (event.target.classList.contains('project-select')) {
            const projectId = event.target.value;

            const activitySelect = row.querySelector('.activity-select');
            const subActivitySelect = row.querySelector('.subactivity-select');

            activitySelect.innerHTML = activityOptions(projectId);
            subActivitySelect.innerHTML = '<option value="">Sub Activity</option>';
        }

        if (event.target.classList.contains('activity-select')) {
            const projectId = row.querySelector('.project-select').value;
            const activityId = event.target.value;

            row.querySelector('.subactivity-select').innerHTML =
                subActivityOptions(projectId, activityId);
        }

        if (event.target.classList.contains('subactivity-select')) {
            event.target.classList.remove('is-invalid');
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Form validation
    |--------------------------------------------------------------------------
    */

    document.getElementById('timesheetForm').addEventListener('submit', function(event) {
        if (!validateDailyEffort(true)) {
            event.preventDefault();
            return false;
        }

        let valid = true;
        let message = '';

        document.querySelectorAll('.task-row').forEach(row => {
            if (!valid) return;

            const subactivityElement = row.querySelector('.subactivity-select');
            const subactivity = subactivityElement?.value || '';

            const project = row.querySelector('.project-select')?.value || '';
            const activity = row.querySelector('.activity-select')?.value || '';
            const customer = row.querySelector('.customer-select')?.value || '';

            const requestId = row.querySelector('[name*="[request_id]"]')
                ?.value?.trim() || '';

            const hours = parseInt(
                row.querySelector('.hours-input')?.value || 0,
                10
            );

            const minutes = parseInt(
                row.querySelector('.minutes-input')?.value || 0,
                10
            );

            const hasWorkingTime = hours > 0 || minutes > 0;

            const hasOtherData =
                project !== '' ||
                activity !== '' ||
                subactivity !== '' ||
                customer !== '' ||
                requestId !== '';

            if (hasWorkingTime && !subactivity) {
                valid = false;
                message = 'Please select Sub Activity when working time is entered.';

                subactivityElement?.classList.add('is-invalid');

                return;
            }

            if (hasOtherData && !hasWorkingTime) {
                valid = false;
                message = 'Please enter Working Hours and Minutes for the selected task.';

                row.querySelector('.hours-input')?.classList.add('is-invalid');
                row.querySelector('.minutes-input')?.classList.add('is-invalid');

                return;
            }
        });

        if (!valid) {
            event.preventDefault();
            alert(message);

            const firstInvalid = document.querySelector('.is-invalid');

            if (firstInvalid) {
                firstInvalid.focus();
                firstInvalid.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }

            return false;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Copy previous week
    |--------------------------------------------------------------------------
    */

    document.getElementById('copyPreviousWeek').addEventListener('click', async function() {
        const weekStart = document.getElementById('weekStart').value;

        if (!weekStart) {
            alert('Please select a week first.');
            return;
        }

        if (!confirm('This will replace all existing tasks for this week. Are you sure?')) {
            return;
        }

        try {
            const response = await fetch(
                "{{ route('timesheets.previous-week') }}?week_start=" +
                encodeURIComponent(weekStart)
            );

            if (!response.ok) {
                throw new Error('Unable to fetch previous week timesheet.');
            }

            const data = await response.json();

            if (!Object.keys(data).length) {
                alert('No previous week timesheet found.');
                return;
            }

            const container = document.getElementById('timesheetDays');
            container.innerHTML = '';

            const start = parseLocalDate(weekStart);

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

                if (!card) return;

                const taskContainer = card.querySelector('.task-container');
                taskContainer.querySelector('.task-row')?.remove();

                const addButton = taskContainer.querySelector('.add-task');

                data[index].forEach(row => {
                    addButton.insertAdjacentHTML(
                        'beforebegin',
                        taskRowTemplate(iso, row)
                    );
                });
            });

            initializeTaskSearchDropdowns();
            calculateTotals();
        } catch (error) {
            console.error(error);
            alert('Unable to copy the previous week. Please try again.');
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Initialize edit week
    |--------------------------------------------------------------------------
    */

    (function initialize() {
        const weekStartDate =
            '{{ $timesheet->week_start ? \Carbon\Carbon::parse($timesheet->week_start)->format('Y-m-d') : '' }}';

        if (weekStartDate) {
            document.getElementById('weekPicker').value = weekStartDate;
            buildWeek(weekStartDate);
        } else {
            const today = new Date();
            document.getElementById('weekPicker').value = formatDate(today);
            buildWeek(formatDate(today));
        }

        loadNaukriMitrTasks();
    })();
</script>
@endpush