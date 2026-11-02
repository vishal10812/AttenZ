@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h3 class="mb-0">Group Members</h3>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('support-groups.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>

                <a href="{{ route('group-members.create', ['group_id' => $selectedGroup]) }}" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus"></i> Add Group Member
                </a>
            </div>

        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>
                    <th>Support Group</th>
                    <th>User</th>
                    <th width="180">Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($groupMembers as $member)
                    <tr>

                        <td>{{ $member->supportGroup->group_name ?? '-' }}</td>

                        <td>{{ $member->user->name ?? '-' }}</td>

                        <td>

                            <a href="{{ route('group-members.edit', $member) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('group-members.destroy', $member) }}" method="POST" class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Delete this member?')" class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center">
                            No Record Found
                        </td>

                    </tr>
                @endforelse

            </tbody>

        </table>

        {{ $groupMembers->links() }}

    </div>
@endsection
