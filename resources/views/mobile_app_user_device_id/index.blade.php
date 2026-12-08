@extends('layouts.app')

@section('title', 'Mobile App User Devices')

@section('content')

    <style>
        .um-wrap {
            padding: 4px 2px;
        }

        .um-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .um-title {
            font-size: 26px;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        .um-add-btn {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #2563eb;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 8px 20px rgba(37, 99, 235, .35);
            transition: .2s;
            text-decoration: none;
        }

        .um-add-btn:hover {
            background: #1d4ed8;
            color: #fff;
            transform: translateY(-2px);
        }

        .um-table-wrap {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .um-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .um-table thead tr th {
            background: #111827;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            padding: 14px 16px;
            text-align: left;
            white-space: nowrap;
        }

        .um-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            color: #111827;
            vertical-align: middle;
        }

        .um-table tbody tr:last-child td {
            border-bottom: none;
        }

        .um-table tbody tr:hover {
            background: #f9fafb;
        }

        .um-badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
        }

        .um-badge.active {
            background: #15803d;
        }

        .um-badge.inactive {
            background: #6b7280;
        }

        .um-badge.pending {
            background: #d97706;
        }

        .um-actions {
            display: flex;
            gap: 8px;
        }

        .um-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid;
            background: #fff;
            transition: .2s;
            text-decoration: none;
            cursor: pointer;
        }

        .um-icon-btn.edit {
            color: #d97706;
            border-color: #fbbf24;
        }

        .um-icon-btn.edit:hover {
            background: #fbbf24;
            color: #fff;
        }

        .um-icon-btn.delete {
            color: #dc2626;
            border-color: #fca5a5;
        }

        .um-icon-btn.delete:hover {
            background: #dc2626;
            color: #fff;
        }

        .um-pagination-wrap {
            padding: 14px 16px;
            display: flex;
            justify-content: flex-end;
        }

        .um-pagination-wrap .pagination {
            gap: 6px;
            margin: 0;
        }

        .um-pagination-wrap .page-link {
            border-radius: 8px !important;
            border: 1px solid #dbeafe !important;
            color: #2563eb !important;
            font-weight: 600;
            min-width: 38px;
            text-align: center;
        }

        .um-pagination-wrap .page-item.active .page-link {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
        }

        .um-pagination-wrap .page-item.disabled .page-link {
            color: #cbd5e1 !important;
            border-color: #e5e7eb !important;
            background: #fff !important;
        }
    </style>

    {{-- Select2 CSS for searchable User dropdown --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>
        .user-select2 + .select2-container {
            width: 100% !important;
        }

        .user-select2 + .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        .user-select2 + .select2-container .select2-selection--single .select2-selection__rendered {
            line-height: normal;
            padding-left: 12px;
            padding-right: 30px;
            color: #212529;
        }

        .user-select2 + .select2-container .select2-selection--single .select2-selection__arrow {
            height: 36px;
            right: 6px;
        }

        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #2563eb;
        }

        .select2-dropdown {
            border-color: #dee2e6;
        }
    </style>

    <div class="container-fluid px-2 px-md-3 py-3 um-wrap">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Header --}}
        <div class="um-header-row">

            <h1 class="um-title">
                Mobile App User Devices
            </h1>

            <a href="{{ route('mobile-app-user-devices.create') }}" class="um-add-btn" title="Add Device">
                <i class="fa fa-plus"></i>
            </a>

        </div>

        {{-- Search / Filter --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">

                <form method="GET" action="{{ route('mobile-app-user-devices.index') }}">

                    <div class="row g-2">

                        {{-- Search --}}
                        <div class="col-md-3">
                            <label class="form-label">
                                Search
                            </label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Device ID / Brand / Model">
                        </div>

                        {{-- User --}}
                        <div class="col-md-3">
                            <label class="form-label">
                                User
                            </label>

                            <select name="user_id" class="form-select user-select2" data-placeholder="Search user..." style="width: 100%;">

                                <option value="">All Users</option>

                                @foreach ($filterUsers as $filterUser)
                                    <option value="{{ $filterUser->id }}"
                                        {{ request('user_id') == $filterUser->id ? 'selected' : '' }}>
                                        {{ $filterUser->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- App --}}
                        <div class="col-md-3">
                            <label class="form-label">
                                App
                            </label>

                            <select name="app_id" class="form-select">

                                <option value="">All Apps</option>

                                @foreach ($mobileApps as $app)
                                    <option value="{{ $app['id'] }}"
                                        {{ request('app_id') == $app['id'] ? 'selected' : '' }}>
                                        {{ $app['app_name'] }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-2">
                            <label class="form-label">
                                Status
                            </label>

                            <select name="active" class="form-select">

                                <option value="">All</option>

                                <option value="yes" {{ request('active') == 'yes' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="pending_approval" {{ request('active') == 'pending_approval' ? 'selected' : '' }}>
                                    Pending Approval
                                </option>

                                <option value="no" {{ request('active') == 'no' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>
                        </div>

                        {{-- Buttons --}}
                        <div class="col-md-1 d-flex align-items-end gap-2">

                            <button type="submit" class="btn btn-primary" title="Search">
                                <i class="fa fa-search"></i>
                            </button>

                            <a href="{{ route('mobile-app-user-devices.index') }}" class="btn btn-secondary"
                                title="Reset">
                                <i class="fa fa-refresh"></i>
                            </a>

                        </div>

                    </div>

                </form>

            </div>
        </div>

        {{-- Table --}}
        <div class="um-table-wrap">

            <div class="table-responsive">

                <table class="um-table">

                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>User</th>
                            <th>App Name</th>
                            <th>Device ID</th>
                            <th>Brand / Model</th>
                            <th>Status</th>
                            <th width="110">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($devices as $device)
                            <tr>

                                {{-- # --}}
                                <td>
                                    {{ $devices->firstItem() + $loop->index }}
                                </td>

                                {{-- User --}}
                                <td>
                                    {{ $userNames[$device->user_id] ?? $device->user_id }}
                                </td>

                                {{-- App Name --}}
                                <td>
                                    {{ $appNames[$device->app_id] ?? $device->app_id }}
                                </td>

                                {{-- Device ID --}}
                                <td>
                                    <span class="fw-semibold">
                                        {{ $device->device_id }}
                                    </span>
                                </td>

                                {{-- Brand / Model --}}
                                <td>
                                    {{ $device->mobile_brand_name ?: '-' }}/{{ $device->mobile_model ?: '-' }}
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if ($device->active === 'yes')
                                        <span class="um-badge active">Active</span>
                                    @elseif ($device->active === 'pending_approval')
                                        <span class="um-badge pending">Pending Approval</span>
                                    @else
                                        <span class="um-badge inactive">Inactive</span>
                                    @endif
                                </td>

                               
                                {{-- Action --}}
                                <td>

                                    <div class="um-actions">

                                        <a href="{{ route('mobile-app-user-devices.show', $device->id) }}"
                                            class="um-icon-btn view" title="View">
                                            <i class="fa fa-eye"></i>
                                        </a>

                                        <a href="{{ route('mobile-app-user-devices.edit', $device->id) }}"
                                            class="um-icon-btn edit" title="Edit">
                                            <i class="fa fa-pencil"></i>
                                        </a>

                                        <button type="button" class="um-icon-btn delete" title="Delete"
                                            onclick="document.getElementById('delete-form-{{ $device->id }}').requestSubmit()">
                                            <i class="fa fa-trash"></i>
                                        </button>

                                        <form id="delete-form-{{ $device->id }}" method="POST"
                                            action="{{ route('mobile-app-user-devices.destroy', $device->id) }}"
                                            class="delete-device-form d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    No devices found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if ($devices->hasPages())
                <div class="um-pagination-wrap">
                    {{ $devices->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection

@push('scripts')
    {{-- jQuery is required by Select2. If the layout already loads jQuery, this CDN include can be removed. --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.user-select2').select2({
                placeholder: 'Search user...',
                allowClear: true,
                width: '100%',
                minimumResultsForSearch: 0
            });
        });

        document.querySelectorAll('.delete-device-form').forEach(function (form) {

            form.addEventListener('submit', function (e) {

                e.preventDefault();

                if (typeof Swal !== 'undefined') {

                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'This device will be deleted.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it',
                        cancelButtonText: 'Cancel'
                    }).then(function (result) {

                        if (result.isConfirmed) {
                            form.submit();
                        }

                    });

                } else {

                    if (confirm('Are you sure you want to delete this device?')) {
                        form.submit();
                    }

                }

            });

        });
    </script>
@endpush