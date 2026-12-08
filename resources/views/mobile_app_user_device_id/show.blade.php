
@extends('layouts.app')

@section('title', 'View Mobile App User Device')

@section('content')
<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Mobile App User Device Details</h4>

            <div>
                <a href="{{ route('mobile-app-user-devices.edit', $mobileAppUserDevice->id) }}"
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>

                <a href="{{ route('mobile-app-user-devices.index') }}"
                   class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">User Name</label>
                    <p>{{ $user->name ?? '-' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">App Name</label>
                    <p>{{ $appName ?? '-' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Device ID</label>
                    <p>{{ $mobileAppUserDevice->device_id ?? '-' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Mobile Number</label>
                    <p>{{ $mobileAppUserDevice->mobile_number ?? '-' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Brand / Model</label>
                    <p>
                        {{ $mobileAppUserDevice->mobile_brand_name ?: '-' }}/{{ $mobileAppUserDevice->mobile_model ?: '-' }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">App Current Version</label>
                    <p>{{ $mobileAppUserDevice->app_current_version ?? '-' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Status</label>
                    <p>
                        @if($mobileAppUserDevice->active == 'yes')
                            <span class="badge bg-success">Active</span>
                        @elseif($mobileAppUserDevice->active == 'pending_approval')
                            <span class="badge bg-warning text-dark">Pending Approval</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Created At</label>
                    <p>{{ $mobileAppUserDevice->created_at ?? '-' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Updated At</label>
                    <p>{{ $mobileAppUserDevice->updated_at ?? '-' }}</p>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection