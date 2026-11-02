@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>Add Group Member</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('group-members.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">
                            Support Group <span class="text-danger">*</span>
                        </label>
                        @if(isset($selectedGroupType))
                            <select name="group_id" class="form-select" required>
                                <option value="">Select Support Group</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}"
                                        {{ old('group_id') == $group->id ? 'selected' : '' }}>
                                        {{ $group->group_name }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <select class="form-select" disabled>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}"
                                        {{ old('group_id', $selectedGroup) == $group->id ? 'selected' : '' }}>
                                        {{ $group->group_name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="group_id" value="{{ old('group_id', $selectedGroup) }}">
                        @endif

                        @error('group_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            User <span class="text-danger">*</span>
                        </label>

                        <select name="user_id" class="form-select" required>

                            <option value="">Select User</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>

                                    {{ $user->name }}

                                </option>
                            @endforeach

                        </select>

                        @error('user_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <input type="hidden" name="origin_group_id" value="{{ request('group_id') }}">

                    <button class="btn btn-success">
                        Save
                    </button>

                    <a href="{{ route('group-members.index', ['group_id' => $selectedGroup]) }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
