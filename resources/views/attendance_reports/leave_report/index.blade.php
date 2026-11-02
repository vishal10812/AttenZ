@extends('layouts.app')

@section('content')

    <form method="GET" action="{{ route('attendance-reports.leave-report.index') }}">

        <div class="row">

            {{-- Employee --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">Employee</label>

                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        Select Employee
                    </button>

                    <div class="dropdown-menu p-3 w-100" style="max-height:250px;overflow-y:auto;">

                        {{-- Search Employee --}}
                        <div class="mb-2">
                            <input type="text"
                                class="form-control"
                                id="searchEmployee"
                                placeholder="Search employee..."
                                autocomplete="off">
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="selectAllEmployee" checked>

                            <label class="form-check-label fw-bold">
                                Select All
                            </label>
                        </div>

                        <hr>

                        @foreach ($employees as $employee)
                            <div class="form-check employee-item">

                                <input class="form-check-input employee-checkbox" type="checkbox" name="employee[]"
                                    value="{{ $employee->id }}"
                                    {{ request()->has('employee') ? (in_array($employee->id, request()->employee) ? 'checked' : '') : 'checked' }}>

                                <label class="form-check-label">
                                    {{ $employee->name }}
                                </label>

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>


            {{-- Leave Type --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">Leave Type</label>

                <div class="dropdown">

                    <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        Select Leave Type
                    </button>

                    <div class="dropdown-menu p-3 w-100">

                        <div class="form-check mb-2">

                            <input class="form-check-input" type="checkbox" id="selectAllLeave" checked>

                            <label class="form-check-label fw-bold">
                                Select All
                            </label>

                        </div>

                        <hr>

                        @foreach ($leaveTypes as $type)
                            <div class="form-check">

                                <input class="form-check-input leave-checkbox" type="checkbox" name="leave_type[]"
                                    value="{{ $type->id }}"
                                    {{ request()->has('leave_type') ? (in_array($type->id, request()->leave_type) ? 'checked' : '') : 'checked' }}>

                                <label class="form-check-label">
                                    {{ $type->leave_name }}
                                </label>

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>


            {{-- Status --}}
            <div class="col-md-2 mb-3">
                <label class="form-label">Status</label>

                <div class="dropdown">

                    <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        Select Status
                    </button>

                    <div class="dropdown-menu p-3">

                        <div class="form-check mb-2">

                            <input class="form-check-input" type="checkbox" id="selectAllStatus" checked>

                            <label class="form-check-label fw-bold">
                                Select All
                            </label>

                        </div>

                        <hr>

                        @foreach ([
            'submitted' => 'Submitted',
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ] as $key => $value)
                            <div class="form-check">

                                <input class="form-check-input status-checkbox" type="checkbox" name="status[]"
                                    value="{{ $key }}"
                                    {{ request()->has('status') ? (in_array($key, request()->status) ? 'checked' : '') : 'checked' }}>

                                <label class="form-check-label">
                                    {{ $value }}
                                </label>

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>


            {{-- Month --}}
            <div class="col-md-2 mb-3">

                <label class="form-label">Month</label>

                <input type="month" name="month" class="form-control"
                    value="{{ request('month', now()->format('Y-m')) }}">

            </div>


            {{-- Buttons --}}
            <div class="col-md-2 mb-3 d-flex align-items-end">

                <button type="submit" name="search" value="1" class="btn btn-primary btn-sm me-2">

                    <i class="fa fa-search"></i>
                    Search

                </button>

                <a href="{{ route('attendance-reports.leave-report.index') }}" class="btn btn-secondary btn-sm">

                    Reset

                </a>

                @if (request()->has('search'))
                    <a href="{{ route('attendance-reports.leave-report.export', request()->query()) }}"
                        class="btn btn-success btn-sm ms-2">

                        <i class="fa fa-file-excel"></i>
                        Export

                    </a>
                @endif

            </div>

        </div>

    </form>


    {{-- Report Table --}}
    @if (request()->has('search'))
        <div class="card mt-3">

            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>

                        <tr>

                            <th>Employee Name</th>

                            <th>Leave Type</th>

                            <th>Month</th>

                            <th>From Date</th>

                            <th>To Date</th>

                            <th>Duration</th>

                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($reports as $report)
                            <tr>

                                {{-- Employee --}}
                                <td>
                                    {{ $report->employee->name ?? '-' }}
                                </td>


                                {{-- Leave Type --}}
                                <td>
                                    {{ $report->leaveType->leave_name ?? '-' }}
                                </td>


                                {{-- Month --}}
                                <td>
                                    @if ($report->start_date)
                                        {{ \Carbon\Carbon::parse($report->start_date)->format('F Y') }}
                                    @else
                                        -
                                    @endif
                                </td>


                                {{-- From Date --}}
                                <td>
                                    @if ($report->start_date)
                                        {{ \Carbon\Carbon::parse($report->start_date)->format('d-M-Y') }}
                                    @else
                                        -
                                    @endif
                                </td>


                                {{-- To Date --}}
                                <td>
                                    @if ($report->end_date)
                                        {{ \Carbon\Carbon::parse($report->end_date)->format('d-M-Y') }}
                                    @else
                                        -
                                    @endif
                                </td>


                                {{-- Duration --}}
                                <td>
                                    @if ($report->duration == 'full_day')
                                        Full Day
                                    @elseif ($report->duration == 'half_day')
                                        Half Day
                                    @else
                                        {{ $report->duration ?? '-' }}
                                    @endif
                                </td>


                                {{-- Status --}}
                                <td>

                                    @if ($report->status == 'approved')
                                        <span class="badge bg-success">
                                            Approved
                                        </span>
                                    @elseif($report->status == 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @elseif($report->status == 'submitted')
                                        <span class="badge bg-info">
                                            Submitted
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center">
                                    No Leave Report Found
                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    @else
        <div class="card mt-3">

            <div class="card-body text-center py-5">

                <i class="fa fa-search fa-3x text-primary"></i>

                <h5 class="mt-3">
                    Please select filters and click Search
                </h5>

                <p class="text-muted">
                    to view the Leave Report.
                </p>

            </div>

        </div>
    @endif

@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            function selectAll(allId, className) {

                let all = document.getElementById(allId);

                let boxes = document.querySelectorAll('.' + className);

                all.addEventListener('change', function() {

                    boxes.forEach(function(box) {

                        box.checked = all.checked;

                    });

                });

            }


            selectAll(
                'selectAllEmployee',
                'employee-checkbox'
            );

            // Search Employee
            const searchEmployee = document.getElementById('searchEmployee');

            if (searchEmployee) {
                searchEmployee.addEventListener('input', function() {
                    const searchValue = this.value.toLowerCase().trim();

                    document.querySelectorAll('.employee-item').forEach(function(item) {
                        const employeeName = item
                            .querySelector('.form-check-label')
                            .textContent.toLowerCase()
                            .trim();

                        item.style.display = employeeName.includes(searchValue) ? '' : 'none';
                    });
                });
            }


            selectAll(
                'selectAllLeave',
                'leave-checkbox'
            );


            selectAll(
                'selectAllStatus',
                'status-checkbox'
            );

        });
    </script>
@endpush