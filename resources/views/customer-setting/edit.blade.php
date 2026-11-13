
@extends('layouts.app')

@section('title', 'Customer Settings')

@section('content')
<div class="container-fluid py-3">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Customer Settings</h4>
            <p class="text-muted mb-0">
                Manage ATS customer integration credentials.
            </p>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">ATS Configuration</h5>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('customer-setting.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- ATS Client Code --}}
                <div class="mb-4">
                    <label for="ats_client_code" class="form-label fw-semibold">
                        ATS Client Code
                    </label>
                    <input
                        type="text"
                        name="ats_client_code"
                        id="ats_client_code"
                        class="form-control"
                        placeholder="Enter ATS Client Code"
                        value="{{ old('ats_client_code', $settings['ats_client_code']->param_value ?? '') }}"
                    >
                </div>

                {{-- ATS System User ID --}}
                <div class="mb-4">
                    <label for="ats_system_user_user_id" class="form-label fw-semibold">
                        ATS System User ID
                    </label>
                    <input
                        type="text"
                        name="ats_system_user_user_id"
                        id="ats_system_user_user_id"
                        class="form-control"
                        placeholder="Enter ATS System User ID"
                        value="{{ old('ats_system_user_user_id', $settings['ats_system_user_user_id']->param_value ?? '') }}"
                    >
                </div>

                {{-- ATS System User Password --}}
                <div class="mb-4">
                    <label for="ats_system_user_user_password" class="form-label fw-semibold">
                        ATS System User Password
                    </label>
                    <input
                        type="password"
                        name="ats_system_user_user_password"
                        id="ats_system_user_user_password"
                        class="form-control"
                        placeholder="Enter ATS System User Password"
                        value="{{ old('ats_system_user_user_password', $settings['ats_system_user_user_password']->param_value ?? '') }}"
                    >
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ url()->previous() }}" class="btn btn-light border">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Update Settings
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection