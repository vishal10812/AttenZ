@extends('layouts.app')

@section('title', 'Manager Attendance Approvals | Unibs Tools')

@push('styles')
<style>
    .approval-btn {
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 50%;
        color: #fff;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
        transition: .2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .approve-btn { background: #1dbb1d; }
    .reject-btn { background: #e20d0d; }
    .approval-btn:hover { transform: scale(1.08); }

    .table tbody tr td,
    .table thead tr th {
        padding: .3rem .5rem;
        font-size: 13px;
        vertical-align: middle;
    }

    .request-meta {
        color: #6c757d;
        font-size: 12px;
    }
</style>
@endpush

@section('content')
<div class="container mt-4">
    @include('partials.message')

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1 fw-semibold text-primary">Attendance Punch Approval Requests</h5>
                <div class="request-meta">Review employee and admin-submitted Punch In / Punch Out requests.</div>
            </div>

            <form method="GET" action="{{ route('manager.attendance.requests') }}">
                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                    <option value="pending" {{ request('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All</option>
                </select>
            </form>
        </div>

        <div class="card-body table-responsive">
            <table id="attendanceRequestsTable" class="table table-bordered table-hover align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Employee</th>
                        <th>Punch Date</th>
                        <th>Punch Time</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Employee / Admin Remarks</th>
                        <th>Approver Remarks</th>
                        <th width="150" class="text-center">Actions</th>
                    </tr>
                    <tr class="table-light filter-row">
                        <th><input type="text" class="form-control form-control-sm att-filter" data-col="0" placeholder="Filter employee"></th>
                        <th><input type="text" class="form-control form-control-sm att-filter" data-col="1" placeholder="Filter date"></th>
                        <th><input type="text" class="form-control form-control-sm att-filter" data-col="2" placeholder="Filter time/type"></th>
                        <th><input type="text" class="form-control form-control-sm att-filter" data-col="3" placeholder="Filter location"></th>
                        <th></th>
                        <th><input type="text" class="form-control form-control-sm att-filter" data-col="5" placeholder="Filter remarks"></th>
                        <th><input type="text" class="form-control form-control-sm att-filter" data-col="6" placeholder="Filter remarks"></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                        <tr>
                            <td>{{ $request->user?->name ?? '-' }}</td>
                            <td>{{ $request->attendance_date ? \Carbon\Carbon::parse($request->attendance_date)->format('d-M-Y') : '-' }}</td>
                            <td class="fw-bold">
                                {{ $request->punch_at ? \Carbon\Carbon::parse($request->punch_at)->format('h:i A') : '-' }}
                                <span class="badge bg-info text-dark">{{ ucfirst($request->punch_type ?? '-') }}</span>
                            </td>
                            <td>
                                {{ $request->attendanceLocation?->location_name ?? ($request->location ?? '-') }}
                                @if(!empty($request->location_type))
                                    <div class="request-meta">{{ ucfirst(str_replace('_', ' ', $request->location_type)) }}</div>
                                @endif
                            </td>
                            <td>
                                @php($currentStatus = strtolower((string) $request->status))
                                <span class="badge
                                    @if($currentStatus === 'approved' || $currentStatus === 'auto_approved') bg-success
                                    @elseif($currentStatus === 'rejected') bg-danger
                                    @elseif($currentStatus === 'pending') bg-warning text-dark
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $currentStatus ?: 'unknown')) }}
                                </span>
                                @if(strtolower((string) $request->punch_source) === 'manual' && $request->created_by && $request->created_by !== $request->user_id)
                                    <div class="request-meta">Submitted by admin</div>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $request->remarks ?: 'None' }}</small></td>
                            <td>
                                @if($currentStatus === 'pending')
                                    <textarea name="manager_remarks" form="process-form-{{ $request->id }}"
                                        class="form-control form-control-sm" rows="2" required
                                        placeholder="Enter approval/rejection remarks..."></textarea>
                                @else
                                    <small>{{ $request->manager_remarks ?? $request->remarks ?? '-' }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($currentStatus === 'pending')
                                    <form id="process-form-{{ $request->id }}" method="POST"
                                        action="{{ route('manager.attendance.process', $request->id) }}"
                                        class="d-inline-flex align-items-center gap-1">
                                        @csrf
                                        <button type="submit" name="status" value="approved"
                                            class="approval-btn approve-btn" title="Approve" aria-label="Approve"
                                            onclick="return confirm('Approve this punch request?')">✓</button>
                                        <button type="submit" name="status" value="rejected"
                                            class="approval-btn reject-btn" title="Reject" aria-label="Reject"
                                            onclick="return confirm('Reject this punch request?')">✕</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No punch requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.att-filter').on('keyup change', function () {
            const filters = {};
            $('.att-filter').each(function () {
                filters[$(this).data('col')] = String($(this).val() || '').toLowerCase().trim();
            });

            $('#attendanceRequestsTable tbody tr').each(function () {
                const $row = $(this);
                // Keep the "no requests" row visible when it is the only row.
                if ($row.find('td').length === 1) {
                    $row.toggle(!Object.values(filters).some(Boolean));
                    return;
                }

                let show = true;
                Object.keys(filters).forEach(function (column) {
                    const filter = filters[column];
                    if (filter && !$row.find('td').eq(Number(column)).text().toLowerCase().includes(filter)) {
                        show = false;
                    }
                });
                $row.toggle(show);
            });
        });
    });
</script>
@endpush