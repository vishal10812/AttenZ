
@extends('layouts.app')

@section('title', 'Branches')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="mb-1">Branch Management</h4>
            <p class="text-muted mb-0">Manage company branches and contact details.</p>
        </div>

        <a href="{{ route('branches.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Add Branch
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('branches.index') }}">
                <div class="row g-2 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label">Search Branch</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="Branch name, city, state or contact person"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="Active" @selected(request('status') === 'Active')>
                                Active
                            </option>
                            <option value="Inactive" @selected(request('status') === 'Inactive')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                        </button>
                        <a href="{{ route('branches.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Branch List</h6>
                <span class="text-muted small">
                    Total: {{ $branches->total() }}
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Branch</th>
                            <th>Location</th>
                            <th>Contact Person</th>
                            <th>Contact Details</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($branches as $branch)
                            <tr>
                                <td class="ps-3">
                                    {{ $branches->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">{{ $branch->branch_name }}</div>
                                    <small class="text-muted">ID: {{ $branch->id }}</small>
                                </td>

                                <td>
                                    {{ $branch->city ?: '—' }}
                                    @if($branch->state)
                                        <div class="small text-muted">{{ $branch->state }}</div>
                                    @endif
                                </td>

                                <td>{{ $branch->contact_person ?: '—' }}</td>

                                <td>
                                    @if($branch->contact_number)
                                        <div>{{ $branch->contact_number }}</div>
                                    @endif
                                    @if($branch->email)
                                        <small class="text-muted">{{ $branch->email }}</small>
                                    @endif
                                    @if(!$branch->contact_number && !$branch->email)
                                        —
                                    @endif
                                </td>

                                <td>
                                    @if($branch->status === 'Active')
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            {{ $branch->status ?: 'Unknown' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('branches.show', $branch) }}"
                                           class="btn btn-sm btn-outline-info"
                                           title="View">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <a href="{{ route('branches.edit', $branch) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form action="{{ route('branches.destroy', $branch) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this branch?')">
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
                                <td colspan="7" class="text-center py-5">
                                    <i class="fa-solid fa-code-branch fs-2 text-muted mb-2"></i>
                                    <p class="mb-1 fw-semibold">No branches found</p>
                                    <small class="text-muted">Add a branch or change your search filters.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($branches->hasPages())
            <div class="card-footer bg-white">
                {{ $branches->links() }}
            </div>
        @endif
    </div>
</div>
@endsection