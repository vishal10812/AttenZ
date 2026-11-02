@extends('layouts.app')

@section('title', 'UNIView - User & Endpoint Mappings')

@php
if (!function_exists('formatDurationHumanShort')) {
    function formatDurationHumanShort($seconds) {
        $seconds = (int)$seconds;
        if ($seconds <= 0) return '0s';
        $h = floor($seconds / 3600);
        $m = floor(($seconds % 3600) / 60);
        $s = $seconds % 60;
        $out = [];
        if ($h > 0) $out[] = "{$h}h";
        if ($m > 0) $out[] = "{$m}m";
        if ($s > 0 && empty($out)) $out[] = "{$s}s";
        return implode(' ', $out);
    }
}
@endphp

@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-users-gear text-primary me-2"></i>UNIView Endpoint User Mappings
            </h4>
  
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('uniview.overview') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Overview
            </a>
            <form method="POST" action="{{ route('uniview.user-mappings.auto-match') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Attempt automatic name and email matching for unmapped endpoints?')">
                    <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Auto-Match Endpoints
                </button>
            </form>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMappingModal">
                <i class="fa-solid fa-plus me-1"></i> Add Endpoint Manually
            </button>
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-3 border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Metric Summary KPI Cards --}}
    <div class="row g-3 mb-4">
        {{-- Total Endpoints --}}
        <div class="col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary me-3 fs-4">
                        <i class="fa-solid fa-laptop-file"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Total Detected Endpoints</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalEndpoints) }}</h4>
                        <small class="text-muted">Unique Windows agent logins</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mapped Endpoints --}}
        <div class="col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-success-subtle text-success me-3 fs-4">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Mapped to Employees</span>
                        <h4 class="fw-bold mb-0 text-success">{{ number_format($mappedEndpoints) }}</h4>
                        <small class="text-muted">Linked to AttenZ user accounts</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Unmapped Endpoints --}}
        <div class="col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-warning-subtle text-warning me-3 fs-4">
                        <i class="fa-solid fa-user-clock"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Unmapped Endpoints</span>
                        <h4 class="fw-bold mb-0 text-warning">{{ number_format($unmappedEndpoints) }}</h4>
                        <small class="text-muted">Requires employee assignment</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters Card --}}
    <div class="card shadow-sm border-0 mb-4 bg-white">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('uniview.user-mappings') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light text-muted border-end-0">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0" 
                               placeholder="Search by Windows user, employee name, or email..." 
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- All Statuses --</option>
                        <option value="unmapped" {{ request('status') == 'unmapped' ? 'selected' : '' }}>⚠️ Unmapped Endpoints</option>
                        <option value="mapped" {{ request('status') == 'mapped' ? 'selected' : '' }}>✅ Mapped Endpoints</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('uniview.user-mappings') }}" class="btn btn-light btn-sm border px-3">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Mappings Table Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="text-center">#</th>
                            <th>Windows Logged-In Username</th>
                            <th>Mapped AttenZ Employee</th>
                            <th>Designation / Team</th>
                            <th>Monitored Activity Stats</th>
                            <th>Last Activity</th>
                            <th>Status</th>
                            <th width="150" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mappings as $index => $map)
                            @php
                                $stats = $endpointStats[$map->asset_user_id] ?? [
                                    'screenshots' => 0, 'apps' => 0, 'duration' => 0, 'browsers' => 0, 'last_seen' => null
                                ];
                                $user = $map->user;
                                $isMapped = ($map->status === 'mapped' && $user);
                            @endphp
                            <tr>
                                <td class="text-center text-muted small">{{ $mappings->firstItem() + $index }}</td>
                                
                                {{-- Windows Username --}}
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="rounded-3 p-2 bg-light text-primary me-2 border">
                                            <i class="fa-brands fa-windows"></i>
                                        </span>
                                        <div>
                                            <span class="fw-bold text-dark font-monospace">{{ $map->asset_user_id }}</span>
                                            @if($map->hostname)
                                                <div class="text-muted small">
                                                    <i class="fa-solid fa-desktop me-1"></i>{{ $map->hostname }}
                                                </div>
                                            @endif
                                            @if($map->notes)
                                                <small class="text-secondary d-block fst-italic">{{ $map->notes }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Mapped User --}}
                                <td>
                                    @if($isMapped)
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center me-2" 
                                                 style="width: 38px; height: 38px; font-size: 14px;">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark d-block">{{ $user->name }}</span>
                                                <small class="text-muted">
                                                    <i class="fa-solid fa-envelope me-1"></i>{{ $user->email }}
                                                </small>
                                                @if($user->offical_mobile)
                                                    <small class="text-secondary d-block">
                                                        <i class="fa-solid fa-phone me-1"></i>{{ $user->offical_mobile }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-warning small d-flex align-items-center">
                                            <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i>
                                            <div>
                                                <strong class="text-dark">Not Mapped</strong>
                                                <div class="text-muted">Click "Map User" to assign an employee.</div>
                                            </div>
                                        </div>
                                    @endif
                                </td>

                                {{-- Designation / Team --}}
                                <td>
                                    @if($isMapped)
                                        <div>
                                            @if($user->team)
                                                <span class="badge bg-light text-dark border me-1">
                                                    <i class="fa-solid fa-people-group text-primary me-1"></i>{{ $user->team->name }}
                                                </span>
                                            @endif
                                            @if($user->designation)
                                                <span class="badge bg-secondary-subtle text-secondary">
                                                    {{ $user->designation->name }}
                                                </span>
                                            @endif
                                            @if(!$user->team && !$user->designation)
                                                <span class="text-muted small">--</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">--</span>
                                    @endif
                                </td>

                                {{-- Activity Stats --}}
                                <td>
                                    <div class="small">
                                        <span class="badge bg-light text-dark border me-1" title="Screenshots captured">
                                            <i class="fa-solid fa-camera text-primary me-1"></i>{{ number_format($stats['screenshots']) }}
                                        </span>
                                        <span class="badge bg-light text-dark border me-1" title="Application usage duration">
                                            <i class="fa-solid fa-layer-group text-success me-1"></i>{{ formatDurationHumanShort($stats['duration']) }}
                                        </span>
                                        <span class="badge bg-light text-dark border" title="Browser activity logs">
                                            <i class="fa-solid fa-globe text-info me-1"></i>{{ number_format($stats['browsers']) }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Last Activity --}}
                                <td class="small text-muted">
                                    @if($stats['last_seen'])
                                        <div>{{ \Carbon\Carbon::parse($stats['last_seen'])->format('Y-m-d H:i') }}</div>
                                        <small class="text-secondary">{{ \Carbon\Carbon::parse($stats['last_seen'])->diffForHumans() }}</small>
                                    @else
                                        <span class="text-muted">No activity yet</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if($isMapped)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                            <i class="fa-solid fa-circle-check me-1"></i>Mapped
                                        </span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                            <i class="fa-solid fa-triangle-exclamation me-1"></i>Unmapped
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        {{-- Map / Edit Button --}}
                                        <button type="button" class="btn btn-outline-primary btn-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editMappingModal{{ $map->id }}"
                                                title="{{ $isMapped ? 'Change Employee Mapping' : 'Map to Employee' }}">
                                            <i class="fa-solid {{ $isMapped ? 'fa-pen-to-square' : 'fa-link' }} me-1"></i>
                                            {{ $isMapped ? 'Edit' : 'Map' }}
                                        </button>

                                        {{-- Delete Button --}}
                                        <form method="POST" action="{{ route('uniview.user-mappings.delete', $map->id) }}" class="d-inline"
                                              onsubmit="return confirm('Remove endpoint mapping for {{ $map->asset_user_id }}?');">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Remove Mapping">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Modal for Editing / Mapping This Row --}}
                                    <div class="modal fade text-start" id="editMappingModal{{ $map->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content shadow border-0">
                                                <form method="POST" action="{{ route('uniview.user-mappings.save') }}">
                                                    @csrf
                                                    <input type="hidden" name="asset_user_id" value="{{ $map->asset_user_id }}">
                                                    
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold">
                                                            <i class="fa-brands fa-windows text-primary me-2"></i>Map Windows User: <code>{{ $map->asset_user_id }}</code>
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-muted">Windows System Username</label>
                                                            <input type="text" class="form-control" value="{{ $map->asset_user_id }}" readonly disabled>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-dark">Select Registered Employee (from Users table)</label>
                                                            <select name="user_id" class="form-select select2-user" required>
                                                                <option value="">-- Choose Employee --</option>
                                                                @foreach($allUsers as $u)
                                                                    <option value="{{ $u->id }}" {{ ($map->user_id == $u->id) ? 'selected' : '' }}>
                                                                        {{ $u->name }} ({{ $u->email }}) {{ $u->offical_mobile ? '- ' . $u->offical_mobile : '' }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <small class="text-muted d-block mt-1">Linking an employee will associate all past and future screenshots, apps, and browser history to this user.</small>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-muted">Notes / Device Description (Optional)</label>
                                                            <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Work Laptop, Sales rep Dell Inspiron...">{{ $map->notes }}</textarea>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer bg-light">
                                                        @if($isMapped)
                                                            <button type="submit" name="user_id" value="" class="btn btn-outline-warning btn-sm me-auto" 
                                                                    onclick="return confirm('Unmap this endpoint? It will be marked as unassigned.')">
                                                                <i class="fa-solid fa-link-slash me-1"></i> Unlink User
                                                            </button>
                                                        @endif
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary btn-sm px-3">
                                                            <i class="fa-solid fa-save me-1"></i> Save Mapping
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="fa-solid fa-users-slash fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h6 class="fw-bold">No Endpoint Mappings Found</h6>
                                    <p class="text-muted mb-0">No agent endpoints match your search criteria. Run the Windows agent to automatically discover endpoints or add one manually.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $mappings->links() }}
    </div>

</div>

{{-- Modal: Add Endpoint Manually --}}
<div class="modal fade" id="addMappingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow border-0">
            <form method="POST" action="{{ route('uniview.user-mappings.save') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-plus text-primary me-2"></i>Add Endpoint User Mapping
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Windows Username (as seen in Windows Task Manager / cmd)</label>
                        <input type="text" name="asset_user_id" class="form-control" placeholder="e.g. vishal, shikhar_shikh, john" required>
                        <small class="text-muted d-block mt-1">This is the local Windows account username logged into the laptop.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Select Registered Employee</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Choose Employee --</option>
                            @foreach($allUsers as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Notes / Machine Hostname (Optional)</label>
                        <input type="text" name="notes" class="form-control" placeholder="e.g. Vishal Work Laptop">
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="fa-solid fa-check me-1"></i> Create Mapping
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection