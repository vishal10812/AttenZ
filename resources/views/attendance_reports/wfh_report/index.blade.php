@extends('layouts.app')

@section('content')

<form method="GET" action="{{ route('attendance-reports.wfh-report.index') }}">

    <div class="row">

        {{-- Employee --}}
        <div class="col-md-4 mb-3">

            <label class="form-label">Employee</label>

            <div class="dropdown">

                <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start"
                        type="button"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="outside">

                    Select Employee

                </button>

                <div class="dropdown-menu p-3 w-100" style="max-height:250px;overflow-y:auto;">

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="selectAllEmployee" checked>

                        <label class="form-check-label fw-bold">
                            Select All
                        </label>
                    </div>

                    <hr>

                    @foreach($employees as $employee)

                        <div class="form-check">

                            <input
                                class="form-check-input employee-checkbox"
                                type="checkbox"
                                name="employee[]"
                                value="{{ $employee->id }}"
                               {{ request()->has('employee') 
    ? (in_array($employee->id, request()->employee) ? 'checked' : '') 
    : 'checked' 
}}

                            <label class="form-check-label">
                                {{ $employee->name }}
                            </label>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>


        {{-- Status --}}
        <div class="col-md-3 mb-3">

            <label class="form-label">Status</label>

            <div class="dropdown">

                <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start"
                        type="button"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="outside">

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

                    @foreach([
                        'submitted' => 'Submitted',
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ] as $key => $value)

                        <div class="form-check">

                            <input
                                class="form-check-input status-checkbox"
                                type="checkbox"
                                name="status[]"
                                value="{{ $key }}"
                               {{ request()->has('status') 
    ? (in_array($key, request()->status) ? 'checked' : '') 
    : 'checked' 
}}

                            <label class="form-check-label">
                                {{ $value }}
                            </label>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>


        {{-- Month --}}
        <div class="col-md-3 mb-3">

            <label>Month</label>

           <input type="month" 
       name="month" 
       class="form-control" 
       value="{{ request('month', now()->format('Y-m')) }}">

        </div>


        {{-- Buttons --}}
        <div class="col-md-2 mb-3 d-flex align-items-end">

            <button
                type="submit"
                name="search"
                value="1"
                class="btn btn-primary btn-sm me-2">

                <i class="fa fa-search"></i>
                Search

            </button>

            <a href="{{ route('attendance-reports.wfh-report.index') }}"
               class="btn btn-secondary btn-sm">

                Reset

            </a>
            @if(request()->has('search'))
<a href="{{ route('attendance-reports.wfh-report.export', request()->query()) }}"
   class="btn btn-success btn-sm ms-2">

    <i class="fa fa-file-excel"></i>
    Export

</a>
@endif

        </div>

    </div>

</form>


@if(request()->has('search'))

<div class="card mt-3">

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>Employee Name</th>
                    <th>Date</th>
                    <th>Month</th>
                    <th>Type</th>
                    <th>Reason</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @forelse($reports as $report)

                    <tr>

                        <td>{{ $report->employee->name ?? '-' }}</td>

<td>
    {{ \Carbon\Carbon::parse($report->date)->format('d-M-Y') }}
</td>

<td>
    {{ \Carbon\Carbon::parse($report->date)->format('F Y') }}
</td>

<td>
    {{ ucfirst(str_replace('_',' ', $report->type)) }}
</td>

<td>
    {{ $report->reason }}
</td>

                        <td>

                            @if($report->status=='approved')

                                <span class="badge bg-success">
                                    Approved
                                </span>

                            @elseif($report->status=='pending')

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            @elseif($report->status=='submitted')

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

                        <td colspan="5" class="text-center">

                            No WFH Report Found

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

            to view the WFH Report.

        </p>

    </div>

</div>

@endif

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    function selectAll(allId, className){

        let all=document.getElementById(allId);

        let boxes=document.querySelectorAll('.'+className);

        all.addEventListener('change',function(){

            boxes.forEach(box=>box.checked=this.checked);

        });

    }

    selectAll('selectAllEmployee','employee-checkbox');

    selectAll('selectAllStatus','status-checkbox');

});

</script>

@endpush