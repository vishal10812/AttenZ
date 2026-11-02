@extends('layouts.app')

@section('title', 'Salary Structure')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Salary Structure</h4>
                <small class="text-muted">
                    Manage Salary Structures
                </small>
            </div>

            <a href="{{ route('salary-structures.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-1"></i>
                Add Salary Structure
            </a>

        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Error Message --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Filter --}}
        <div class="card mb-3">

            <div class="card-body">

                <form method="GET" action="{{ route('salary-structures.index') }}">

                    <div class="row align-items-end">

                        {{-- Search --}}
                        <div class="col-md-5">

                            <label class="form-label">
                                Search
                            </label>

                            <input type="text" name="search" class="form-control" placeholder="Search structure name..."
                                value="{{ request('search') }}">

                        </div>


                        {{-- Status --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-select">

                                <option value="">
                                    All
                                </option>

                                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                        </div>


                        {{-- Search Button --}}
                        <div class="col-md-4">

                            <button type="submit" class="btn btn-primary me-2">

                                <i class="fa fa-search me-1"></i>
                                Search

                            </button>

                            <a href="{{ route('salary-structures.index') }}" class="btn btn-secondary">

                                <i class="fa fa-refresh me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- Salary Structure Table --}}
        <div class="card">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover mb-0">

                        <thead class="table-light">

                            <tr>

                                <th width="70">
                                    #
                                </th>

                                <th>
                                    Structure Name
                                </th>

                                <th>
                                    Description
                                </th>

                                <th width="120">
                                    Status
                                </th>

                                <th width="180">
                                    Created At
                                </th>

                                <th width="150">
                                    Action
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($salaryStructures as $key => $salaryStructure)
                                <tr>

                                    {{-- Serial Number --}}
                                    <td>
                                        {{ $salaryStructures->firstItem() + $key }}
                                    </td>


                                    {{-- Structure Name --}}
                                    <td>

                                        <strong>
                                            {{ $salaryStructure->structure_name }}
                                        </strong>

                                    </td>


                                    {{-- Description --}}
                                    <td>
                                        {{ $salaryStructure->description ?? '-' }}
                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if ($salaryStructure->is_active)
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Created At --}}
                                    <td>

                                        @if ($salaryStructure->created_at)
                                            {{ $salaryStructure->created_at->format('d-m-Y H:i') }}
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- Action --}}
                                    <td>


                                        {{-- Edit --}}
                                        <a href="{{ route('salary-structures.edit', $salaryStructure->id) }}"
                                            class="btn btn-sm btn-primary" title="Edit">

                                            <i class="fa fa-edit"></i>

                                        </a>


                                        {{-- Delete --}}
                                        <form action="{{ route('salary-structures.destroy', $salaryStructure->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this Salary Structure?');">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center py-4">

                                        <div class="text-muted">

                                            <i class="fa fa-folder-open fa-2x mb-2"></i>

                                            <div>
                                                No Salary Structures found.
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
            @if ($salaryStructures->hasPages())
                <div class="card-footer">

                    {{ $salaryStructures->links() }}

                </div>
            @endif

        </div>

    </div>

@endsection
