
@extends('layouts.app')

@section('title', 'Users Management | Unibs Tools')

@push('styles')
<style>
    :root {
        --user-primary: #4361ee;
        --user-dark: #1e293b;
        --user-muted: #64748b;
        --user-border: #e8edf5;
        --user-bg: #f5f7fb;
    }

    .users-page {
        max-width: 1520px;
        margin: 0 auto;
        padding: 8px 4px 28px;
    }

    .users-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 18px;
        background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
        border-radius: 18px;
        padding: 20px 26px;
        color: #ffffff;
        box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);
    }

    .users-heading h4 {
        font-size: 21px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 4px;
    }

    .users-heading h4 i {
        color: #93c5fd !important;
    }

    .users-heading p {
        color: rgba(255, 255, 255, 0.82);
        font-size: 13px;
        margin: 0;
    }

    .btn-add-user {
        background: #ffffff;
        color: #1d4ed8;
        border: 1px solid #ffffff;
        border-radius: 10px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.16);
        transition: .18s;
        white-space: nowrap;
    }

    .btn-add-user:hover {
        background: #eff6ff;
        color: #1e40af;
        transform: translateY(-1px);
    }

    .users-stat-card {
        background: linear-gradient(135deg, #ffffff 48%, #eff6ff 100%);
        border: 1px solid #dbeafe;
        border-radius: 16px;
        padding: 17px 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 18px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.035);
    }

    .users-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        background: #dbeafe;
        color: #2563eb;
        flex-shrink: 0;
    }

    .users-stat-card small {
        display: block;
        color: var(--user-muted);
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .users-stat-card h4 {
        margin: 0;
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
    }

    .users-card {
        background: #fff;
        border: 1px solid #dbe3ef;
        border-top: 3px solid #2563eb;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
    }

    .users-card-header {
        padding: 15px 20px;
        background: linear-gradient(90deg, #f8fafc 0%, #eff6ff 100%);
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .users-card-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--user-dark);
        margin: 0;
    }

    .users-card-header small {
        color: var(--user-muted);
        font-size: 12px;
    }

    .users-filter-body {
        padding: 18px 20px;
    }

    .filter-label {
        display: block;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .user-filter {
        height: 38px;
        border: 1px solid #dfe5ef;
        border-radius: 7px;
        font-size: 12px;
        box-shadow: none !important;
    }

    .user-filter:focus {
        border-color: var(--user-primary);
    }

    .btn-search {
        background: var(--user-primary);
        color: #fff;
        border-radius: 7px;
        padding: 9px 18px;
        font-size: 12px;
        font-weight: 600;
        border: none;
    }

    .btn-search:hover {
        background: #304bd0;
        color: #fff;
    }

    .btn-reset {
        background: #f1f5f9;
        color: #475569;
        border-radius: 7px;
        padding: 9px 16px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #e2e8f0;
        text-decoration: none;
    }

    .btn-reset:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .users-table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .users-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 13px;
        border-bottom: 1px solid var(--user-border);
        border-top: none;
        vertical-align: middle;
    }

    .users-table tbody td {
        padding: 12px 13px;
        font-size: 12px;
        color: #334155;
        border-color: #eef1f6;
        vertical-align: middle;
    }

    .users-table tbody tr:hover {
        background: #f8faff;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 34px;
        height: 34px;
        min-width: 34px;
        border-radius: 50%;
        background: #edf1ff;
        color: var(--user-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
    }

    .user-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 12px;
    }

    .user-email {
        color: #64748b;
        font-size: 11px;
    }

    .role-badge {
        display: inline-block;
        padding: 5px 8px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 600;
        margin: 2px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .status-inactive {
        background: #fee2e2;
        color: #dc2626;
    }

    .status-other {
        background: #fef3c7;
        color: #92400e;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .action-btn {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 11px;
        text-decoration: none;
        border: 1px solid;
        transition: .2s;
    }

    .action-view {
        color: #0891b2;
        border-color: #bae6fd;
        background: #f0f9ff;
    }

    .action-edit {
        color: #d97706;
        border-color: #fde68a;
        background: #fffbeb;
    }

    .action-personal {
        color: #16a34a;
        border-color: #bbf7d0;
        background: #f0fdf4;
    }

    .action-address {
        color: #4f46e5;
        border-color: #c7d2fe;
        background: #eef2ff;
    }

    .action-family {
        color: #7c3aed;
        border-color: #ddd6fe;
        background: #f5f3ff;
    }

    .action-delete {
        color: #dc2626;
        border-color: #fecaca;
        background: #fef2f2;
    }

    .action-btn:hover {
        filter: brightness(.95);
        transform: translateY(-1px);
    }

    .users-empty {
        padding: 40px 15px !important;
        color: #64748b !important;
        text-align: center;
    }

    .users-footer {
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-top: 1px solid var(--user-border);
        flex-wrap: wrap;
    }

    .users-footer-info {
        color: var(--user-muted);
        font-size: 12px;
    }

    .users-footer .pagination {
        margin: 0;
    }

    .users-footer .page-link {
        color: var(--user-primary);
        font-size: 12px;
        border-radius: 6px;
        margin: 0 2px;
    }

    .users-footer .active .page-link {
        background: var(--user-primary);
        border-color: var(--user-primary);
        color: #fff;
    }

    @media(max-width: 767px) {
        .users-header {
            align-items: flex-start;
        }

        .users-heading h4 {
            font-size: 19px;
        }

        .users-card-header,
        .users-footer {
            padding: 14px;
        }

        .users-filter-body {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid users-page">

    {{-- Flash Messages --}}
    @include('partials.message')

    {{-- Page Header --}}
    <div class="users-header">

        <div class="users-heading">
            <h4>
                <i class="fa-solid fa-users text-primary me-2"></i>
                User Management
            </h4>
            <p>Manage employee accounts, roles and user information.</p>
        </div>

        @if(auth()->user()->hasRole(['admin', 'hr','it admin']))
            <a href="{{ route('users.create') }}" class="btn-add-user">
                <i class="fa fa-plus me-1"></i>
                Add New User
            </a>
        @endif

    </div>

    {{-- Total Users Card --}}
    <div class="row">
        <div class="col-md-4 col-sm-6">
            <div class="users-stat-card">
                <div class="users-stat-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <small>Total Users</small>
                    <h4>{{ $users->total() }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="users-stat-card">
                <div class="users-stat-icon">
                    <i class="fa-solid fa-list-ol"></i>
                </div>
                <div>
                    <small>Records Per Page</small>
                    <h4>{{ $users->perPage() }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="users-stat-card">
                <div class="users-stat-icon">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <div>
                    <small>Total Pages</small>
                    <h4>{{ $users->lastPage() }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Search Filters --}}
    <div class="users-card">

        <div class="users-card-header">
            <h5>
                <i class="fa-solid fa-filter text-primary me-2"></i>
                Search & Filters
            </h5>
            <small>Find users quickly</small>
        </div>

        <div class="users-filter-body">

            <form method="GET" action="{{ route('users.index') }}">

                <div class="row g-3">

                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="filter-label">Name</label>
                        <input type="text"
                            name="name"
                            value="{{ request('name') }}"
                            class="form-control user-filter"
                            placeholder="Search name">
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="filter-label">Email</label>
                        <input type="text"
                            name="email"
                            value="{{ request('email') }}"
                            class="form-control user-filter"
                            placeholder="Search email">
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="filter-label">Official Mobile</label>
                        <input type="text"
                            name="offical_mobile"
                            value="{{ request('offical_mobile') }}"
                            class="form-control user-filter"
                            placeholder="Search mobile">
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="filter-label">Role</label>
                        <input type="text"
                            name="role"
                            value="{{ request('role') }}"
                            class="form-control user-filter"
                            placeholder="Search role">
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="filter-label">Status</label>
                        <input type="text"
                            name="status"
                            value="{{ request('status') }}"
                            class="form-control user-filter"
                            placeholder="Search status">
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="filter-label">Personal Mobile</label>
                        <input type="text"
                            name="personal_mobile"
                            value="{{ request('personal_mobile') }}"
                            class="form-control user-filter"
                            placeholder="Search mobile">
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn-search">
                            <i class="fa fa-search me-1"></i>
                            Search
                        </button>

                        <a href="{{ route('users.index') }}" class="btn-reset">
                            <i class="fa fa-refresh me-1"></i>
                            Reset
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Users Table --}}
    <div class="users-card">

        <div class="users-card-header">
            <h5>
                <i class="fa-solid fa-table-list text-primary me-2"></i>
                Users List
            </h5>

            <small>
                Showing {{ $users->firstItem() ?? 0 }}
                - {{ $users->lastItem() ?? 0 }}
                of {{ $users->total() }} users
            </small>
        </div>

        <div class="table-responsive">

            <table class="table users-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>User Information</th>
                        <th>Official Mobile</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Personal Mobile</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Direct pagination: No extra filtering --}}
                    @forelse($users as $user)

                        @php
                            $userRoles = is_array($user->roles)
                                ? $user->roles
                                : (json_decode($user->roles ?? '[]', true) ?? []);

                            $status = strtolower($user->status ?? 'active');

                            $initials = collect(explode(' ', trim($user->name ?? 'U')))
                                ->filter()
                                ->take(2)
                                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                ->join('');
                        @endphp

                        <tr>

                            <td>
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="user-info">

                                    <div class="user-avatar">
                                        {{ $initials ?: 'U' }}
                                    </div>

                                    <div>
                                        <div class="user-name">
                                            {{ $user->name ?? 'N/A' }}
                                        </div>
                                        <div class="user-email">
                                            {{ $user->email ?? 'N/A' }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>
                                {{ $user->offical_mobile ?? 'N/A' }}
                            </td>

                            <td>
                                @forelse($userRoles as $userRole)
                                    <span class="role-badge">
                                        {{ ucfirst($userRole) }}
                                    </span>
                                @empty
                                    <span class="text-muted">N/A</span>
                                @endforelse
                            </td>

                            <td>
                                @if($status === 'active')
                                    <span class="status-badge status-active">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Active
                                    </span>
                                @elseif($status === 'inactive' || $status === 'resigned')
                                    <span class="status-badge status-inactive">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        {{ ucfirst($status) }}
                                    </span>
                                @else
                                    <span class="status-badge status-other">
                                        <i class="fa-solid fa-clock"></i>
                                        {{ ucfirst($status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $user->personal_mobile ?? 'N/A' }}
                            </td>

                            <td>
                                <div class="action-buttons">

                                    {{-- View --}}
                                    <a href="{{ route('users.show', $user->id) }}"
                                        class="action-btn action-view"
                                        title="View User">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    {{-- Edit --}}
                                    @if(Auth::user()->hasRole('admin'))
                                        <a href="{{ route('users.edit', $user->id) }}"
                                            class="action-btn action-edit"
                                            title="Edit User">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    @endif

                                    {{-- Personal Info --}}
                                    <a href="{{ route('users.personal-info', $user->id) }}"
                                        class="action-btn action-personal"
                                        title="Personal Information">
                                        <i class="fa-solid fa-user"></i>
                                    </a>

                                    {{-- Address --}}
                                    <a href="{{ route('users.contact-info', $user->id) }}"
                                        class="action-btn action-address"
                                        title="Address Information">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </a>

                                    {{-- Family Info --}}
                                    <a href="{{ route('employee-family.show', $user->id) }}"
                                        class="action-btn action-family"
                                        title="Family Information">
                                        <i class="fa-solid fa-users"></i>
                                    </a>

                                    {{-- Delete --}}
                                    @if(Auth::user()->hasRole('admin'))
                                        <form action="{{ route('users.destroy', $user->id) }}"
                                            method="POST"
                                            class="m-0"
                                            onsubmit="return confirm('Are you sure you want to delete this user?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="action-btn action-delete"
                                                title="Delete User">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>

                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="users-empty">
                                <i class="fa-solid fa-users-slash fa-2x mb-3 d-block"></i>
                                <strong>No users found</strong>
                                <div class="mt-1">
                                    Try changing your search filters.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination Footer --}}
        <div class="users-footer">

            <div class="users-footer-info">
                Showing
                <strong>{{ $users->firstItem() ?? 0 }}</strong>
                to
                <strong>{{ $users->lastItem() ?? 0 }}</strong>
                of
                <strong>{{ $users->total() }}</strong>
                records
            </div>

            <div>
                {{ $users->onEachSide(1)->links() }}
            </div>

        </div>

    </div>

</div>

@endsection