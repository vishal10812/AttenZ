@extends('layouts.app')

@section('title', 'Edit KPI Template')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <h5 class="mb-0">
                    <i class="fa fa-edit me-2"></i>
                    Edit KPI Template
                </h5>

            </div>

            <div class="card-body">

                @if ($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif

                <form method="POST" action="{{ route('kpi-templates.update', $kpiTemplate) }}">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- Name --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                KPI Template Name <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $kpiTemplate->name) }}" placeholder="Enter KPI template name"
                                required>

                        </div>

                        {{-- Team --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Team <span class="text-danger">*</span>
                            </label>

                            <select name="team_id" class="form-select @error('team_id') is-invalid @enderror" required>

                                <option value="">Select Team</option>

                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}"
                                        {{ old('team_id', $kpiTemplate->team_id) == $team->id ? 'selected' : '' }}>
                                        {{ $team->team_name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('team_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Target --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Target
                            </label>

                            <input type="number" name="target" class="form-control"
                                value="{{ old('target', $kpiTemplate->target) }}" placeholder="Enter target" min="0"
                                step="0.01">

                        </div>

                        {{-- Weightage --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Weightage (%)
                            </label>

                            <input type="number" name="weightage" class="form-control"
                                value="{{ old('weightage', $kpiTemplate->weightage) }}" placeholder="Enter weightage"
                                min="0" max="100" step="0.01">

                        </div>

                        {{-- Description --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea name="description" class="form-control" rows="4" placeholder="Enter KPI description">{{ old('description', $kpiTemplate->description) }}</textarea>

                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status <span class="text-danger">*</span>
                            </label>

                            <select name="is_active" class="form-select" required>

                                <option value="1"
                                    {{ old('is_active', $kpiTemplate->is_active) == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0"
                                    {{ old('is_active', $kpiTemplate->is_active) == '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-primary">

                            <i class="fa fa-save me-1"></i>
                            Update

                        </button>

                        <a href="{{ route('kpi-templates.index') }}" class="btn btn-secondary">

                            <i class="fa fa-times me-1"></i>
                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
