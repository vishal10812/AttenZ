@extends('layouts.app')

@section('title', 'Edit Timesheet | Unibs Tools')

@section('content')

<style>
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
        padding: 12px 15px;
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

    .day-header-inline {
        display: flex !important;
        align-items: center !important;
        flex-wrap: nowrap !important;
        gap: 14px;
        padding: 8px 12px !important;
        min-width: 0;
        overflow-x: auto;
        white-space: nowrap !important;
    }

    .day-header-inline .day-date {
        flex: 0 0 auto !important;
        font-size: 13px;
        white-space: nowrap !important;
    }

    .daily-summary {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 1 0 auto !important;
        margin: 0 !important;
        color: #495057;
        line-height: 1.4;
        white-space: nowrap !important;
    }

    .daily-summary > div {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-wrap: nowrap !important;
        gap: 22px;
        white-space: nowrap !important;
    }

    .daily-summary span {
        display: inline-flex !important;
        align-items: baseline;
        flex: 0 0 auto !important;
        gap: 6px;
        white-space: nowrap !important;
        font-size: 13px;
    }

    .daily-summary strong {
        color: #212529;
        font-weight: 700;
        white-space: nowrap !important;
    }

    .day-header-inline .day-total-wrap {
        flex: 0 0 auto !important;
        margin-left: auto;
        font-size: 12px;
        white-space: nowrap !important;
    }

    .effort-warning {
        display: none;
        flex: 0 0 auto;
        padding: 4px 8px;
        margin: 0 !important;
        background: #fff0f0;
        border-radius: 5px;
        white-space: nowrap;
        font-size: 11px;
    }

    .subactivity-select.is-invalid,
    .hours-input.is-invalid,
    .minutes-input.is-invalid {
        border-color: #dc3545 !important;
    }

    #weekTotal {
        font-size: 20px;
    }

    @media (max-width: 767.98px) {
        .day-header-inline {
            gap: 10px;
        }

        .daily-summary > div {
            gap: 16px;
        }

        .daily-summary span {
            font-size: 12px;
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
                <label class="form-label fw-semibold">Week</label>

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
<script>
    const projects = {{ Illuminate\Support\Js::from($projects ?? []) }};
    const customers = {{ Illuminate\Support\Js::from($customers ?? []) }};
    const timesheetData = {{ Illuminate\Support\Js::from($timesheetData ?? []) }};
    const dailySummary = {{ Illuminate\Support\Js::from($dailySummary ?? []) }};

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

        const leaves = Array.isArray(summary.leave)
            ? summary.leave
            : [];

        const leaveText = leaves.length
            ? leaves.map(leave => {
                const type = escapeHtml(leave.type || 'Leave');

                const duration = leave.duration
                    ? ' (' + escapeHtml(String(leave.duration)) + ')'
                    : '';

                return type + duration;
            }).join(', ')
            : 'No Leave';

        return `
            <div class="d-flex flex-nowrap align-items-center">

                <span>
                    <strong>Attendance:</strong>
                    ${formatMinutes(decimalHoursToMinutes(attendance))}
                </span>

                <span>
                    <strong>On Duty:</strong>
                    ${formatMinutes(decimalHoursToMinutes(onDuty))}
                </span>

                <span>
                    <strong>WFH:</strong>
                    ${formatMinutes(decimalHoursToMinutes(wfh))}
                </span>

                <span>
                    <strong>Leave:</strong>
                    ${leaveText}
                </span>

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

                    <div class="daily-summary small">
                        ${dailySummaryHtml(iso)}
                    </div>

                    <div class="effort-warning text-danger small fw-semibold"
                         style="display:none;">
                    </div>

                    <span class="day-total-wrap">
                        Day total:
                        <strong class="day-total">00 H 00 M</strong>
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

                    <div class="col-md-4">
                        <select name="tasks[${day}][project_id][]"
                                class="form-select project-select">
                            ${projectOptions(row.project_id)}
                        </select>
                    </div>

                    <div class="col-md-4">
                        <select name="tasks[${day}][activity_id][]"
                                class="form-select activity-select">
                            ${activityOptions(row.project_id, row.activity_id)}
                        </select>
                    </div>

                    <div class="col-md-4">
                        <select name="tasks[${day}][sub_activity_id][]"
                                class="form-select subactivity-select">
                            ${subActivityOptions(
                                row.project_id,
                                row.activity_id,
                                row.sub_activity_id
                            )}
                        </select>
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
                                  placeholder="Task Remarks">${escapeHtml(row.description ?? '')}</textarea>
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
                isValid = false;

                const message =
                    `${date}: Entered effort ${formatMinutes(effortMinutes)} ` +
                    `exceeds attendance ${formatMinutes(attendanceMinutes)}.`;

                if (!firstError) {
                    firstError = message;
                    firstWarning = warning;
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
    })();
</script>
@endpush