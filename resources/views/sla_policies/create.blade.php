@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>Add SLA Policy</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('sla-policies.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label>SLA Name <span class="text-danger">*</span></label>

                        <input type="text" name="sla_name" class="form-control" value="{{ old('sla_name') }}" required>

                    </div>

                    <div class="mb-3">

                        <label>Priority Level <span class="text-danger">*</span></label>

                        <select name="priority_level" class="form-select" required>
                            <option value="">-- Select Priority Level --</option>
                            <option value="Low" {{ old('priority_level') == 'Low' ? 'selected' : '' }}>Low</option>
                            <option value="Medium" {{ old('priority_level') == 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="High" {{ old('priority_level') == 'High' ? 'selected' : '' }}>High</option>
                            <option value="Critical" {{ old('priority_level') == 'Critical' ? 'selected' : '' }}>Critical</option>
                        </select>

                    </div>

                    <div class="mb-3">

                        <label>Response Time (Minutes) <span class="text-danger">*</span></label>

                        <input type="number" name="response_minutes" class="form-control"
                            value="{{ old('response_minutes') }}" required>

                    </div>

                    <div class="mb-3">

                        <label>Resolution Time (Minutes) <span class="text-danger">*</span></label>

                        <input type="number" name="resolution_minutes" class="form-control"
                            value="{{ old('resolution_minutes') }}" required>

                    </div>

                    <div class="mb-3">

                        <label>Description <span class="text-danger">*</span></label>

                        <textarea name="description" class="form-control" rows="4"
                            required>{{ old('description') }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label>Status</label>

                        <select name="active" class="form-select">

                            <option value="1">Active</option>

                            <option value="0">Inactive</option>

                        </select>

                    </div>

                    <button class="btn btn-success">
                        Save
                    </button>

                    <a href="{{ route('sla-policies.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
