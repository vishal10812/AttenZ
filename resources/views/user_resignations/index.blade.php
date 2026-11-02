
@extends('layouts.app')

@section('title', 'User Resignations')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa fa-check-circle me-1"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa fa-exclamation-circle me-1"></i>
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">User Resignations</h4>
                <small class="text-muted">
                    Manage employee resignation requests
                </small>
            </div>

            <a href="{{ route('user-resignations.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-1"></i>
                Create Resignation
            </a>

        </div>

        {{-- RESIGNATION TABLE --}}
        <div class="card shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Employee</th>
                                <th>Reason</th>
                                <th>Resignation Date</th>
                                <th>Proposed LWD</th>
                                <th>Status</th>
                                <th>HR Remarks</th>
                                <th width="280">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($resignations as $resignation)

                                <tr>

                                    {{-- ID --}}
                                    <td>{{ $resignation->id }}</td>

                                    {{-- EMPLOYEE --}}
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $resignation->employee->name ?? '-' }}
                                        </div>
                                    </td>

                                    {{-- REASON --}}
                                    <td>
                                        {{ $resignation->reason->reason_name ?? '-' }}
                                    </td>

                                    {{-- RESIGNATION DATE --}}
                                    <td>
                                        {{ $resignation->resignation_date
                                            ? $resignation->resignation_date->format('d M Y')
                                            : '-' }}
                                    </td>

                                    {{-- PROPOSED LAST WORKING DATE --}}
                                    <td>
                                        {{ $resignation->proposed_last_working_date
                                            ? $resignation->proposed_last_working_date->format('d M Y')
                                            : '-' }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        @php
                                            $statusClass = match ($resignation->status) {
                                                'DRAFT' => 'secondary',
                                                'SUBMITTED' => 'warning',
                                                'MANAGER_APPROVED' => 'info',
                                                'HR_APPROVED' => 'success',
                                                'REJECTED' => 'danger',
                                                'WITHDRAWN' => 'dark',
                                                'COMPLETED' => 'primary',
                                                default => 'secondary',
                                            };
                                        @endphp

                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ str_replace('_', ' ', $resignation->status) }}
                                        </span>
                                    </td>

                                    {{-- HR REMARKS --}}
                                    <td>
                                        @if ($resignation->hr_remarks)
                                            <span title="{{ $resignation->hr_remarks }}">
                                                {{ \Illuminate\Support\Str::limit($resignation->hr_remarks, 40) }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    {{-- ACTION --}}
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">

                                            {{-- VIEW --}}
                                            <a href="{{ route('user-resignations.show', $resignation->id) }}"
                                                class="btn btn-sm btn-info text-white"
                                                title="View">

                                                <i class="fa fa-eye"></i>
                                            </a>

                                            {{-- OFFBOARDING TASKS: OPEN INDEX PAGE --}}
                                            <a href="{{ route('user-offboarding-tasks.index', ['resignation_id' => $resignation->id]) }}"
                                                class="btn btn-sm btn-secondary d-inline-flex align-items-center justify-content-center"
                                                style="min-width: 38px; height: 31px; padding: 4px;"
                                                title="View Offboarding Tasks">

                                                <i class="fa fa-list-check"></i>

                                                <span class="badge bg-light text-dark ms-1">
                                                    {{ $resignation->offboardingTasks->count() }}
                                                </span>
                                            </a>

                                            {{-- EDIT --}}
                                            @if (!in_array($resignation->status, [
                                                'MANAGER_APPROVED',
                                                'HR_APPROVED',
                                                'COMPLETED'
                                            ]))

                                                <a href="{{ route('user-resignations.edit', $resignation->id) }}"
                                                    class="btn btn-sm btn-warning"
                                                    title="Edit">

                                                    <i class="fa fa-edit"></i>
                                                </a>

                                            @endif

                                            {{-- HR / MANAGER REVIEW --}}
                                            @if (
                                                $resignation->status === 'SUBMITTED' &&
                                                auth()->user()->hasRole(['admin', 'hr', 'manager'])
                                            )

                                                <a href="{{ route('user-resignations.approval', $resignation->id) }}"
                                                    class="btn btn-sm btn-success"
                                                    title="Review">

                                                    <i class="fa fa-check me-1"></i>
                                                    Review
                                                </a>

                                            @endif

                                            {{-- DELETE --}}
                                            @if (!in_array($resignation->status, [
                                                'MANAGER_APPROVED',
                                                'HR_APPROVED',
                                                'COMPLETED'
                                            ]))

                                                <form action="{{ route('user-resignations.destroy', $resignation->id) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this resignation?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Delete">

                                                        <i class="fa fa-trash"></i>
                                                    </button>

                                                </form>

                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="fa fa-inbox fa-2x mb-2"></i>
                                        <div>No resignation records found.</div>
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
