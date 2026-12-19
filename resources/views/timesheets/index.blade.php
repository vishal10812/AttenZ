@extends('layouts.app')

@section('title', 'My Timesheets | Unibs Tools')

@push('styles')
    <style>
        .ts-idx-wrap {
            max-width: 1460px;
            margin: 0 auto;
            padding: 8px 4px 28px;
        }

        .ts-idx-header {
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
            border-radius: 18px;
            padding: 20px 26px;
            color: #ffffff;
            box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);
            margin-bottom: 18px;
        }

        .ts-idx-icon {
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

        .ts-new-btn {
            background: #ffffff;
            color: #1d4ed8;
            border: 1px solid #ffffff;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.16);
            transition: all 0.15s ease;
        }

        .ts-new-btn:hover {
            background: #eff6ff;
            color: #1e40af;
            transform: translateY(-1px);
        }

        .ts-stat-card {
            border-radius: 14px;
            padding: 14px 18px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.03);
            height: 100%;
        }

        .ts-table-card {
            border: 1px solid #dbe3ef;
            border-top: 3px solid #2563eb;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .ts-table-toolbar {
            background: linear-gradient(90deg, #f8fafc 0%, #eff6ff 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 18px;
        }

        .ts-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
        }

        .ts-table tbody td {
            padding: 13px 16px;
            vertical-align: middle;
            border-color: #f1f5f9;
        }

        .ts-table tbody tr {
            transition: background 0.14s ease;
        }

        .ts-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .ts-action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            transition: all 0.15s ease;
        }

        .ts-action-btn:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            transform: translateY(-1px);
        }

        .ts-badge-status {
            font-size: 11.5px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
    </style>
@endpush

@section('content')
    @php
        $pageItems = $timesheets->getCollection();
        $approvedCount = $pageItems->where('status', 'approved')->count();
        $submittedCount = $pageItems->where('status', 'submitted')->count();
        $draftRejectedCount = $pageItems->whereIn('status', ['draft', 'rejected'])->count();
    @endphp

    <div class="container-fluid ts-idx-wrap">
        @include('partials.message')

        {{-- Executive Header --}}
        <div class="ts-idx-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="ts-idx-icon">
                    <i class="fa-solid fa-clock"></i>
                </span>
                <div>
                    <h4 class="fw-bold mb-0 text-white">My Timesheets</h4>
                    <small style="color: rgba(255,255,255,0.82);">
                        Total Timesheets: <strong>{{ $timesheets->total() }}</strong>
                    </small>
                </div>
            </div>

            <a href="{{ route('timesheets.create') }}" class="ts-new-btn">
                <i class="fa fa-plus"></i> New Timesheet
            </a>
        </div>

        {{-- Quick Summary Strip --}}
        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3">
                <div class="ts-stat-card d-flex align-items-center gap-3">
                    <span class="rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-layer-group"></i>
                    </span>
                    <div>
                        <div class="text-muted small fw-semibold">Total Records</div>
                        <div class="fw-bold fs-5 text-dark">{{ $timesheets->total() }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="ts-stat-card d-flex align-items-center gap-3">
                    <span class="rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <div>
                        <div class="text-muted small fw-semibold">Approved (Page)</div>
                        <div class="fw-bold fs-5 text-success">{{ $approvedCount }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="ts-stat-card d-flex align-items-center gap-3">
                    <span class="rounded-3 bg-info-subtle text-primary d-inline-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-paper-plane"></i>
                    </span>
                    <div>
                        <div class="text-muted small fw-semibold">Submitted (Page)</div>
                        <div class="fw-bold fs-5 text-primary">{{ $submittedCount }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="ts-stat-card d-flex align-items-center gap-3">
                    <span class="rounded-3 bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </span>
                    <div>
                        <div class="text-muted small fw-semibold">Draft / Rejected</div>
                        <div class="fw-bold fs-5 text-dark">{{ $draftRejectedCount }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="ts-table-card">
            <div class="ts-table-toolbar d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="fw-bold text-dark" style="font-size: 14px;">
                    <i class="fa-solid fa-list-check text-primary me-1"></i> Weekly Timesheet Log
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <input type="text" id="tsQuickSearch" class="form-control form-control-sm"
                        placeholder="Filter by week..." style="width: 190px; border-radius: 8px;">

                    <select id="tsStatusFilter" class="form-select form-select-sm" style="width: 145px; border-radius: 8px;">
                        <option value="">All Status</option>
                        <option value="draft">Draft</option>
                        <option value="submitted">Submitted</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table ts-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Week</th>
                            <th>Total Hours</th>
                            <th>Total Minutes</th>
                            <th>Total Time</th>
                            <th width="140" class="text-center">Status</th>
                            <th width="190" class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="tsTableBody">
                        @forelse($timesheets as $timesheet)
                            @php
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

                                if ($displayHours <= 0 && $displayMinutes <= 0 && (float) $timesheet->total_time > 0) {
                                    $displayTotalTime = (float) $timesheet->total_time;
                                }
                            @endphp

                            <tr class="ts-row" data-week="{{ strtolower($timesheet->week_range) }}"
                                data-status="{{ strtolower($timesheet->status) }}">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width: 36px; height: 36px;">
                                            <i class="fa-solid fa-calendar-week"></i>
                                        </div>
                                        <div class="fw-semibold text-dark">
                                            {{ $timesheet->week_range }}
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="fw-bold text-dark">{{ $displayHours }}</span>
                                    <small class="text-muted">hrs</small>
                                </td>

                                <td>
                                    <span class="fw-bold text-dark">{{ $displayMinutes }}</span>
                                    <small class="text-muted">min</small>
                                </td>

                                <td>
                                    <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 rounded-2" style="font-size: 12px;">
                                        {{ number_format($displayTotalTime, 2) }} hrs
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if ($timesheet->status === 'draft')
                                        <span class="ts-badge-status bg-secondary-subtle text-secondary">
                                            <i class="fa-regular fa-file"></i> Draft
                                        </span>
                                    @elseif($timesheet->status === 'submitted')
                                        <span class="ts-badge-status bg-primary-subtle text-primary">
                                            <i class="fa-solid fa-paper-plane"></i> Submitted
                                        </span>
                                    @elseif($timesheet->status === 'approved')
                                        <span class="ts-badge-status bg-success-subtle text-success">
                                            <i class="fa-solid fa-circle-check"></i> Approved
                                        </span>
                                    @elseif($timesheet->status === 'rejected')
                                        <span class="ts-badge-status bg-danger-subtle text-danger">
                                            <i class="fa-solid fa-circle-xmark"></i> Rejected
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        @if (in_array($timesheet->status, ['draft', 'rejected']))
                                            <a href="{{ route('timesheets.edit', $timesheet->id) }}"
                                                class="ts-action-btn" title="Edit Timesheet">
                                                <i class="fa-solid fa-pen text-warning"></i>
                                            </a>

                                            <form action="{{ route('timesheets.submit', $timesheet->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="ts-action-btn"
                                                    onclick="return confirm('Submit this timesheet?')" title="Submit Timesheet">
                                                    <i class="fa-solid fa-check-circle text-success"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('timesheets.destroy', $timesheet->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ts-action-btn"
                                                    onclick="return confirm('Delete this timesheet?')" title="Delete Timesheet">
                                                    <i class="fa-solid fa-trash text-danger"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('timesheets.show', $timesheet->id) }}"
                                            class="ts-action-btn" title="View Timesheet">
                                            <i class="fa fa-eye text-info"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open text-secondary fs-2 mb-2 d-block opacity-50"></i>
                                    <div class="fw-semibold text-dark">No Timesheets Found</div>
                                    <small>Click "New Timesheet" above to log your weekly hours.</small>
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
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('tsQuickSearch');
            const statusSelect = document.getElementById('tsStatusFilter');
            const rows = document.querySelectorAll('.ts-row');

            function filterRows() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const status = (statusSelect?.value || '').trim().toLowerCase();

                rows.forEach(row => {
                    const weekText = row.dataset.week || '';
                    const rowStatus = row.dataset.status || '';
                    const matchesWeek = !q || weekText.includes(q);
                    const matchesStatus = !status || rowStatus === status;
                    row.style.display = (matchesWeek && matchesStatus) ? '' : 'none';
                });
            }

            searchInput?.addEventListener('input', filterRows);
            statusSelect?.addEventListener('change', filterRows);
        });
    </script>
@endpush
