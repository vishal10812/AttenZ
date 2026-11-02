@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Group Types</h3>

            <a href="{{ route('group-types.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Add Group Type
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
                    <th>Name</th>
                    <th>Description</th>
                    <th width="100">Status</th>
                    <th width="170">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groupTypes as $groupType)
                    <tr>
                        <td>{{ $groupType->name }}</td>
                        <td>{{ $groupType->description ?? '-' }}</td>
                        <td>
                            @if ($groupType->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('group-members.index', ['group_type_id' => $groupType->id]) }}"
                                    class="btn btn-info btn-sm" title="View Group Members">
                                    <i class="fa-solid fa-user-group"></i>
                                </a>

                                <a href="{{ route('group-members.create', ['group_type_id' => $groupType->id]) }}"
                                    class="btn btn-success btn-sm" title="Add Group Member">
                                    <i class="fa-solid fa-user-plus"></i>
                                </a>

                                <a href="{{ route('group-types.edit', $groupType->id) }}" class="btn btn-warning btn-sm" title="Edit Group Type">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('group-types.destroy', $groupType->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete Group Type" onclick="return confirm('Delete this group type?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No group types found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-end">
            {{ $groupTypes->links() }}
        </div>
    </div>
@endsection
