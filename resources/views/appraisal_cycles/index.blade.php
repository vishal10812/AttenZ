@extends('layouts.app')

@section('title', 'Appraisal Cycles')

@section('content')

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-1"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-circle me-1"></i>
            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
    @endif


    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- Flash Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Header --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="mb-0 fw-semibold">
                            <i class="fa fa-calendar-check me-2"></i>
                            Appraisal Cycles
                        </h5>
                        <small class="text-muted">
                            Manage employee appraisal cycles
                        </small>
                    </div>

                    <a href="{{ route('appraisal-cycles.create') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus me-1"></i>
                        Add Appraisal Cycle
                    </a>

                </div>
            </div>
        </div>

        {{-- Search / Filter --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">

                <form method="GET" action="{{ route('appraisal-cycles.index') }}">

                    <div class="row g-2 align-items-end">

                        {{-- Search --}}
                        <div class="col-md-5">
                            <label class="form-label mb-1">
                                Search
                            </label>

                            <input type="text" name="search" class="form-control"
                                placeholder="Search by name or status..." value="{{ request('search') }}">
                        </div>

                        {{-- Status --}}
                        <div class="col-md-3">
                            <label class="form-label mb-1">
                                Status
                            </label>

                            <select name="status" class="form-select">
                                <option value="">All Status</option>

                                <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>
                                    Closed
                                </option>
                            </select>
                        </div>

                        {{-- Buttons --}}
                        <div class="col-md-4">
                            <div class="d-flex gap-2">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search me-1"></i>
                                    Search
                                </button>

                                <a href="{{ route('appraisal-cycles.index') }}" class="btn btn-secondary">
                                    <i class="fa fa-refresh me-1"></i>
                                    Reset
                                </a>

                            </div>
                        </div>

                    </div>

                </form>

            </div>
        </div>

        {{-- Table --}}
        <div class="card shadow-sm border-0">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Appraisal Cycle</th>
                                <th width="140">Start Date</th>
                                <th width="140">End Date</th>
                                <th width="120">Status</th>
                                {{-- <th width="160">Created By</th>
                                <th width="160">Updated By</th> --}}
                                <th width="110" class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($appraisalCycles as $cycle)
                                <tr>

                                    <td>
                                        {{ $appraisalCycles->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $cycle->name }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $cycle->start_date?->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        {{ $cycle->end_date?->format('d-m-Y') }}
                                    </td>

                                    <td>

                                        @if ($cycle->status === 'Active')
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @elseif($cycle->status === 'Draft')
                                            <span class="badge bg-warning text-dark">
                                                Draft
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Closed
                                            </span>
                                        @endif

                                    </td>

                                    {{-- <td>
                                        {{ $cycle->creator?->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $cycle->updater?->name ?? '-' }}
                                    </td> --}}

                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-1">

                                            {{-- Edit --}}
                                            <a href="{{ route('appraisal-cycles.edit', $cycle->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <a href="{{ route('appraisal-cycles.initiate', $cycle->id) }}"
                                                class="btn btn-sm btn-primary" title="Initiate Appraisal">
                                                <i class="fa fa-play-circle"></i>
                                            </a>

                                            {{-- Delete --}}
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-cycle"
                                                data-id="{{ $cycle->id }}" data-name="{{ $cycle->name }}"
                                                title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>



                                        </div>

                                        <form id="delete-form-{{ $cycle->id }}"
                                            action="{{ route('appraisal-cycles.destroy', $cycle->id) }}" method="POST"
                                            class="d-none">

                                            @csrf
                                            @method('DELETE')

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-4">

                                        <div class="text-muted">
                                            <i class="fa fa-calendar-xmark fa-2x mb-2"></i>

                                            <div>
                                                No appraisal cycles found.
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Pagination --}}
            @if ($appraisalCycles->hasPages())
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-end">
                        {{ $appraisalCycles->links() }}
                    </div>
                </div>
            @endif

        </div>

    </div>

@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.delete-cycle').forEach(function(button) {

                button.addEventListener('click', function() {

                    const id = this.dataset.id;
                    const name = this.dataset.name;

                    Swal.fire({
                        title: 'Delete Appraisal Cycle?',
                        text: '"' + name + '" will be deleted permanently.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, Delete',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {

                        if (result.isConfirmed) {
                            document.getElementById('delete-form-' + id).submit();
                        }

                    });

                });

            });

        });
    </script>
@endpush
