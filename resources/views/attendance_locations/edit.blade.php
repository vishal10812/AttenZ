@extends('layouts.app')

@section('title', 'Edit Attendance Location')

@push('styles')
    <style>
        .attloc-form-wrap {
            max-width: 1120px;
            margin: 0 auto;
        }

        .attloc-form-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 22px 26px;
            color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2);
            margin-bottom: 18px;
        }

        .attloc-form-hero::before {
            content: "";
            position: absolute;
            top: -55px;
            right: 100px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(96, 165, 250, 0.28) 0%, transparent 70%);
            pointer-events: none;
        }

        .attloc-form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        body.dashboard-dark .attloc-form-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid attloc-form-wrap py-2">
        <div class="attloc-form-hero">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 1;">
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                        style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Geofence
                    </span>
                    <h4 class="mb-1 fw-bold text-white">Edit Location · {{ $attendanceLocation->location_name }}</h4>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13px;">
                        Update coordinates, geofence radius, type, or active status
                    </p>
                </div>

                <a href="{{ route('attendance-locations.index') }}"
                    class="btn btn-light fw-semibold px-3 py-2 rounded-3 text-primary shadow-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to Locations
                </a>
            </div>
        </div>

        <div class="attloc-form-card">
            <form method="POST" action="{{ route('attendance-locations.update', $attendanceLocation->id) }}">
                @csrf
                @method('PUT')

                <div class="p-4">
                    @include('attendance_locations._form')
                </div>

                <div class="card-footer bg-light py-3 px-4 d-flex align-items-center justify-content-end gap-2 border-top">
                    <a href="{{ route('attendance-locations.index') }}"
                        class="btn btn-light border fw-semibold px-3 rounded-3">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary fw-semibold px-4 rounded-3">
                        <i class="fa-solid fa-check me-1"></i> Update Location
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
