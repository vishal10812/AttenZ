@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>Edit Support Group</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('support-groups.update', $support_group) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Group Name <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="group_name" class="form-control"
                            value="{{ old('group_name', $support_group->group_name) }}">

                        @error('group_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Group Type <span class="text-danger">*</span>
                        </label>
                        <select name="group_type_id" class="form-select" required>
                            <option value="">-- Select Group Type --</option>
                            @foreach($groupTypes as $gt)
                                <option value="{{ $gt->id }}" {{ old('group_type_id', $support_group->group_type_id) == $gt->id ? 'selected' : '' }}>
                                    {{ $gt->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('group_type_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">

                        <label class="form-label">Email</label>

                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $support_group->email) }}">

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Description</label>

                        <textarea name="description" rows="4" class="form-control">{{ old('description', $support_group->description) }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Status</label>

                        <select name="status" class="form-select">

                            <option value="1" {{ old('status', $support_group->status) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status', $support_group->status) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('support-groups.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
