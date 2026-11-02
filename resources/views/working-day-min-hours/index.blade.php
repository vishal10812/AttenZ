@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 working-hours-page">

    {{-- Success / Validation Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-eyebrow mb-2">
                <i class="fa-solid fa-calendar-check me-2"></i>
                ATTENDANCE MANAGEMENT
            </div>

            <h2 class="page-title mb-2">Working Day Hours</h2>

            <p class="page-subtitle mb-0">
                View the minimum required working hours configured for each day.
            </p>
        </div>

        <div class="readonly-badge">
            <i class="fa-solid fa-pen-to-square me-2"></i>
            Manage working hours
        </div>
    </div>

    {{-- Working Hours Table Card --}}
    <div class="working-hours-card">

        <div class="card-heading">
            <div class="heading-icon">
                <i class="fa-solid fa-calendar-days"></i>
            </div>

            <div>
                <h4 class="mb-1">Day-wise Working Hours</h4>
                <p class="mb-0">
                    Minimum working hours required for each day of the week.
                </p>
            </div>

            <div class="ms-auto current-config">
                <span>Effective from</span>
                <div>
                    <i class="fa-regular fa-calendar me-2"></i>
                    Current Configuration
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table working-hours-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 14%;">S. No.</th>
                        <th>Day</th>
                        <th class="text-end" style="width: 22%;">
                            Minimum Working Hours
                        </th>
                        <th class="text-center" style="width: 22%;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($workingDays as $workingDay)
                        @php
                            $dayName = ucfirst(strtolower($workingDay->day));

                            $dayColors = [
                                'Monday'    => 'blue',
                                'Tuesday'   => 'green',
                                'Wednesday' => 'purple',
                                'Thursday'  => 'orange',
                                'Friday'    => 'red',
                                'Saturday'  => 'cyan',
                                'Sunday'    => 'gray',
                            ];

                            $dayColor = $dayColors[$dayName] ?? 'blue';
                        @endphp

                        <tr>
                            <td class="serial-number">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </td>

                            <td>
                                <div class="day-cell">
                                    <div class="day-icon {{ $dayColor }}">
                                        <i class="fa-regular fa-calendar-days"></i>
                                    </div>

                                    <span class="day-name">
                                        {{ $dayName }}
                                    </span>
                                </div>
                            </td>

                            <td class="text-end">
                                <span class="hours-badge">
                                    <i class="fa-regular fa-clock me-2"></i>
                                    {{ number_format((float) $workingDay->minimum_hours, 2) }}
                                    hours
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    {{-- Edit button opens the edit modal --}}
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editWorkingDay{{ $workingDay->id }}"
                                        title="Edit working hours">
                                        <i class="fa-solid fa-pen-to-square me-1"></i>
                                        Edit
                                    </button>
                                </div>

                                {{-- Edit Modal --}}
                                <div class="modal fade" id="editWorkingDay{{ $workingDay->id }}" tabindex="-1"
                                     aria-labelledby="editWorkingDayLabel{{ $workingDay->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content text-start">
                                            <form action="{{ route('working-day-hours.update', $workingDay->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editWorkingDayLabel{{ $workingDay->id }}">
                                                        <i class="fa-solid fa-pen-to-square me-2"></i>
                                                        Edit {{ $dayName }} Working Hours
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <label for="minimum_hours{{ $workingDay->id }}" class="form-label">
                                                        Minimum Working Hours
                                                    </label>
                                                    <input
                                                        type="number"
                                                        name="minimum_hours"
                                                        id="minimum_hours{{ $workingDay->id }}"
                                                        class="form-control"
                                                        min="0"
                                                        max="24"
                                                        step="0.01"
                                                        value="{{ old('minimum_hours', $workingDay->minimum_hours) }}"
                                                        required>
                                                    <small class="text-muted">
                                                        Enter a value between 0 and 24 hours.
                                                    </small>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                        Cancel
                                                    </button>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fa-solid fa-floppy-disk me-1"></i>
                                                        Save Changes
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fa-regular fa-calendar-xmark"></i>
                                    <h5>No working hours found</h5>
                                    <p class="mb-0">
                                        No working day configuration is available.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span>
                <i class="fa-solid fa-circle-info me-2"></i>
                Working hours are displayed as configured in the system.
            </span>

            <span>
                Total days: <strong>{{ $workingDays->count() }}</strong>
            </span>
        </div>

    </div>
</div>

<style>
    .working-hours-page {
        color: #172b4d;
    }

    .page-eyebrow {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .page-eyebrow i {
        color: #1677ff;
    }

    .page-title {
        color: #142744;
        font-size: 28px;
        font-weight: 750;
        letter-spacing: -0.6px;
    }

    .page-subtitle {
        color: #718096;
        font-size: 15px;
    }

    .readonly-badge {
        display: inline-flex;
        align-items: center;
        padding: 11px 17px;
        color: #07866f;
        background: #eafbf5;
        border: 1px solid #c9f4e5;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .working-hours-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e5ebf3;
        border-radius: 17px;
        box-shadow: 0 5px 20px rgba(20, 39, 68, 0.045);
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 25px 28px;
    }

    .heading-icon {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        color: #1769ff;
        background: #edf3ff;
        border-radius: 16px;
        font-size: 25px;
    }

    .card-heading h4 {
        color: #172b4d;
        font-size: 21px;
        font-weight: 700;
    }

    .card-heading p {
        color: #78869a;
        font-size: 14px;
    }

    .current-config {
        text-align: right;
    }

    .current-config > span {
        display: block;
        margin-bottom: 5px;
        color: #94a3b8;
        font-size: 12px;
    }

    .current-config > div {
        padding: 9px 13px;
        color: #64748b;
        background: #f5f7fa;
        border-radius: 8px;
        font-size: 13px;
        white-space: nowrap;
    }

    .table-responsive {
        padding: 0 27px;
    }

    .working-hours-table {
        border: 1px solid #e7edf5;
        border-radius: 10px;
        overflow: hidden;
    }

    .working-hours-table thead th {
        padding: 15px 18px;
        color: #526782;
        background: #f0f5fd;
        border-bottom: 1px solid #e4ebf5;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.35px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .working-hours-table tbody td {
        padding: 12px 18px;
        border-bottom: 1px solid #edf1f6;
        color: #263b57;
        font-size: 14px;
    }

    .working-hours-table tbody tr:last-child td {
        border-bottom: none;
    }

    .working-hours-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .working-hours-table tbody tr:hover {
        background: #f7faff;
    }

    .serial-number {
        color: #536780 !important;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .day-cell {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .day-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        font-size: 17px;
    }

    .day-name {
        color: #243953;
        font-weight: 600;
    }

    .day-icon.blue {
        color: #1677ff;
        background: #e9f2ff;
    }

    .day-icon.green {
        color: #079669;
        background: #e3fbf1;
    }

    .day-icon.purple {
        color: #8449e8;
        background: #f0e9ff;
    }

    .day-icon.orange {
        color: #ed801c;
        background: #fff1df;
    }

    .day-icon.red {
        color: #e34c59;
        background: #ffeaed;
    }

    .day-icon.cyan {
        color: #089bb4;
        background: #e0faff;
    }

    .day-icon.gray {
        color: #64748b;
        background: #edf1f5;
    }

    .hours-badge {
        display: inline-flex;
        align-items: center;
        padding: 9px 13px;
        color: #0866df;
        background: #eaf3ff;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 650;
        white-space: nowrap;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-edit {
        color: #1769ff;
        background: #edf3ff;
        border: 1px solid #d9e7ff;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-edit:hover {
        color: #fff;
        background: #1769ff;
        border-color: #1769ff;
    }

    .modal-content {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 15px 45px rgba(20, 39, 68, 0.18);
    }

    .modal-header {
        border-bottom-color: #edf1f6;
    }

    .modal-footer {
        border-top-color: #edf1f6;
    }

    .table-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 12px;
        margin-top: 0;
        padding: 18px 28px;
        color: #7b8ba1;
        background: #fbfcfe;
        border-top: 1px solid #edf1f6;
        font-size: 12px;
    }

    .table-footer strong {
        color: #344966;
    }

    .empty-state {
        color: #8291a6;
    }

    .empty-state > i {
        margin-bottom: 14px;
        color: #9aacc2;
        font-size: 34px;
    }

    .empty-state h5 {
        color: #344966;
        font-weight: 650;
    }

    .empty-state p {
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 23px;
        }

        .card-heading {
            flex-wrap: wrap;
            padding: 20px;
        }

        .heading-icon {
            width: 48px;
            height: 48px;
            font-size: 20px;
        }

        .card-heading h4 {
            font-size: 18px;
        }

        .current-config {
            width: 100%;
            margin-left: 0 !important;
            text-align: left;
        }

        .table-responsive {
            padding: 0 12px;
        }

        .working-hours-table thead th,
        .working-hours-table tbody td {
            padding: 12px 10px;
            font-size: 12px;
        }

        .day-cell {
            gap: 9px;
        }

        .day-icon {
            width: 34px;
            height: 34px;
        }

        .hours-badge {
            padding: 8px;
            font-size: 12px;
        }

        .action-buttons {
            min-width: 130px;
            gap: 5px;
        }

        .action-buttons .btn {
            padding: 6px 8px;
            font-size: 11px;
        }

        .table-footer {
            padding: 16px;
        }
    }
</style>
@endsection