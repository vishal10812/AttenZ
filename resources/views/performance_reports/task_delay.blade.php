@extends('layouts.app')


@section('content')
    <div class="container-fluid">


        <div class="card">


            <div class="card-header d-flex justify-content-between align-items-center">

                <h4 class="mb-0">
                    Completion Delay
                </h4>


                <div class="d-flex align-items-center gap-2">


                    <select class="form-select" style="width:250px;" onchange="changeReport(this.value)">

                        <option value="" disabled selected>
                            Select Report
                        </option>


                        <option value="{{ route('task.performance.report') }}">
                            Performance
                        </option>


                        <option value="{{ route('task.delay.report') }}" selected>
                            Completion Delay
                        </option>


                        <option value="{{ route('task.workload.report') }}">
                            Start Delay
                        </option>


                    </select>



                    <a href="{{ route('task.delay.export') }}" class="btn btn-success">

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

                                <th>Task</th>

                                <th>Owner</th>

                                <th>Status</th>

                                <th>Priority</th>

                                <th>Planned End Date</th>

                                <th>Actual End Date</th>

                                <th>Delay Days</th>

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
                                        {{ $row->priority ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $row->PlannedEndDate ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $row->ActualEndDate ?? '-' }}
                                    </td>


                                    <td>

                                        <span class="badge bg-danger">

                                            {{ $row->delay_days }} Days

                                        </span>

                                    </td>


                                </tr>


                            @empty


                                <tr>

                                    <td colspan="7" class="text-center">

                                        No Delayed Tasks Found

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
