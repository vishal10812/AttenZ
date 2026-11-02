@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>Edit Group Member</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('group-members.update', $group_member) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Support Group <span class="text-danger">*</span>
                        </label>

                        <select class="form-select" disabled>

                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}"
                                    {{ old('group_id', $group_member->group_id) == $group->id ? 'selected' : '' }}>
                                    {{ $group->group_name }}
                                </option>
                            @endforeach

                        </select>

                        <!-- Hidden field because disabled fields are not submitted -->
                        <input type="hidden" name="group_id" value="{{ old('group_id', $group_member->group_id) }}">

                        @error('group_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            User <span class="text-danger">*</span>
                        </label>

                        <select name="user_id" class="form-select">

                            <option value="">Select User</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('user_id', $group_member->user_id) == $user->id ? 'selected' : '' }}>

                                    {{ $user->name }}

                                </option>
                            @endforeach

                        </select>

                        @error('user_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <button class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('group-members.index', ['group_id' => $group_member->group_id]) }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
