<style>
    .approval-btn {
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 50%;
        color: #fff;
        font-size: 22px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
        margin: 0 5px;
    }

    .approve-btn {
        background: #1dbb1d;
    }

    .reject-btn {
        background: #e20d0d;
    }

    .approval-btn:hover {
        transform: scale(1.08);
    }

    .table tbody tr td,
    .table thead tr th {
        padding: .3rem .5rem;
        font-size: 13px;
        vertical-align: middle;
    }
</style>

@extends('layouts.app')

@section('title', 'Manager Leave Approvals | Unibs Tools')

@section('content')

    <div class="container mt-4">

        @include('partials.message')

        <div class="card shadow-sm border-0">

            {{-- Header --}}
            <div class="card-header bg-white d-flex justify-content-between align-items-center">

                <h5 class="mb-0 fw-semibold text-primary">
                    Employee Leave Requests
                </h5>

                {{-- Status Filter --}}
                <form method="GET" action="{{ route('leave-requests.manager') }}">

                    <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">

                        <option value="submitted" {{ request('status', 'submitted') == 'submitted' ? 'selected' : '' }}>
                            Submitted
                        </option>

                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                            Approved
                        </option>

                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                            Rejected
                        </option>

                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>

                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>
                            All
                        </option>

                    </select>

                </form>

            </div>


            <div class="card-body table-responsive">

                <table id="leaveTable" class="table table-bordered table-hover align-middle bg-white">

                    <thead class="table-dark">

                        <tr>
                            <th>Employee</th>
                            <th>Leave Type</th>
                            <th>Duration</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th>Manager Remarks</th>
                            <th>Manager Action Time</th>
                            <th width="150" class="text-center">Actions</th>
                        </tr>

                        {{-- Filter Row --}}
                        <tr class="table-light filter-row">
                            <th>
                                <input type="text" class="form-control form-control-sm leave-filter" data-col="0" placeholder="Filter...">
                            </th>
                            <th>
                                <input type="text" class="form-control form-control-sm leave-filter" data-col="1" placeholder="Filter...">
                            </th>
                            <th>
                                <input type="text" class="form-control form-control-sm leave-filter" data-col="2" placeholder="Filter...">
                            </th>
                            <th>
                                <input type="text" class="form-control form-control-sm leave-filter" data-col="3" placeholder="Filter...">
                            </th>
                            <th>
                                <input type="text" class="form-control form-control-sm leave-filter" data-col="4" placeholder="Filter...">
                            </th>
                            <th>
                                <input type="text" class="form-control form-control-sm leave-filter" data-col="5" placeholder="Filter...">
                            </th>
                            <th>
                                <input type="text" class="form-control form-control-sm leave-filter" data-col="6" placeholder="Filter...">
                            </th>
                            <th>
                                <input type="text" class="form-control form-control-sm leave-filter" data-col="7" placeholder="Filter...">
                            </th>
                            <th>
                                <input type="text" class="form-control form-control-sm leave-filter" data-col="8" placeholder="Filter...">
                            </th>
                            <th class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0" id="clearTableFilters" title="Clear table filters">
                                    Clear
                                </button>
                            </th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse($leaveRequests as $leave)
                            <tr>

                                {{-- Employee --}}
                                <td>
                                    {{ $leave->employee?->name ?? '-' }}
                                </td>


                                {{-- Leave Type --}}
                                <td>
                                    {{ $leave->leaveType?->leave_name ?? '-' }}
                                </td>


                                {{-- Duration --}}
                                <td>
                                    {{ $leave->duration ?? '-' }}
                                </td>


                                {{-- Start Date --}}
                                <td>
                                    {{ $leave->start_date ? \Carbon\Carbon::parse($leave->start_date)->format('d-M-Y') : '-' }}
                                </td>


                                {{-- End Date --}}
                                <td>
                                    {{ $leave->end_date ? \Carbon\Carbon::parse($leave->end_date)->format('d-M-Y') : '-' }}
                                </td>


                                {{-- Status --}}
                                <td>

                                    @if (strtolower($leave->status) == 'submitted')
                                        <span class="badge bg-warning text-dark">
                                            Submitted
                                        </span>
                                    @elseif (strtolower($leave->status) == 'approved')
                                        <span class="badge bg-success">
                                            Approved
                                        </span>
                                    @elseif (strtolower($leave->status) == 'rejected')
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>
                                    @elseif (strtolower($leave->status) == 'cancelled')
                                        <span class="badge bg-secondary">
                                            Cancelled
                                        </span>
                                    @else
                                        <span class="badge bg-dark">
                                            {{ ucfirst($leave->status ?? '-') }}
                                        </span>
                                    @endif

                                </td>


                                {{-- Employee Remarks --}}
                                <td>
                                    {{ $leave->remarks ?? '-' }}
                                </td>


                                {{-- Manager Remarks --}}
                                <td>

                                    @if (strtolower($leave->status) == 'submitted')
                                        <textarea name="manager_remarks" form="process-form-{{ $leave->id }}" class="form-control" rows="2" required
                                            placeholder="Enter remarks..."></textarea>
                                    @else
                                        {{ $leave->manager_remarks ?? '-' }}
                                    @endif

                                </td>


                                {{-- Manager Action Time --}}
                                <td>

                                    {{ $leave->manager_action_at ? \Carbon\Carbon::parse($leave->manager_action_at)->format('d-M-Y H:i') : '-' }}

                                </td>


                                {{-- Actions --}}
                                <td class="text-center">

                                    @if (strtolower($leave->status) == 'submitted')
                                        <form id="process-form-{{ $leave->id }}" method="POST"
                                            class="d-inline-flex align-items-center gap-1">

                                            @csrf

                                            {{-- Approve --}}
                                            <button type="submit"
                                                formaction="{{ route('leave-requests.approved', $leave->id) }}"
                                                class="approval-btn approve-btn" title="Approve"
                                                onclick="return confirm('Approve this leave request?')">
                                                ✓
                                            </button>


                                            {{-- Reject --}}
                                            <button type="submit"
                                                formaction="{{ route('leave-requests.rejected', $leave->id) }}"
                                                class="approval-btn reject-btn" title="Reject"
                                                onclick="return confirm('Reject this leave request?')">
                                                ✕
                                            </button>

                                        </form>
                                    @else
                                        -
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="10" class="text-center text-muted">

                                    No Leave requests found.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>


                {{-- Pagination --}}
                <div class="mt-3">

                    {{ $leaveRequests->links() }}

                </div>

            </div>

        </div>

    </div>

