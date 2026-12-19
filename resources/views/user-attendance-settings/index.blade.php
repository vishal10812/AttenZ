@extends('layouts.app')

@section('title', 'User Attendance Settings')

@push('styles')
    <style>
        .uas-wrap {
            max-width: 1460px;
            margin: 0 auto;
            padding: 8px 4px 28px;
        }

        .uas-header {
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
            border-radius: 18px;
            padding: 20px 26px;
            color: #ffffff;
            box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);
            margin-bottom: 18px;
        }

        .uas-header-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .uas-card {
            border: 1px solid #dbe3ef;
            border-top: 3px solid #2563eb;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .uas-toolbar {
            background: linear-gradient(90deg, #f8fafc 0%, #eff6ff 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 13px 18px;
        }

        .uas-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
        }

        .uas-table tbody td {
            padding: 13px 16px;
            vertical-align: middle;
            border-color: #f1f5f9;
            font-size: 13.5px;
        }

        .uas-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .uas-avatar {
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
@php
    $totalOverrides = $settings->count();
    $trueOverrides = $settings->filter(fn($s) => strtolower(trim((string) $s->param_value)) === 'true')->count();
    $otherOverrides = $totalOverrides - $trueOverrides;
@endphp
<div class="container-fluid uas-wrap">

    {{-- Executive Header --}}
    <div class="uas-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="uas-header-icon">
                <i class="fas fa-users-cog"></i>
            </span>
            <div>
                <h4 class="mb-0 fw-bold text-white">User Attendance Settings</h4>
                <small style="color: rgba(255,255,255,0.82);">
                    Employee-specific overrides for attendance parameters ({{ $totalOverrides }} records)
                </small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('attendance-settings.index') }}"
               class="btn btn-sm fw-semibold px-3 py-2 rounded-3 text-white"
               style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.26);">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('user-attendance-settings.create') }}"
               class="btn btn-light btn-sm fw-bold text-primary px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-plus me-1"></i> Add Setting
            </a>
        </div>
    </div>

    {{-- Summary KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100" style="border-left: 4px solid #2563eb !important;">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center"
                        style="width: 42px; height: 42px; font-size: 17px;">
                        <i class="fa-solid fa-users-gear"></i>
                    </span>
                    <div>
                        <div class="text-muted small fw-semibold">Total Overrides</div>
                        <div class="fw-bold fs-4 text-dark">{{ $totalOverrides }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100" style="border-left: 4px solid #16a34a !important;">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
                        style="width: 42px; height: 42px; font-size: 17px;">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <div>
                        <div class="text-muted small fw-semibold">Enabled (True)</div>
                        <div class="fw-bold fs-4 text-success">{{ $trueOverrides }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100" style="border-left: 4px solid #ef4444 !important;">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center"
                        style="width: 42px; height: 42px; font-size: 17px;">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </span>
                    <div>
                        <div class="text-muted small fw-semibold">False / Custom</div>
                        <div class="fw-bold fs-4 text-dark">{{ $otherOverrides }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="uas-card">
        <div class="uas-toolbar d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="fw-bold text-dark" style="font-size: 14px;">
                <i class="fa-solid fa-user-gear text-primary me-1"></i> Employee Parameter Overrides
            </div>

            <div class="input-group input-group-sm" style="max-width: 260px;">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fa-solid fa-magnifying-glass text-muted" style="font-size: 12px;"></i>
                </span>
                <input type="text" id="uasSearch" class="form-control border-start-0"
                    placeholder="Search employee or parameter...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table uas-table align-middle mb-0">
                <thead>
                    <tr>
                        <th width="65">#</th>
                        <th>Employee</th>
                        <th>Parameter Name</th>
                        <th>Parameter Value</th>
                        <th>Remarks</th>
                        <th width="160" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($settings as $setting)
                        @php
                            $valLower = strtolower(trim((string) $setting->param_value));
                        @endphp
                        <tr class="uas-row" data-search="{{ strtolower(($setting->user_name ?? '') . ' ' . $setting->param_name . ' ' . ($setting->remarks ?? '')) }}">
                            <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="uas-avatar">{{ strtoupper(mb_substr($setting->user_name ?? 'U', 0, 1)) }}</span>
                                    <span class="fw-semibold text-dark">{{ $setting->user_name }}</span>
                                </div>
                            </td>

                            <td class="fw-medium">{{ $setting->param_name }}</td>

                            <td>
                                @if($valLower === 'true')
                                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1">True</span>
                                @elseif($valLower === 'false')
                                    <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1">False</span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary px-2 py-1 rounded-2" style="font-size: 12px;">
                                        {{ $setting->param_value }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-secondary">{{ $setting->remarks ?? '-' }}</td>

                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('user-attendance-settings.edit', $setting->id) }}"
                                       class="btn btn-outline-primary btn-sm fw-semibold px-2 rounded-3">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>

                                    <form action="{{ route('user-attendance-settings.destroy', $setting->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this setting?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-2 rounded-3" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-users-cog fs-2 mb-2 d-block opacity-50"></i>
                                No user attendance settings found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@push('scripts')
    <script>
        document.getElementById('uasSearch')?.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.uas-row').forEach(row => {
                row.style.display = (!q || (row.dataset.search || '').includes(q)) ? '' : 'none';
            });
        });
    </script>
@endpush
@endsection
