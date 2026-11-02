@extends('layouts.app')

@section('title', 'Policy Acceptance')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1">Policy Acceptance</h4>
            <p class="text-muted mb-0">
                Manage employee policy acceptance
            </p>
        </div>

        <a href="{{ route('policy-acceptance.create') }}"
           class="btn btn-primary">

            <i class="fa-solid fa-plus me-1"></i>
            Add Acceptance

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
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
                            <th>Employee</th>
                            <th>Policy</th>
                            <th>Version</th>
                            <th>Accepted</th>
                            <th>Accepted At</th>
                            <th>Remarks</th>
                            <th width="140">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($acceptances as $acceptance)

                            <tr>

                                <td>
                                    {{ $acceptances->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $acceptance->user?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $acceptance->policy?->policy_name ?? '-' }}
                                </td>

                                <td>

                                    @if($acceptance->policy)

                                        <span class="badge bg-secondary">
                                            {{ $acceptance->policy->version_no }}
                                        </span>

                                    @else
                                        -
                                    @endif

                                </td>

                                <td>

                                    @if($acceptance->accepted_flag)

                                        <span class="badge bg-success">
                                            Yes
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            No
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $acceptance->accepted_at?->format('d-m-Y h:i A') ?? '-' }}
                                </td>

                                <td>
                                    {{ $acceptance->remarks ?: '-' }}
                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <a href="{{ route('policy-acceptance.edit', $acceptance) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">

                                            <i class="fa-solid fa-pen"></i>

                                        </a>

                                        <form action="{{ route('policy-acceptance.destroy', $acceptance) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this acceptance record?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center text-muted py-4">

                                    No policy acceptance records found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($acceptances->hasPages())

                <div class="mt-3">
                    {{ $acceptances->links() }}
                </div>

            @endif

        </div>

    </div>

</div>

@endsection