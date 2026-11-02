@extends('layouts.app')

@section('title', 'KPI Templates')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- Flash Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check-circle me-1"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Header --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body py-2 px-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="mb-0">
                            <i class="fa fa-bullseye me-2"></i>
                            KPI Templates
                        </h5>
                        <small class="text-muted">
                            Manage KPI templates
                        </small>
                    </div>

                    <a href="{{ route('kpi-templates.create') }}" class="btn btn-primary btn-sm">

                        <i class="fa fa-plus me-1"></i>
                        Add KPI Template

                    </a>

                </div>

            </div>
        </div>

        {{-- Search / Filter --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body py-2 px-3">

                <form method="GET" action="{{ route('kpi-templates.index') }}">

                    <div class="row g-2 align-items-end">

                        {{-- Search --}}
                        <div class="col-md-6">
                            <label class="form-label mb-1">
                                Search
                            </label>

                            <input type="text" name="search" class="form-control form-control-sm"
                                placeholder="Search KPI name, team, target, weightage..." value="{{ request('search') }}">
                        </div>

                        {{-- Status --}}
                        <div class="col-md-3">
                            <label class="form-label mb-1">
                                Status
                            </label>

                            <select name="is_active" class="form-select form-select-sm">

                                <option value="">
                                    All
                                </option>

                                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>
                        </div>

                        {{-- Buttons --}}
                        <div class="col-md-3">

                            <div class="d-flex gap-2">

                                <button type="submit" class="btn btn-primary btn-sm">

                                    <i class="fa fa-search me-1"></i>
                                    Search

                                </button>

                                <a href="{{ route('kpi-templates.index') }}" class="btn btn-secondary btn-sm">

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

                                <th>KPI Template</th>

                                <th>Team</th>

                                <th>Target</th>

                                <th>Weightage</th>

                                <th>Description</th>

                                <th>Status</th>

                                {{-- <th>Created By</th>

                                <th>Updated By</th> --}}

                                <th width="110">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($kpiTemplates as $kpiTemplate)
                                <tr>

                                    <td>
                                        {{ $kpiTemplates->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $kpiTemplate->name }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $kpiTemplate->team->team_name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $kpiTemplate->target !== null ? number_format((float) $kpiTemplate->target, 2) : '-' }}
                                    </td>

                                    <td>
                                        @if ($kpiTemplate->weightage !== null)
                                            <span class="badge bg-info">
                                                {{ number_format((float) $kpiTemplate->weightage, 2) }}%
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        {{ $kpiTemplate->description ?: '-' }}
                                    </td>

                                    <td>

                                        @if ($kpiTemplate->is_active)
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>

                                    {{-- <td>
                                        {{ $kpiTemplate->creator->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $kpiTemplate->updater->name ?? '-' }}
                                    </td> --}}

                                    <td>

                                        <div class="d-flex gap-1">

                                            {{-- Edit --}}
                                            <a href="{{ route('kpi-templates.edit', $kpiTemplate) }}"
                                                class="btn btn-sm btn-outline-primary" title="Edit">

                                                <i class="fa fa-edit"></i>

                                            </a>

                                            {{-- Delete --}}
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                                onclick="confirmDelete({{ $kpiTemplate->id }})">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </div>

                                        <form id="delete-form-{{ $kpiTemplate->id }}"
                                            action="{{ route('kpi-templates.destroy', $kpiTemplate) }}" method="POST"
                                            class="d-none">

                                            @csrf
                                            @method('DELETE')

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="10" class="text-center py-4 text-muted">

                                        <i class="fa fa-info-circle me-1"></i>
                                        No KPI templates found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- Pagination --}}
        @if ($kpiTemplates->hasPages())
            <div class="mt-3">

                {{ $kpiTemplates->links() }}

            </div>
        @endif

    </div>

@endsection


@push('scripts')
    <script>
        function confirmDelete(id) {

            Swal.fire({
                title: 'Are you sure?',
                text: 'This KPI template will be deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }

            });
        }
    </script>
@endpush
