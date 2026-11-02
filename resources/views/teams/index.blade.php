@extends('layouts.app')

@section('title', 'Team Management')

@section('content')

    <div class="container-fluid">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow">

            {{-- Card Header --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fa fa-users text-primary"></i>
                    Team Management
                </h4>

                <a href="{{ route('teams.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Add Team
                </a>
            </div>

            {{-- Card Body --}}
            <div class="card-body">

                {{-- Search --}}
                <form action="{{ route('teams.index') }}" method="GET" class="row g-2 mb-3">

                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search Team..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i> Search
                        </button>

                        <a href="{{ route('teams.index') }}" class="btn btn-secondary">
                            <i class="fa fa-refresh"></i> Reset
                        </a>
                    </div>

                </form>

                {{-- Team Table --}}
                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Team Name</th>
                                <th width="150" class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($teams as $key => $team)
                                <tr>

                                    <td>{{ $teams->firstItem() + $key }}</td>

                                    <td>{{ $team->team_name }}</td>

                                    <td class="text-center">

                                        <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <form action="{{ route('teams.destroy', $team->id) }}" method="POST"
                                            class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this team?')">
                                                <i class="fa fa-trash"></i>
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        No Team Found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-end">
                    {{ $teams->links() }}
                </div>

            </div>

        </div>

    </div>

@endsection
