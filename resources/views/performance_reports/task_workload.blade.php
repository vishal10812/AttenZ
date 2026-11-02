@extends('layouts.app')


@section('content')
    <div class="container-fluid">

        <div class="card">


            <div class="card-header d-flex justify-content-between align-items-center">


                <h4 class="mb-0">
                    Start Delay
                </h4>



                <div class="d-flex align-items-center gap-2">


                    <select class="form-select" style="width:250px;" onchange="changeReport(this.value)">


                        <option value="" disabled selected>
                            Select Report
                        </option>



                        <option value="{{ route('task.performance.report') }}"
                            {{ request()->routeIs('task.performance.report') ? 'selected' : '' }}>
                            Performance
                        </option>



                        <option value="{{ route('task.delay.report') }}"
                            {{ request()->routeIs('task.delay.report') ? 'selected' : '' }}>
                            Completion Delay
                        </option>



                        <option value="{{ route('task.workload.report') }}"
                            {{ request()->routeIs('task.workload.report') ? 'selected' : '' }}>
                            Start Delay
                        </option>


                    </select>




                    <a href="{{ route('task.workload.export') }}" class="btn btn-success">

                        <i class="fa-solid fa-file-excel"></i>
                        Excel

                    </a>


                </div>


            </div>



            <div class="card-body">


                <div class="table-responsive">

                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>Task</th>

                                <th>Owner</th>

                                <th>Status</th>

                                <th>Planned Start Date</th>

                                <th>Actual Start Date</th>

                                <th>Start Delay Days</th>

                                <th>Estimated Effort</th>

                                <th>Actual Effort</th>

                                <th>Completion %</th>

                            </tr>

                        </thead>


                        <tbody>


                            @forelse($report as $row)
                                <tr>


                                    <td>
                                        {{ $row->TaskTitle ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $row->owner_name ?? 'Unassigned' }}
                                    </td>


                                    <td>
                                        {{ $row->Status ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $row->PlannedStartDate ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $row->ActualStartDate ?? '-' }}
                                    </td>


                                    <td>

                                        @if ($row->start_delay_days > 0)
                                            <span class="badge bg-danger">
                                                {{ $row->start_delay_days }} Days
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                0 Days
                                            </span>
                                        @endif

                                    </td>


                                    <td>
                                        {{ $row->EstimatedEffort ?? 0 }}
                                    </td>


                                    <td>
                                        {{ $row->ActualEffort ?? 0 }}
                                    </td>


                                    <td>
                                        {{ $row->PercentComplete ?? 0 }} %
                                    </td>


                                </tr>


                            @empty

                                <tr>

                                    <td colspan="9" class="text-center">
                                        No Records Found
                                    </td>

                                </tr>
                            @endforelse


                        </tbody>

                    </table>


                </div>


            </div>


        </div>


    </div>
@endsection



@push('scripts')
    <script>
        function changeReport(url) {
            if (url && url !== "") {
                window.location.assign(url);
            }
        }
    </script>
@endpush
