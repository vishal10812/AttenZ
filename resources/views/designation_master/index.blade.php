@extends('layouts.app')

@section('title', 'Designation Master')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">Designation Master</h4>
                <p class="text-muted mb-0">
                    Manage employee designations
                </p>
            </div>

            <a href="{{ route('designation-master.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-1"></i>
                Add Designation
            </a>

        </div>

        {{-- SEARCH / FILTER --}}
        <div class="card shadow-sm mb-3">

            <div class="card-body">

                <form method="GET" action="{{ route('designation-master.index') }}">

                    <div class="row g-2">

                        <div class="col-md-5">

                            <label class="form-label">
                                Search
                            </label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Code, name or description">

                        </div>

                        <div class="col-md-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-select">

                                <option value="">
                                    All
                                </option>

                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                        </div>

                        <div class="col-md-4 d-flex align-items-end gap-2">

                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search me-1"></i>
                                Search
                            </button>

                            <a href="{{ route('designation-master.index') }}" class="btn btn-outline-secondary">
                                Reset
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        {{-- DESIGNATION TABLE --}}
        <div class="card shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover table-bordered mb-0 align-middle">

                        <thead class="table-light">

                            <tr>
                                <th width="70">#</th>
                                <th>Code</th>
                                <th>Designation</th>
                                <th>Level</th>
                                <th>Top Designation</th>
                                <th>Status</th>
                                <th width="180">Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($designations as $designation)
                                <tr>

                                    <td>
                                        {{ $designations->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $designation->designation_code }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $designation->designation_name }}
                                    </td>

                                    <td>
                                        {{ $designation->designation_level }}
                                    </td>

                                    <td>

                                        @if ($designation->is_top_designation)
                                            <span class="badge bg-primary">
                                                Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                No
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        @if ($designation->is_active)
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

                                        <a href="{{ route('designation-master.show', $designation->id) }}"
                                            class="btn btn-sm btn-outline-info" title="View">
                                            <i class="fa fa-eye"></i>
                                        </a>

                                        <a href="{{ route('designation-master.edit', $designation->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <form action="{{ route('designation-master.destroy', $designation->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this designation?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7" class="text-center py-4 text-muted">

                                        No designations found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- PAGINATION --}}
        @if ($designations->hasPages())
            <div class="mt-3">

                {{ $designations->links() }}

            </div>
        @endif

    </div>

@endsection
