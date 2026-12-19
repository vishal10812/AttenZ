@extends('layouts.app')

@section('title', 'Location Assignments')

@push('styles')
    <style>
        .ual-wrap {
            max-width: 1460px;
            margin: 0 auto;
        }

        .ual-header-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .ual-title-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ual-title-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.24);
            flex-shrink: 0;
        }

        .ual-kpi-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }

        .ual-kpi-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .ual-kpi-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .ual-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .ual-toolbar {
            padding: 14px 20px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .ual-search-wrap {
            position: relative;
            width: 280px;
            max-width: 100%;
        }

        .ual-search-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .ual-search-input {
            padding-left: 34px !important;
            height: 38px;
            border-radius: 10px !important;
            font-size: 13px;
            border: 1px solid #cbd5e1;
        }

        .ual-table thead th {
            background: #f8fafc !important;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .ual-table tbody td {
            padding: 12px 16px;
            font-size: 13.5px;
            vertical-align: middle;
            border-color: #f1f5f9;
            color: #1e293b;
        }

        .ual-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .ual-avatar {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ual-footer {
            padding: 12px 18px;
            background: #ffffff;
            border-top: 1px solid #eef2f6;
        }

        /* Dark Theme Support */
        body.dashboard-dark .ual-card,
        body.dashboard-dark .ual-kpi-chip {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .ual-toolbar,
        body.dashboard-dark .ual-footer {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .ual-table thead th {
            background: #0b1324 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .ual-table tbody td {
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid ual-wrap py-2">

        {{-- Header Bar --}}
        <div class="ual-header-bar">
            <div class="ual-title-group">
                <span class="ual-title-icon">
                    <i class="fa-solid fa-users-gear"></i>
                </span>
                <div>
                    <h4 class="mb-0 fw-bold text-dark">
                        Location Assignments
                        @if ($location)
                            <span class="text-primary">· {{ $location->location_name }}</span>
                        @endif
                    </h4>
                    <p class="mb-0 text-muted" style="font-size: 12.5px;">
                        Manage assigned employees and their shift schedules for this location
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('attendance-locations.index') }}"
                    class="btn btn-light border fw-semibold px-3 py-2 rounded-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                </a>

                @if ($location)
                    <a href="{{ route('user-attendance-locations.create', ['attendance_location_id' => $location->id]) }}"
                        class="btn btn-primary fw-semibold px-3 py-2 rounded-3 shadow-sm">
                        <i class="fa-solid fa-plus me-1"></i> Add Assignment
                    </a>
                @endif
            </div>
        </div>

        @php
            $items = collect($assignments->items() ?? $assignments);
            $activeCount = $items->where('status', 'active')->count();
            $inactiveCount = $items->where('status', '!=', 'active')->count();
        @endphp

        {{-- KPI Strip --}}
        <div class="ual-kpi-strip">
            <div class="ual-kpi-chip">
                <span class="ual-kpi-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-user-check"></i>
                </span>
                <div>
                    <div class="text-muted" style="font-size: 11px; font-weight: 600;">Total Assignments</div>
                    <div class="fw-bold text-dark" style="font-size: 15px;">
                        {{ method_exists($assignments, 'total') ? $assignments->total() : $items->count() }}
                    </div>
                </div>
            </div>

            <div class="ual-kpi-chip">
                <span class="ual-kpi-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
                <div>
                    <div class="text-muted" style="font-size: 11px; font-weight: 600;">Active / Inactive</div>
                    <div class="fw-bold text-dark" style="font-size: 15px;">{{ $activeCount }} / {{ $inactiveCount }}</div>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="ual-card">
            <div class="ual-toolbar">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-list-ul text-primary"></i>
                    <span class="fw-semibold text-dark" style="font-size: 14px;">Assigned Users</span>
                </div>

                <div class="ual-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="ualSearch" class="form-control ual-search-input"
                        placeholder="Search user or shift...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0 ual-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Location</th>
                            <th>Shift Schedule</th>
                            <th class="text-center">Status</th>
                            <th width="130" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($assignments as $row)
                            @php
                                $uName = $row->user?->name ?? '-';
                                $uInitial = strtoupper(mb_substr(trim($uName), 0, 1)) ?: 'U';
                                $lName = $row->attendanceLocation?->location_name ?? '-';
                                $sName = $row->shiftSchedule?->shift_schedule ?? '-';
                            @endphp
                            <tr class="ual-row"
                                data-search="{{ strtolower($uName . ' ' . $lName . ' ' . $sName) }}">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="ual-avatar">{{ $uInitial }}</span>
                                        <span class="fw-semibold text-dark">{{ $uName }}</span>
                                    </div>
                                </td>

                                <td class="fw-medium">{{ $lName }}</td>

                                <td>
                                    @if ($sName !== '-')
                                        <span class="badge bg-primary-subtle text-primary rounded-2 px-2 py-1 fw-semibold">
                                            <i class="fa-regular fa-clock me-1"></i>{{ $sName }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if ($row->status === 'active')
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1 fw-semibold">
                                            {{ ucfirst($row->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('user-attendance-locations.edit', $row->id) }}"
                                            class="btn btn-outline-primary btn-sm rounded-3" title="Edit Assignment">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('user-attendance-locations.destroy', $row->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm rounded-3"
                                                onclick="return confirm('Delete this assignment?')" title="Delete Assignment">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-user-slash fs-2 mb-2 d-block opacity-50"></i>
                                    No Records Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($assignments instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="ual-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="text-muted" style="font-size: 12.5px;">
                        Showing <strong>{{ $assignments->firstItem() ?? 0 }}</strong> to
                        <strong>{{ $assignments->lastItem() ?? 0 }}</strong> of
                        <strong>{{ $assignments->total() }}</strong> assignments
                    </div>
                    <div>
                        {{ $assignments->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('ualSearch')?.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.ual-row').forEach(row => {
                row.style.display = (!q || (row.dataset.search || '').includes(q)) ? '' : 'none';
            });
        });
    </script>
@endpush
