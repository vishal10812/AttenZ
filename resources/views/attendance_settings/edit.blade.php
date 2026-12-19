@extends('layouts.app')

@section('title', 'Edit Attendance Setting')

@section('content')
<div class="container-fluid py-2" style="max-width: 960px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 p-4 rounded-4 text-white"
        style="background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%); box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);">
        <div class="d-flex align-items-center gap-3">
            <span class="rounded-3 d-inline-flex align-items-center justify-content-center"
                style="width: 44px; height: 44px; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.24); font-size: 18px;">
                <i class="fas fa-sliders"></i>
            </span>
            <div>
                <h4 class="mb-0 fw-bold text-white">Edit Attendance Setting</h4>
                <small style="color: rgba(255,255,255,0.82);">{{ $attendanceSetting->param_name }}</small>
            </div>
        </div>
        <a href="{{ route('attendance-settings.index') }}" class="btn btn-light btn-sm fw-semibold px-3 py-2 rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden" style="border-top: 3px solid #2563eb !important;">
        <div class="card-body p-4">
            <form action="{{ route('attendance-settings.update', $attendanceSetting->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Parameter Name</label>
                    <input type="text" class="form-control bg-light" value="{{ $attendanceSetting->param_name }}" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Parameter Value <span class="text-danger">*</span></label>
                    <input type="text" name="param_value"
                        class="form-control @error('param_value') is-invalid @enderror"
                        value="{{ old('param_value', $attendanceSetting->param_value) }}">
                    @error('param_value')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Remarks</label>
                    <textarea class="form-control bg-light" rows="3" readonly>{{ $attendanceSetting->remarks }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('attendance-settings.index') }}" class="btn btn-outline-secondary fw-semibold px-3 rounded-3">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                    <button type="submit" class="btn btn-primary fw-semibold px-4 rounded-3">
                        <i class="fas fa-save me-1"></i> Update Setting
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
