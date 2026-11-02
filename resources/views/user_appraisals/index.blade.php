@extends('layouts.app')

@section('title', 'User Appraisals')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h5 class="mb-1">User Appraisals</h5>
                <small class="text-muted">
                    Employee appraisal records
                </small>
            </div>

        </div>

        <div class="card mb-3">

            <div class="card-body">

                <form method="GET" action="{{ route('user-appraisals.index') }}">

                    <div class="row align-items-end">

                        <div class="col-md-5 mb-2">

                            <label class="form-label">
                                Search
                            </label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Employee, manager, cycle or status">

                        </div>

                        <div class="col-md-3 mb-2">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-select">

                                <option value="">
                                    All Status
                                </option>

                                <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="Submitted" {{ request('status') == 'Submitted' ? 'selected' : '' }}>
                                    Submitted
                                </option>

                                <option value="Manager Review"
                                    {{ request('status') == 'Manager Review' ? 'selected' : '' }}>
                                    Manager Review
                                </option>

                                <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>
                                    Approved
                                </option>

                                <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>
                                    Rejected
                                </option>

                                <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                            </select>

                        </div>

                        <div class="col-md-4 mb-2">

                            <button type="submit" class="btn btn-primary">

                                <i class="fa fa-search"></i>
                                Search

                            </button>

                            <a href="{{ route('user-appraisals.index') }}" class="btn btn-secondary">

                                <i class="fa fa-refresh"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <div class="card">

            <div class="card-body p-0">

                @if ($userAppraisals->count())

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover mb-0">

                            <thead class="table-light">

                                <tr>
                                    <th width="60">#</th>
                                    <th>Employee</th>
                                    <th>Appraisal Cycle</th>
                                    <th>Manager</th>
                                    <th>Status</th>
                                    <th width="100">Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($userAppraisals as $userAppraisal)
                                    <tr>

                                        <td>
                                            {{ $userAppraisals->firstItem() + $loop->index }}
                                        </td>

                                        <td>

                                            <strong>
                                                {{ $userAppraisal->user->name ?? '-' }}
                                            </strong>

                                            @if ($userAppraisal->user?->email)
                                                <br>

                                                <small class="text-muted">
                                                    {{ $userAppraisal->user->email }}
                                                </small>
                                            @endif

                                        </td>

                                        <td>
                                            {{ $userAppraisal->appraisalCycle->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $userAppraisal->manager->name ?? '-' }}
                                        </td>

                                        <td>

                                            @php
                                                $statusClass = match ($userAppraisal->status) {
                                                    'Approved', 'Completed' => 'bg-success',

                                                    'Rejected' => 'bg-danger',

                                                    'Manager Review' => 'bg-warning text-dark',

                                                    'Submitted' => 'bg-info text-dark',

                                                    default => 'bg-secondary',
                                                };
                                            @endphp

                                            <span class="badge {{ $statusClass }}">
                                                {{ $userAppraisal->status }}
                                            </span>

                                        </td>

                                        <td>


                                            <div class="d-flex align-items-center gap-1">

                                                {{-- VIEW ALL KPIs --}}
                                                <a href="{{ route('user-appraisal-kpis.index', $userAppraisal->id) }}"
                                                    class="btn btn-sm btn-outline-primary" title="View All KPIs">

                                                    <i class="fa fa-list"></i>

                                                </a>

                                                {{-- EVALUATE KPI --}}
                                                <a href="{{ route('user-appraisal-kpis.edit', $userAppraisal->kpis->first()->id ?? 0) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Evaluate KPI">

                                                    <i class="fa fa-bar-chart"></i>

                                                </a>

                                                {{-- ASSIGN KPI --}}
                                                @if (auth()->user()->hasRole(['admin', 'manager']))
                                                    <a href="{{ route('user-appraisals.assign-kpi', $userAppraisal->id) }}"
                                                        class="btn btn-sm btn-outline-primary" title="Assign KPI">

                                                        <i class="fa fa-tasks"></i>

                                                    </a>
                                                @endif

                                            </div>


                                        </td>


                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="p-3">
                        {{ $userAppraisals->links() }}
                    </div>
                @else
                    <div class="text-center p-4 text-muted">
                        No user appraisals found.
                    </div>

                @endif

            </div>

        </div>

    </div>


@endsection
