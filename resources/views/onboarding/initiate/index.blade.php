@extends('layouts.app')

@section('title', 'Onboarding Initiate')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Onboarding Initiate</h4>
            <p class="text-muted mb-0">
                Manage and track employee onboarding
            </p>
        </div>

        <a href="{{ route('onboarding.initiate.create') }}"
           class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i>
            Initiate Onboarding
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Total Onboardings</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="fa-solid fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Offer Accepted</p>
                        <h3 class="fw-bold mb-0">{{ $stats['offer_accepted'] }}</h3>
                    </div>
                    <div class="rounded-3 bg-info bg-opacity-10 text-info p-3">
                        <i class="fa-solid fa-file-signature fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">In Progress</p>
                        <h3 class="fw-bold mb-0">{{ $stats['in_progress'] }}</h3>
                    </div>
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                        <i class="fa-solid fa-clock fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Joined</p>
                        <h3 class="fw-bold mb-0">{{ $stats['joined'] }}</h3>
                    </div>
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="fa-solid fa-user-check fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('onboarding.initiate.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-3 col-md-6">
                        <label for="search" class="form-label small fw-semibold">
                            Employee Name
                        </label>
                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Search employee..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="status" class="form-label small fw-semibold">
                            Onboarding Status
                        </label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="offer_accepted" {{ request('status') === 'offer_accepted' ? 'selected' : '' }}>Offer Accepted</option>
                            <option value="backout" {{ request('status') === 'backout' ? 'selected' : '' }}>Backout</option>
                            <option value="docs_share" {{ request('status') === 'docs_share' ? 'selected' : '' }}>Docs Share</option>
                            <option value="joined" {{ request('status') === 'joined' ? 'selected' : '' }}>Joined</option>
                            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="bgv_innititead" {{ request('status') === 'bgv_innititead' ? 'selected' : '' }}>BGV Initiated</option>
                            <option value="bgv_completed" {{ request('status') === 'bgv_completed' ? 'selected' : '' }}>BGV Completed</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="from_date" class="form-label small fw-semibold">
                            Created From
                        </label>
                        <input type="date"
                               name="from_date"
                               id="from_date"
                               class="form-control"
                               value="{{ request('from_date') }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="to_date" class="form-label small fw-semibold">
                            Created To
                        </label>
                        <input type="date"
                               name="to_date"
                               id="to_date"
                               class="form-control"
                               value="{{ request('to_date') }}">
                    </div>

                    <div class="col-lg-2 col-md-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fa-solid fa-magnifying-glass me-1"></i>
                            Search
                        </button>

                        <a href="{{ route('onboarding.initiate.index') }}"
                           class="btn btn-light border"
                           title="Reset Filters">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Onboarding Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1 fw-semibold">Employee Onboarding Records</h5>
                <small class="text-muted">
                    Showing {{ $onboardings->firstItem() ?? 0 }}
                    to {{ $onboardings->lastItem() ?? 0 }}
                    of {{ $onboardings->total() }} records
                </small>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" width="60">#</th>
                            <th>Employee</th>
                            <th>Offer Date</th>
                            <th>Offer Accepted Date</th>
                            <th>Joining Date</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Created At</th>
                            <th width="190">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($onboardings as $onboarding)

                            @php
                                $statusLabels = [
                                    'offer_accepted' => 'Offer Accepted',
                                    'backout' => 'Backout',
                                    'docs_share' => 'Docs Share',
                                    'joined' => 'Joined',
                                    'in_progress' => 'In Progress',
                                    'bgv_innititead' => 'BGV Initiated',
                                    'bgv_completed' => 'BGV Completed',
                                ];

                                $statusClasses = [
                                    'offer_accepted' => 'bg-info text-dark',
                                    'backout' => 'bg-danger',
                                    'docs_share' => 'bg-primary',
                                    'joined' => 'bg-success',
                                    'in_progress' => 'bg-warning text-dark',
                                    'bgv_innititead' => 'bg-secondary',
                                    'bgv_completed' => 'bg-success',
                                ];

                                $progress = $taskProgress->get($onboarding->id);
                                $totalTasks = (int) ($progress->total_tasks ?? 0);
                                $completedTasks = (int) ($progress->completed_tasks ?? 0);
                            @endphp

                            <tr>

                                <td class="ps-3 text-muted">
                                    {{ $onboardings->firstItem() + $loop->index }}
                                </td>

                                {{-- Employee --}}
                                <td>
                                    @if($onboarding->user)
                                        <span class="fw-semibold">
                                            {{ $onboarding->user->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Offer Date --}}
                                <td>
                                    {{ $onboarding->offer_date
                                        ? $onboarding->offer_date->format('d-m-Y')
                                        : '-' }}
                                </td>

                                {{-- Offer Accepted Date --}}
                                <td>
                                    {{ $onboarding->offer_accepted_date
                                        ? $onboarding->offer_accepted_date->format('d-m-Y')
                                        : '-' }}
                                </td>

                                {{-- Joining Date --}}
                                <td>
                                    {{ $onboarding->joining_date
                                        ? $onboarding->joining_date->format('d-m-Y')
                                        : '-' }}
                                </td>

                                {{-- Status --}}
                                <td>
                                    <span class="badge rounded-pill {{ $statusClasses[$onboarding->status] ?? 'bg-secondary' }}">
                                        {{ $statusLabels[$onboarding->status] ?? ucfirst(str_replace('_', ' ', $onboarding->status)) }}
                                    </span>
                                </td>

                                {{-- Created By --}}
                                <td>
                                    {{ $onboarding->createdBy->name ?? '-' }}
                                </td>

                                {{-- Created At --}}
                                <td>
                                    <span class="text-nowrap">
                                        {{ $onboarding->created_at?->format('d-m-Y') ?? '-' }}
                                    </span>
                                    <div class="small text-muted">
                                        {{ $onboarding->created_at?->format('H:i') ?? '' }}
                                    </div>
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="d-flex align-items-center gap-1 flex-nowrap">

                                        {{-- View --}}
                                        <a href="{{ route('onboarding.initiate.show', $onboarding) }}"
                                           class="btn btn-sm btn-outline-success"
                                           title="View"
                                           aria-label="View">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('onboarding.initiate.edit', $onboarding) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit"
                                           aria-label="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        {{-- Tasks and progress --}}
                                        <a href="{{ route('onboarding.tasks.index', ['onboarding_id' => $onboarding->id]) }}"
                                           class="btn btn-sm btn-outline-info text-nowrap"
                                           title="Tasks: {{ $completedTasks }} of {{ $totalTasks }} completed"
                                           aria-label="View onboarding tasks">
                                            <i class="fa-solid fa-list-check"></i>
                                            <span class="small ms-1">{{ $completedTasks }}/{{ $totalTasks }}</span>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('onboarding.initiate.destroy', $onboarding) }}"
                                              method="POST"
                                              class="m-0"
                                              onsubmit="return confirm('Are you sure you want to delete this onboarding record?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete"
                                                    aria-label="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fa-solid fa-users fa-2x text-muted mb-3"></i>
                                    <h6 class="mb-1">No onboarding records found</h6>
                                    <p class="text-muted small mb-0">
                                        Try changing your search or filters.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        @if($onboardings->hasPages())
            <div class="card-footer bg-white border-0">
                {{ $onboardings->links() }}
            </div>
        @endif

    </div>

</div>

@endsection