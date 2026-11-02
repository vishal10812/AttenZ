@extends('layouts.app')


@section('content')
    <div class="container-fluid">


        <div class="card">


            <div class="card-header d-flex justify-content-between align-items-center">


                <h4 class="mb-0">
                    Performance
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




                    <a href="{{ route('task.performance.export') }}" class="btn btn-success">

                        <i class="fa fa-file-excel"></i>
                        Excel

                    </a>


                </div>


            </div>



            <div class="card-body">


                <div class="table-responsive">


                    <table class="table table-bordered table-striped align-middle">


                        <thead class="table-dark">

                            <tr>

                                <th>Owner</th>

                                <th>Total Tasks</th>

                                <th>Completed</th>

                                <th>Pending</th>

                                <th>Completion %</th>

                                <th>Estimated Hours</th>

                                <th>Actual Hours</th>

                            </tr>

                        </thead>



                        <tbody>


                            @forelse($report as $row)
                                <tr>


                                    <td>
                                        {{ $row->owner_name ?? 'Unassigned' }}
                                    </td>


                                    <td>
                                        {{ $row->total_tasks }}
                                    </td>


                                    <td>
                                        {{ $row->completed_tasks }}
                                    </td>


                                    <td>
                                        {{ $row->pending_tasks }}
                                    </td>


                                    <td>

                                        <span class="badge bg-success">

                                            {{ $row->completion_percentage }} %

                                        </span>

                                    </td>


                                    <td>
                                        {{ $row->estimated_hours ?? 0 }}
                                    </td>


                                    <td>
                                        {{ $row->actual_hours ?? 0 }}
                                    </td>


                                </tr>


                            @empty

                                <tr>

                                    <td colspan="7" class="text-center">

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
            if (url) {
                window.location.href = url;
            }
        }
    </script>
@endpush
