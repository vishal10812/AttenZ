@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>Add Support Group</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('support-groups.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">
                            Group Name <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="group_name" class="form-control" value="{{ old('group_name') }}"
                            placeholder="Enter Group Name">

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
                                <option value="{{ $gt->id }}" {{ old('group_type_id') == $gt->id ? 'selected' : '' }}>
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

                        <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                            placeholder="Enter Group Email">

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>

                        <textarea name="description" rows="4" class="form-control" placeholder="Enter Description">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Save
                    </button>

                    <a href="{{ route('support-groups.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
