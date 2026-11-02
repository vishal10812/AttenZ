@extends('layouts.app')

@section('title', 'Leave Types | Unibs Tools')

@push('styles')
    <style>
        .table tbody tr td,
        .table thead tr th {
            padding: .35rem .5rem;
            font-size: 13px;
        }
    </style>
@endpush

@section('content')

    @include('partials.message')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-semibold text-primary">Leave Types</h5>

        <a href="{{ route('leave-types.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus me-1"></i> Add Leave Type
        </a>
    </div>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle bg-white mb-0">

            <thead class="table-dark">
                <tr>
                    <th>Leave Name</th>
                    <th>Require Balance</th>
                    <th>Nature</th>
                    <th>Accrual Type</th>
                    <th>Accrual</th>
                    <th>Max Balance</th>
                    <th>Status</th>
                    <th width="130" class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($leaveTypes as $leaveType)
                    <tr>

                        <td class="fw-semibold text-dark">{{ $leaveType->leave_name }}</td>

                        <td>
                            @if($leaveType->require_balance)
                                <span class="badge bg-primary">Yes (Tracked)</span>
                            @else
                                <span class="badge bg-secondary">No (Unlimited)</span>
                            @endif
                        </td>

                        <td>
                            @if($leaveType->paid)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Paid</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Unpaid (LWP)</span>
                            @endif
                        </td>

                        <td>
                            @if($leaveType->require_balance)
                                {{ ucfirst($leaveType->accrual_type) }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>
                            @if($leaveType->require_balance)
                                {{ number_format($leaveType->accrual, 2) }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>
                            @if($leaveType->require_balance)
                                {{ number_format($leaveType->max_balance, 2) }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>
                            @switch(strtolower($leaveType->status))
                                @case('active')
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                @break

                                @case('inactive')
                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>
                                @break

                                @default
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($leaveType->status) }}
                                    </span>
                            @endswitch
                        </td>

                        <td class="text-center">

                            <a href="{{ route('leave-types.edit', $leaveType->id) }}"
                                class="btn btn-outline-warning btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <form action="{{ route('leave-types.destroy', $leaveType->id) }}" method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Delete this leave type?')" title="Delete">

                                    <i class="fa-solid fa-trash-can"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            No leave types found. Click "Add Leave Type" to create one.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

@endsection