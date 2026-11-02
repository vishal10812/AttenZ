@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h3 class="mb-0">SLA Policies</h3>

            <a href="{{ route('sla-policies.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add SLA Policy
            </a>

        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>SLA Name</th>
                    <th>Response (Minutes)</th>
                    <th>Resolution (Minutes)</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="170">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($slaPolicies as $policy)
                    <tr>

                        <td>{{ $policy->sla_name }}</td>

                        <td>{{ $policy->response_minutes }}</td>

                        <td>{{ $policy->resolution_minutes }}</td>

                        <td>{{ $policy->description }}</td>

                        <td>
                            @if ($policy->active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>

                        <td>

                            <a href="{{ route('sla-policies.edit', $policy) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('sla-policies.destroy', $policy) }}" method="POST" class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this SLA Policy?')">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            No Record Found
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

        {{ $slaPolicies->links() }}

    </div>
@endsection
