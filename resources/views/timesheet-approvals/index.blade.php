@extends('layouts.app')

@section('title', 'Timesheet Approvals | Unibs Tools')

@push('styles')
    <style>
        .tsa-wrap {
            max-width: 1500px;
            margin: 0 auto;
            padding: 8px 4px 28px;
        }

        .tsa-header {
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
            border-radius: 18px;
            padding: 20px 26px;
            color: #ffffff;
            box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);
            margin-bottom: 18px;
        }

        .tsa-header-icon {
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

        .tsa-table-card {
            border: 1px solid #dbe3ef;
            border-top: 3px solid #2563eb;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .tsa-toolbar {
            background: linear-gradient(90deg, #f8fafc 0%, #eff6ff 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 18px;
        }

        .tsa-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
            white-space: nowrap;
        }

        .tsa-table tbody td {
            padding: 13px 16px;
            vertical-align: middle;
            border-color: #f1f5f9;
            font-size: 13.5px;
        }

        .tsa-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .tsa-avatar {
            width: 34px;
            height: 34px;
            min-width: 34px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        .tsa-view-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #bae6fd;
            background: #f0f9ff;
            color: #0284c7;
            transition: all 0.15s ease;
        }

        .tsa-view-btn:hover {
            background: #e0f2fe;
            transform: translateY(-1px);
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid tsa-wrap">
        @include('partials.message')

        {{-- Executive Header --}}
        <div class="tsa-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="tsa-header-icon">
                    <i class="fa-solid fa-user-check"></i>
                </span>
                <div>
                    <h4 class="mb-0 fw-bold text-white">Timesheet Approvals</h4>
                    <small style="color: rgba(255,255,255,0.82);">
                        Total Records: <strong>{{ $timesheets->total() }}</strong>
                    </small>
                </div>
            </div>

            {{-- Status Filter --}}
            <form method="GET" action="{{ route('timesheet-approvals.index') }}" class="d-flex align-items-center gap-2">
                @if (request('employee'))
                    <input type="hidden" name="employee" value="{{ request('employee') }}">
                @endif

                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm fw-semibold rounded-3 border-0 shadow-sm"
                    style="min-width: 140px; height: 36px;">
                    <option value="submitted" {{ $status == 'submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All</option>
                </select>
            </form>
        </div>

        {{-- Table Card --}}
        <div class="tsa-table-card">
            <div class="tsa-toolbar d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="fw-bold text-dark" style="font-size: 14px;">
                    <i class="fa-solid fa-list-check text-primary me-1"></i> Approval Queue
                </div>

                <div class="input-group input-group-sm" style="max-width: 260px;">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fa-solid fa-magnifying-glass text-muted" style="font-size: 12px;"></i>
                    </span>
                    <input type="text" id="employeeSearch" class="form-control border-start-0"
                        placeholder="Search employee..." value="{{ request('employee') }}" autocomplete="off">
                </div>
            </div>

            <div class="table-responsive">
                <table id="timesheetTable" class="table tsa-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Submitted At</th>
                            <th>Hours</th>
                            <th class="text-center">Status</th>
                            <th width="110" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($timesheets as $timesheet)
                            @php
                                $empName = $timesheet->user?->name ?? '-';
                                $totalHours = (int) ($timesheet->total_hours ?? 0);
                                $totalMinutes = (int) ($timesheet->total_minutes ?? 0);

                                if ($totalMinutes > 60) {
                                    $displayHours = intdiv($totalMinutes, 60);
                                    $displayMinutes = $totalMinutes % 60;
                                } else {
                                    $displayHours = $totalHours;
                                    $displayMinutes = $totalMinutes;
                                    if ($displayMinutes >= 60) {
                                        $displayHours += intdiv($displayMinutes, 60);
                                        $displayMinutes = $displayMinutes % 60;
                                    }
                                }

                                $displayTotalTime = round($displayHours + $displayMinutes / 60, 2);
                            @endphp

                            <tr>
                                <td class="employee-name">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="tsa-avatar">{{ strtoupper(mb_substr($empName, 0, 1)) }}</span>
                                        <span class="fw-semibold text-dark">{{ $empName }}</span>
                                    </div>
                                </td>

                                <td>{{ $timesheet->week_start?->format('d M Y') }}</td>
                                <td>{{ $timesheet->week_end?->format('d M Y') }}</td>
                                <td class="text-secondary">
                                    @if ($timesheet->user_submission_at)
                                        {{ $timesheet->user_submission_at->format('d M Y h:i A') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 rounded-2" style="font-size: 12px;">
                                        {{ number_format($displayTotalTime, 2) }} hrs
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if ($timesheet->status === 'submitted')
                                        <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">Submitted</span>
                                    @elseif($timesheet->status === 'approved')
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Approved</span>
                                    @elseif($timesheet->status === 'draft')
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-2">Draft</span>
                                    @elseif($timesheet->status === 'rejected')
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">Rejected</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('timesheet-approvals.show', $timesheet->id) }}"
                                        class="tsa-view-btn" title="View">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fs-2 mb-2 d-block opacity-50"></i>
                                    <div class="fw-semibold text-dark">No Timesheets Found</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($timesheets->hasPages())
                <div class="card-footer bg-white border-top py-3 px-3">
                    {{ $timesheets->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Employee Search --}}
    @push('scripts')
        <script>
            $(document).ready(function() {
                let searchTimer;

                $('#employeeSearch').on('keyup', function() {
                    let employee = $(this).val().trim();
                    clearTimeout(searchTimer);

                    searchTimer = setTimeout(function() {
                        let url = new URL(
                            "{{ route('timesheet-approvals.index') }}",
                            window.location.origin
                        );

                        url.searchParams.set('status', "{{ $status }}");

                        if (employee !== '') {
                            url.searchParams.set('employee', employee);
                        } else {
                            url.searchParams.delete('employee');
                        }

                        url.searchParams.delete('page');
                        window.location.href = url.toString();
                    }, 500);
                });
            });
        </script>
    @endpush
@endsection