@endsection


@push('scripts')
    <script>
        $(document).ready(function() {
            function applyTableFilters() {
                let filters = {};
                $('.leave-filter').each(function() {
                    let col = $(this).data('col');
                    let val = $(this).val() ? $(this).val().toLowerCase().trim() : '';
                    if (val !== '') {
                        filters[col] = val;
                    }
                });

                let hasFilters = Object.keys(filters).length > 0;

                $('#leaveTable tbody tr').each(function() {
                    let $row = $(this);
                    // Skip "No leave requests found" placeholder row
                    if ($row.find('td').length <= 1) {
                        return;
                    }

                    if (!hasFilters) {
                        $row.show();
                        return;
                    }

                    let show = true;
                    $.each(filters, function(colIdx, filterVal) {
                        let $cell = $row.find('td').eq(colIdx);
                        let cellText = $cell.text().toLowerCase();
                        let inputVal = $cell.find('input, textarea, select').val();
                        if (inputVal) {
                            cellText += ' ' + inputVal.toLowerCase();
                        }

                        if (!cellText.includes(filterVal)) {
                            show = false;
                            return false; // Break loop
                        }
                    });

                    $row.toggle(show);
                });
            }

            $('.leave-filter').on('keyup change input', applyTableFilters);

            $('#clearTableFilters').on('click', function() {
                $('.leave-filter').val('');
                applyTableFilters();
            });
        });
    </script>
@endpush