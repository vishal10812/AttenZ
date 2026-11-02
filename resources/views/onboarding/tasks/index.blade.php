@extends('layouts.app')

@section('content')

<div class="container-fluid py-4 onboarding-tasks-page">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fa-solid fa-list-check text-primary me-2"></i>
                Onboarding Tasks
            </h4>

            <p class="text-muted mb-0">
                Manage task assignments, deadlines and completion status.
            </p>

            @if(request()->filled('onboarding_id') && $tasks->isNotEmpty())
                <div class="mt-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary border px-3 py-2">
                        <i class="fa-solid fa-user me-1"></i>
                        Employee:
                        {{ $tasks->first()->onboarding->user->name ?? 'Employee' }}
                    </span>
                </div>
            @endif
        </div>

        <div class="text-end">
            <span class="badge bg-light text-dark border px-3 py-2">
                <i class="fa-solid fa-database me-1"></i>
                {{ $tasks->total() }} Tasks
            </span>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        @php
            $summaryCards = [
                [
                    'label' => 'Total Tasks',
                    'value' => $stats['total'],
                    'icon' => 'fa-list-check',
                    'color' => 'primary',
                ],
                [
                    'label' => 'Pending',
                    'value' => $stats['pending'],
                    'icon' => 'fa-clock',
                    'color' => 'warning',
                ],
                [
                    'label' => 'In Progress',
                    'value' => $stats['in_progress'],
                    'icon' => 'fa-spinner',
                    'color' => 'info',
                ],
                [
                    'label' => 'Completed',
                    'value' => $stats['completed'],
                    'icon' => 'fa-circle-check',
                    'color' => 'success',
                ],
                [
                    'label' => 'Overdue',
                    'value' => $stats['overdue'],
                    'icon' => 'fa-triangle-exclamation',
                    'color' => 'danger',
                ],
            ];
        @endphp

        @foreach($summaryCards as $card)
            <div class="col-6 col-md-4 col-xl">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="text-muted small mb-2">
                                {{ $card['label'] }}
                            </div>
                            <h3 class="fw-bold mb-0">
                                {{ $card['value'] }}
                            </h3>
                        </div>

                        <div class="rounded-3 bg-{{ $card['color'] }} bg-opacity-10 text-{{ $card['color'] }} p-3">
                            <i class="fa-solid {{ $card['icon'] }} fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fa-solid fa-filter text-primary me-2"></i>
                Search & Filters
            </h6>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('onboarding.tasks.index') }}">

                @if(request()->filled('onboarding_id'))
                    <input type="hidden"
                           name="onboarding_id"
                           value="{{ request('onboarding_id') }}">
                @endif

                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-6 col-xl-4">
                        <label for="search" class="form-label fw-semibold">
                            Search Tasks
                        </label>

                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Task, employee or remarks..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-12 col-md-6 col-xl-2">
                        <label for="status" class="form-label fw-semibold">
                            Status
                        </label>

                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="PENDING" @selected(request('status') === 'PENDING')>
                                Pending
                            </option>
                            <option value="IN_PROGRESS" @selected(request('status') === 'IN_PROGRESS')>
                                In Progress
                            </option>
                            <option value="COMPLETED" @selected(request('status') === 'COMPLETED')>
                                Completed
                            </option>
                            <option value="CANCELLED" @selected(request('status') === 'CANCELLED')>
                                Cancelled
                            </option>
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl-2">
                        <label for="due_from" class="form-label fw-semibold">
                            Due From
                        </label>

                        <input type="date"
                               name="due_from"
                               id="due_from"
                               class="form-control"
                               value="{{ request('due_from') }}">
                    </div>

                    <div class="col-12 col-md-6 col-xl-2">
                        <label for="due_to" class="form-label fw-semibold">
                            Due To
                        </label>

                        <input type="date"
                               name="due_to"
                               id="due_to"
                               class="form-control"
                               value="{{ request('due_to') }}">
                    </div>

                    <div class="col-12 col-xl-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fa-solid fa-magnifying-glass me-1"></i>
                            Search
                        </button>

                        <a href="{{ route(
                            'onboarding.tasks.index',
                            request()->filled('onboarding_id')
                                ? ['onboarding_id' => request('onboarding_id')]
                                : []
                        ) }}"
                           class="btn btn-outline-secondary"
                           title="Reset Filters">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Task Directory --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-1">Task Directory</h6>

                <small class="text-muted">
                    @if($tasks->total() > 0)
                        Showing {{ $tasks->firstItem() }}–{{ $tasks->lastItem() }}
                        of {{ $tasks->total() }} tasks
                    @else
                        No tasks found
                    @endif
                </small>
            </div>

            <span class="badge bg-light text-dark border px-3 py-2">
                {{ $tasks->total() }} Records
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 65px;">Order</th>
                            <th style="min-width: 210px;">Task Details</th>
                            <th style="min-width: 145px;">Assigned To</th>
                            <th style="min-width: 145px;">Due Date</th>
                            <th style="min-width: 160px;">Completed Date</th>
                            <th style="min-width: 175px;">Update Status</th>
                            <th class="text-end pe-3" style="min-width: 100px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($tasks as $task)

                        @php
                            $template = $task->taskTemplate;

                            $dueDate = $task->due_date
                                ? \Illuminate\Support\Carbon::parse($task->due_date)
                                : null;

                            $completedAt = $task->completed_at
                                ? \Illuminate\Support\Carbon::parse($task->completed_at)
                                : null;

                            $isOverdue = $dueDate
                                && $dueDate->toDateString() < now()->toDateString()
                                && !in_array($task->status, ['COMPLETED', 'CANCELLED'], true);

                            $statusLabels = [
                                'PENDING' => 'Pending',
                                'IN_PROGRESS' => 'In Progress',
                                'COMPLETED' => 'Completed',
                                'CANCELLED' => 'Cancelled',
                            ];

                            $statusClasses = [
                                'PENDING' => 'bg-warning text-dark',
                                'IN_PROGRESS' => 'bg-info text-dark',
                                'COMPLETED' => 'bg-success text-white',
                                'CANCELLED' => 'bg-danger text-white',
                            ];
                        @endphp

                        <tr>

                            {{-- Display Order --}}
                            <td class="ps-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-light border fw-bold"
                                      style="width: 36px; height: 36px;">
                                    {{ $template->display_order ?? ($tasks->firstItem() + $loop->index) }}
                                </span>
                            </td>

                            {{-- Task Details --}}
                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ $template->task_name ?? 'Task unavailable' }}
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2 mt-2">

                                    @if($template && $template->owner_type)
                                        <span class="badge bg-primary bg-opacity-10 text-primary border">
                                            {{ $template->owner_type }}
                                        </span>
                                    @endif

                                    @if($template && $template->is_mandatory)
                                        <span class="badge bg-danger bg-opacity-10 text-danger border">
                                            Mandatory
                                        </span>
                                    @elseif($template)
                                        <span class="badge bg-light text-secondary border">
                                            Optional
                                        </span>
                                    @endif
                                </div>

                                @if($task->remarks)
                                    <div class="small text-muted mt-2"
                                         style="max-width: 250px; overflow-wrap: anywhere;">
                                        <i class="fa-regular fa-comment-dots me-1"></i>
                                        {{ $task->remarks }}
                                    </div>
                                @endif
                            </td>

                            {{-- Assigned To --}}
                            <td>
                                @if($task->assignedTo)
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0"
                                             style="width: 34px; height: 34px;">
                                            <i class="fa-solid fa-user"></i>
                                        </div>

                                        <span class="fw-medium">
                                            {{ $task->assignedTo->name }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-danger small">
                                        <i class="fa-solid fa-user-slash me-1"></i>
                                        Unassigned
                                    </span>
                                @endif
                            </td>

                            {{-- Due Date --}}
                            <td class="text-nowrap">
                                @if($dueDate)
                                    <div class="{{ $isOverdue ? 'text-danger fw-semibold' : 'text-dark' }}">
                                        <i class="fa-regular fa-calendar me-1"></i>
                                        {{ $dueDate->format('d M Y') }}
                                    </div>

                                    @if($isOverdue)
                                        <span class="badge bg-danger bg-opacity-10 text-danger mt-1">
                                            Overdue
                                        </span>
                                    @endif
                                @else
                                    <span class="text-muted">Not set</span>
                                @endif
                            </td>

                            {{-- Completed Date --}}
                            <td class="text-nowrap">
                                @if($completedAt)
                                    <div class="text-success fw-medium">
                                        <i class="fa-solid fa-circle-check me-1"></i>
                                        {{ $completedAt->format('d M Y') }}
                                    </div>

                                    <div class="small text-muted mt-1">
                                        {{ $completedAt->format('h:i A') }}
                                    </div>
                                @else
                                    <span class="text-muted">Not completed</span>
                                @endif
                            </td>

                            {{-- Status selection: saved together using the bottom Update All button --}}
                            <td>
                                <select name="statuses[{{ $task->id }}]"
                                        form="bulkStatusForm"
                                        data-original-status="{{ $task->status }}"
                                        class="form-select form-select-sm task-status-select {{ $statusClasses[$task->status] ?? '' }}"
                                        aria-label="Update status for {{ $template->task_name ?? 'task' }}">

                                    @foreach($statusLabels as $statusValue => $statusLabel)
                                        <option value="{{ $statusValue }}"
                                            @selected($task->status === $statusValue)>
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach

                                </select>
                            </td>

                            {{-- Actions --}}
                            <td class="text-end pe-3 text-nowrap">

                                <a href="{{ route('onboarding.tasks.edit', $task->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit task details"
                                   aria-label="Edit task">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form action="{{ route('onboarding.tasks.destroy', $task->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this task?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete task"
                                            aria-label="Delete task">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fa-solid fa-clipboard-list fa-3x text-muted opacity-50"></i>
                                </div>

                                <h6 class="fw-bold">No onboarding tasks found</h6>

                                <p class="text-muted small mb-0">
                                    Try changing your search or filters.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                    </tbody>
                </table>

            </div>
        </div>

        {{-- Bulk status update form and button --}}
        <div class="card-footer bg-white border-top py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="small text-muted">
                    Change one or more statuses above, then click Update All.
                    This updates tasks displayed on the current page only.
                </div>

                <form id="bulkStatusForm"
                      action="{{ route('onboarding.tasks.bulkUpdateStatuses') }}"
                      method="POST"
                      class="d-flex align-items-center gap-2"
                      onsubmit="return confirm('Update the selected statuses for tasks on this page?');">
                    @csrf

                    @if(request()->filled('onboarding_id'))
                        <input type="hidden" name="onboarding_id" value="{{ request('onboarding_id') }}">
                    @endif
                    @if(request()->filled('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request()->filled('status'))
                        <input type="hidden" name="filter_status" value="{{ request('status') }}">
                    @endif
                    @if(request()->filled('due_from'))
                        <input type="hidden" name="due_from" value="{{ request('due_from') }}">
                    @endif
                    @if(request()->filled('due_to'))
                        <input type="hidden" name="due_to" value="{{ request('due_to') }}">
                    @endif
                    <input type="hidden" name="page" value="{{ $tasks->currentPage() }}">

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-2"></i>
                        Update All Statuses
                    </button>
                </form>
            </div>
        </div>

        {{-- Pagination --}}
        @if($tasks->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <small class="text-muted">
                        Page {{ $tasks->currentPage() }} of {{ $tasks->lastPage() }}
                    </small>

                    {{ $tasks->links() }}

                </div>
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>
    /* Onboarding Tasks - professional, scoped UI */
    .onboarding-tasks-page {
        --ot-primary: #2563eb;
        --ot-border: #e5eaf2;
        --ot-muted: #64748b;
        color: #172033;
        padding-top: 1.5rem !important;
        padding-bottom: 1.75rem !important;
    }

    .onboarding-tasks-page h4,
    .onboarding-tasks-page h6 {
        letter-spacing: -0.02em;
    }

    .onboarding-tasks-page .text-muted {
        color: var(--ot-muted) !important;
    }

    .onboarding-tasks-page > .d-flex:first-child {
        padding: 1.25rem 1.4rem;
        margin-bottom: 1.25rem !important;
        background: #fff;
        border: 1px solid var(--ot-border);
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.035);
    }

    .onboarding-tasks-page > .d-flex:first-child h4 {
        color: #172033;
        font-size: 1.35rem;
        letter-spacing: -0.035em;
    }

    .onboarding-tasks-page .card {
        border: 1px solid var(--ot-border) !important;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.045) !important;
    }

    .onboarding-tasks-page .card-header,
    .onboarding-tasks-page .card-footer {
        background: #fff !important;
        border-color: var(--ot-border) !important;
    }

    .onboarding-tasks-page .card-header {
        padding: 1rem 1.15rem !important;
    }

    .onboarding-tasks-page .card-body {
        padding: 1.15rem;
    }

    /* Summary cards */
    .onboarding-tasks-page .row.g-3.mb-4 > [class*="col-"] .card {
        min-height: 106px;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .onboarding-tasks-page .row.g-3.mb-4 > [class*="col-"] .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08) !important;
    }

    .onboarding-tasks-page .row.g-3.mb-4 .card-body {
        padding: 1rem 1.1rem;
    }

    .onboarding-tasks-page .row.g-3.mb-4 h3 {
        color: #172033;
        font-size: 1.75rem;
        letter-spacing: -0.04em;
    }

    .onboarding-tasks-page .row.g-3.mb-4 .rounded-3 {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        padding: 0 !important;
        border-radius: 12px !important;
    }

    /* Search and filter controls */
    .onboarding-tasks-page .form-label {
        color: #344054;
        font-size: .82rem;
        margin-bottom: .45rem;
    }

    .onboarding-tasks-page .form-control,
    .onboarding-tasks-page .form-select {
        min-height: 41px;
        border-color: #d8e0eb;
        border-radius: 8px;
        color: #253047;
        font-size: .9rem;
        box-shadow: none;
    }

    .onboarding-tasks-page .form-control::placeholder {
        color: #98a2b3;
    }

    .onboarding-tasks-page .form-control:focus,
    .onboarding-tasks-page .form-select:focus {
        border-color: #80aaff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
    }

    .onboarding-tasks-page .btn {
        border-radius: 8px;
        font-weight: 600;
        transition: background-color .15s ease, border-color .15s ease, transform .15s ease;
    }

    .onboarding-tasks-page .btn-primary {
        background: var(--ot-primary);
        border-color: var(--ot-primary);
    }

    .onboarding-tasks-page .btn-primary:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
    }

    /* Task table */
    .onboarding-tasks-page .table-responsive {
        border-radius: 0 0 12px 12px;
    }

    .onboarding-tasks-page .table {
        color: #344054;
        font-size: .88rem;
    }

    .onboarding-tasks-page .table > :not(caption) > * > * {
        padding-top: 15px;
        padding-bottom: 15px;
        border-bottom-color: #edf0f5;
        vertical-align: middle;
    }

    .onboarding-tasks-page .table thead th {
        background: #f7f9fc;
        color: #536176;
        white-space: nowrap;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .035em;
        text-transform: uppercase;
        border-bottom: 1px solid #e5eaf2;
    }

    .onboarding-tasks-page .table tbody tr {
        transition: background-color .15s ease;
    }

    .onboarding-tasks-page .table-hover > tbody > tr:hover > * {
        --bs-table-accent-bg: #f7faff;
        color: inherit;
    }

    .onboarding-tasks-page .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .onboarding-tasks-page .table .fw-semibold {
        color: #202b3c !important;
        font-weight: 650 !important;
    }

    .onboarding-tasks-page .table .badge {
        font-size: .72rem;
        font-weight: 600;
        border-radius: 6px;
        padding: .35rem .5rem;
    }

    .onboarding-tasks-page .task-status-select {
        min-width: 135px;
        min-height: 35px;
        padding-top: .35rem;
        padding-bottom: .35rem;
        font-size: .8rem;
        font-weight: 650;
        border-radius: 8px;
        cursor: pointer;
    }

    .onboarding-tasks-page .task-status-select:focus {
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .onboarding-tasks-page .task-status-select.status-changed {
        border: 2px solid #2563eb;
    }

    .onboarding-tasks-page .table .btn.btn-sm {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        margin-left: 3px;
    }

    .onboarding-tasks-page .table .btn.btn-sm i {
        font-size: .82rem;
    }

    .onboarding-tasks-page .card-footer .small {
        line-height: 1.55;
    }

    .onboarding-tasks-page .pagination {
        gap: 4px;
        margin-bottom: 0;
    }

    .onboarding-tasks-page .pagination .page-link {
        border-radius: 7px;
        border-color: var(--ot-border);
        color: #475569;
        font-size: .85rem;
    }

    .onboarding-tasks-page .pagination .active .page-link {
        background: var(--ot-primary);
        border-color: var(--ot-primary);
        color: #fff;
    }

    .onboarding-tasks-page .alert {
        border-radius: 10px;
        border: 1px solid transparent;
    }

    @media (max-width: 1199.98px) {
        .onboarding-tasks-page .row.g-3.mb-4 > [class*="col-"] {
            flex: 0 0 auto;
        }
    }

    @media (max-width: 767.98px) {
        .onboarding-tasks-page {
            padding-top: 1rem !important;
        }

        .onboarding-tasks-page > .d-flex:first-child {
            padding: 1rem;
        }

        .onboarding-tasks-page > .d-flex:first-child h4 {
            font-size: 1.15rem;
        }

        .onboarding-tasks-page .card-header {
            padding: .9rem 1rem !important;
        }

        .onboarding-tasks-page .card-body {
            padding: 1rem;
        }

        .onboarding-tasks-page .row.g-3.mb-4 h3 {
            font-size: 1.45rem;
        }

        .onboarding-tasks-page .row.g-3.mb-4 .card-body {
            padding: .85rem;
        }

        .onboarding-tasks-page .row.g-3.mb-4 .rounded-3 {
            width: 36px;
            height: 36px;
        }

        .onboarding-tasks-page .table > :not(caption) > * > * {
            padding: 11px 10px;
        }

        .onboarding-tasks-page .card-footer .d-flex {
            align-items: stretch !important;
        }

        .onboarding-tasks-page #bulkStatusForm {
            width: 100%;
        }

        .onboarding-tasks-page #bulkStatusForm .btn {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.task-status-select[form="bulkStatusForm"]').forEach(function (select) {
            select.addEventListener('change', function () {
                const changed = this.value !== this.dataset.originalStatus;
                this.classList.toggle('status-changed', changed);
            });
        });
    });
</script>
@endpush