@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>Edit SLA Policy</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('sla-policies.update', $sla_policy) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label>SLA Name <span class="text-danger">*</span></label>

                        <input type="text" name="sla_name" class="form-control"
                            value="{{ old('sla_name', $sla_policy->sla_name) }}" required>

                    </div>

                    <div class="mb-3">

                        <label>Priority Level <span class="text-danger">*</span></label>

                        <select name="priority_level" class="form-select" required>
                            <option value="">-- Select Priority Level --</option>
                            <option value="Low" {{ old('priority_level', $sla_policy->priority_level) == 'Low' ? 'selected' : '' }}>Low</option>
                            <option value="Medium" {{ old('priority_level', $sla_policy->priority_level) == 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="High" {{ old('priority_level', $sla_policy->priority_level) == 'High' ? 'selected' : '' }}>High</option>
                            <option value="Critical" {{ old('priority_level', $sla_policy->priority_level) == 'Critical' ? 'selected' : '' }}>Critical</option>
                        </select>

                    </div>

                    <div class="mb-3">

                        <label>Response Time (Minutes) <span class="text-danger">*</span></label>

                        <input type="number" name="response_minutes" class="form-control"
                            value="{{ old('response_minutes', $sla_policy->response_minutes) }}" required>

                    </div>

                    <div class="mb-3">

                        <label>Resolution Time (Minutes) <span class="text-danger">*</span></label>

                        <input type="number" name="resolution_minutes" class="form-control"
                            value="{{ old('resolution_minutes', $sla_policy->resolution_minutes) }}" required>

                    </div>

                    <div class="mb-3">

                        <label>Description <span class="text-danger">*</span></label>

                        <textarea name="description" class="form-control" rows="4"
                            required>{{ old('description', $sla_policy->description) }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label>Status</label>

                        <select name="active" class="form-select">

                            <option value="1" {{ $sla_policy->active == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ $sla_policy->active == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <button class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('sla-policies.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
