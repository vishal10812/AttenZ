@extends('layouts.app')

@section('title', 'Policies')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">Policies</h4>
                <p class="text-muted mb-0">Manage HR policies</p>
            </div>

            <a href="{{ route('policy.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i>
                Add Policy
            </a>

        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th width="60">#</th>
                                <th>Policy Code</th>
                                <th>Policy Name</th>
                                <th>Version</th>
                                <th>Effective From</th>
                                <th>Effective To</th>
                                <th>Mandatory</th>
                                <th>Status</th>
                                <th width="140">Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($policies as $policy)
                                <tr>

                                    <td>
                                        {{ $policies->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $policy->policy_code }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $policy->policy_name }}
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $policy->version_no }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $policy->effective_from?->format('d-m-Y') ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $policy->effective_to?->format('d-m-Y') ?? '-' }}
                                    </td>

                                    <td>

                                        @if ($policy->is_mandatory)
                                            <span class="badge bg-success">
                                                Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                No
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        @if ($policy->is_active)
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        <div class="d-flex gap-1">

                                            <a href="{{ route('policy.edit', $policy) }}"
                                                class="btn btn-sm btn-outline-primary" title="Edit">

                                                <i class="fa-solid fa-pen"></i>

                                            </a>

                                            <form action="{{ route('policy.destroy', $policy) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this policy?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">

                                                    <i class="fa-solid fa-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="9" class="text-center text-muted py-4">

                                        No policies found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if ($policies->hasPages())
                    <div class="mt-3">
                        {{ $policies->links() }}
                    </div>
                @endif

            </div>

        </div>

    </div>

@endsection
