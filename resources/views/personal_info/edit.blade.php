@extends('layouts.app')

@section('title', ($personalInfo->exists ? 'Edit Personal Information' : 'Add Personal Information') . ' | Unibs Tools')

@push('styles')
    <style>
        .pi-wrap {
            max-width: 1440px;
            margin: 0 auto;
            padding: 8px 4px 32px;
        }

        .pi-header {
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
            border-radius: 18px;
            padding: 20px 26px;
            color: #ffffff;
            box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);
            margin-bottom: 18px;
        }

        .pi-header-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .pi-card {
            border: 1px solid #dbe3ef;
            border-top: 3px solid #2563eb;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .pi-card label,
        .pi-card .form-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 5px;
        }

        .pi-card .form-control,
        .pi-card .form-select {
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            min-height: 40px;
            font-size: 13.5px;
            color: #0f172a;
        }

        .pi-card .form-control:focus,
        .pi-card .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .pi-card .select2-container--default .select2-selection--single {
            height: 40px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            display: flex;
            align-items: center;
        }

        .pi-card .select2-container--default .select2-selection__rendered {
            line-height: 38px;
            padding-left: 12px;
            font-size: 13.5px;
            color: #0f172a;
        }

        .pi-card .select2-container--default .select2-selection__arrow {
            height: 38px;
        }

        .pi-photo-box {
            width: 190px;
            height: 190px;
            border-radius: 16px;
            border: 2px dashed #93c5fd;
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            cursor: pointer;
            overflow: hidden;
            transition: all 0.18s ease;
        }

        .pi-photo-box:hover {
            border-color: #2563eb;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.12);
        }

        .pi-footer-bar {
            background: linear-gradient(90deg, #f8fafc 0%, #eff6ff 100%);
            border-top: 1px solid #e2e8f0;
            padding: 16px 24px;
            margin: 24px -24px -24px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid pi-wrap">
        @include('partials.message')

        {{-- Executive Header --}}
        <div class="pi-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="pi-header-icon">
                    <i class="fa-solid fa-id-card"></i>
                </span>
                <div>
                    <h4 class="mb-0 fw-bold text-white">
                        {{ $personalInfo->exists ? 'Edit Personal Information' : 'Add Personal Information' }}
                    </h4>
                    <small style="color: rgba(255,255,255,0.82);">
                        Employee: <strong>{{ $user->name }}</strong> ({{ $user->email }})
                    </small>
                </div>
            </div>

            <a href="{{ route('users.index', $user->id) }}" class="btn btn-light btn-sm fw-semibold px-3 py-2 rounded-3">
                <i class="fa fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>

        <div class="pi-card">
            <div class="card-body p-4">
                <form
                    action="{{ $personalInfo->exists ? route('personal-info.update', $personalInfo->id) : route('personal-info.store') }}"
                    method="POST" enctype="multipart/form-data">

                    @csrf

                    @if ($personalInfo->exists)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="user_id" value="{{ $user->id }}">

                    @include('personal_info.form')

                    <div class="pi-footer-bar d-flex justify-content-end align-items-center gap-2">
                        <a href="{{ route('users.index', $user->id) }}" class="btn btn-outline-secondary fw-semibold px-3 py-2"
                            style="border-radius: 10px;">
                            <i class="fa fa-arrow-left me-1"></i> Back
                        </a>

                        <button type="submit" class="btn btn-primary fw-semibold px-4 py-2 shadow-sm"
                            style="border-radius: 10px;">
                            <i class="fa fa-save me-1"></i>
                            {{ $personalInfo->exists ? 'Update Information' : 'Save Information' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
