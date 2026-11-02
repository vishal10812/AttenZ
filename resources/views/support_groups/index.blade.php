@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between mb-3">
            <h3>Support Groups</h3>

            <a href="{{ route('support-groups.create') }}" class="btn btn-primary">
                Add Support Group
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('support-groups.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                        placeholder="Search Group">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-secondary">
                        Search
                    </button>
                </div>
            </div>
        </form>

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>Group Name</th>
                    <th>Group Type</th>
                    <th>Email</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="170">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($supportGroups as $group)
                    <tr>

                        <td>{{ $group->group_name }}</td>
                        <td>
                            @if($group->groupType)
                                <span class="badge bg-primary">{{ $group->groupType->name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $group->email }}</td>
                        <td>{{ $group->description }}</td>

                        <td>
                            @if ($group->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>

                        <td>

                            <div class="d-flex align-items-center gap-2">

                                <a href="{{ route('group-members.index', ['group_id' => $group->id]) }}"
                                    class="btn btn-info btn-sm" title="View Group Members">
                                    <i class="fa-solid fa-user-group"></i>
                                </a>

                                <a href="{{ route('group-members.create', ['group_id' => $group->id]) }}"
                                    class="btn btn-success btn-sm" title="Add Group Member">
                                    <i class="fa-solid fa-user-plus"></i>
                                </a>

                                <a href="{{ route('support-groups.edit', $group) }}" class="btn btn-warning btn-sm"
                                    title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('support-groups.destroy', $group) }}" method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete"
                                        onclick="return confirm('Delete this group?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            No Record Found
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

        {{ $supportGroups->links() }}

    </div>
@endsection
