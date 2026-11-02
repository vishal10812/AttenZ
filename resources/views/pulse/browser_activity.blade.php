@extends('layouts.app')

@section('title', 'UNIView - Browser & Search Activity')

@section('content')
<div class="container-fluid py-2">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1"><i class="fa-solid fa-globe text-primary me-2"></i>Browser & Search Activity</h4>
            <p class="text-muted mb-0">Detailed logs of web searches, URLs visited, and browser sessions.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('uniview.user-mappings') }}" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-users-gear me-1"></i> User Mappings
            </a>
            <a href="{{ route('uniview.overview') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Overview
            </a>
        </div>
    </div>

    {{-- Filters Card --}}
    <div class="card shadow-sm border-0 mb-4 bg-white">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('uniview.browser-activity') }}" class="row g-2 align-items-center">
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">User / Employee</label>
                    <select name="user" class="form-select form-select-sm">
                        <option value="">-- All Users --</option>
                        @foreach($users as $u)
                            @php
                                $map = $userMappings[$u] ?? null;
                                $display = $map && $map->user ? "{$map->user->name} ({$u})" : $u;
                            @endphp
                            <option value="{{ $u }}" {{ request('user') == $u ? 'selected' : '' }}>{{ $display }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Browser</label>
                    <select name="browser" class="form-select form-select-sm">
                        <option value="">-- All Browsers --</option>
                        @foreach($browsers as $b)
                            <option value="{{ $b }}" {{ request('browser') == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Search Keyword / URL</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="e.g. laravel, google..." value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
                </div>

                <div class="col-md-1 d-flex gap-1 align-items-end mt-auto">
                    <button type="submit" class="btn btn-primary btn-sm w-100" title="Filter">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                    <a href="{{ route('uniview.browser-activity') }}" class="btn btn-light btn-sm border" title="Reset">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Activity Table Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">#</th>
                            <th>User</th>
                            <th>Browser</th>
                            <th>Search Query</th>
                            <th>Tab Title / Page</th>
                            <th>URL</th>
                            <th class="text-end">Captured At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $act)
                            <tr>
                                <td class="text-muted small">{{ $act->id }}</td>
                                <td>
                                    @php
                                        $map = $userMappings[$act->asset_user_id] ?? null;
                                        $emp = $act->user ?? $map?->user;
                                    @endphp
                                    @if($emp)
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center me-2 flex-shrink-0"
                                                 style="width: 32px; height: 32px; font-size: 12px;" title="{{ $emp->name }}">
                                                {{ strtoupper(substr($emp->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark d-block small">{{ $emp->name }}</span>
                                                <small class="text-muted d-block" style="font-size: 11px;">
                                                    <i class="fa-brands fa-windows me-1 text-secondary"></i>{{ $act->asset_user_id }}
                                                    @if($emp->team)
                                                        &bull; {{ $emp->team->name }}
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    @else
                                        <div>
                                            <span class="badge bg-light text-dark border fw-semibold">
                                                <i class="fa-brands fa-windows me-1 text-secondary"></i>{{ $act->asset_user_id ?? 'Unknown' }}
                                            </span>
                                            <a href="{{ route('uniview.user-mappings') }}" class="badge bg-warning-subtle text-warning border border-warning-subtle text-decoration-none small d-inline-block mt-1">
                                                Map User
                                            </a>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $bName = strtolower($act->browser_name ?? '');
                                        $icon = 'fa-globe';
                                        if (str_contains($bName, 'chrome')) $icon = 'fa-brands fa-chrome text-danger';
                                        elseif (str_contains($bName, 'edge')) $icon = 'fa-brands fa-edge text-primary';
                                        elseif (str_contains($bName, 'firefox')) $icon = 'fa-brands fa-firefox text-warning';
                                        elseif (str_contains($bName, 'brave')) $icon = 'fa-solid fa-shield text-warning';
                                        elseif (str_contains($bName, 'opera')) $icon = 'fa-brands fa-opera text-danger';
                                    @endphp
                                    <i class="{{ $icon }} me-1"></i>
                                    <span class="fw-semibold">{{ $act->browser_name }}</span>
                                </td>
                                <td>
                                    @if(!empty($act->search_query))
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                            <i class="fa-solid fa-magnifying-glass me-1"></i>{{ $act->search_query }}
                                        </span>
                                        @if(!empty($act->search_engine))
                                            <span class="badge bg-light text-secondary border small ms-1">{{ $act->search_engine }}</span>
                                        @endif
                                    @else
                                        <span class="text-muted small">--</span>
                                    @endif
                                </td>
                                <td style="max-width: 250px;" class="text-truncate" title="{{ $act->tab_title }}">
                                    <span class="text-dark">{{ $act->tab_title ?? '(No title)' }}</span>
                                </td>
                                <td style="max-width: 280px;" class="text-truncate">
                                    @if(!empty($act->url))
                                        <a href="{{ $act->url }}" target="_blank" class="text-primary text-decoration-none small" title="{{ $act->url }}">
                                            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>{{ Str::limit($act->url, 45) }}
                                        </a>
                                    @else
                                        <span class="text-muted small">--</span>
                                    @endif
                                </td>
                                <td class="text-end text-muted small" title="{{ $act->captured_at }}">
                                    <div>{{ $act->captured_at ? \Carbon\Carbon::parse($act->captured_at)->format('Y-m-d H:i:s') : '' }}</div>
                                    <small class="text-secondary">{{ $act->captured_at ? \Carbon\Carbon::parse($act->captured_at)->diffForHumans() : '' }}</small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="fa-solid fa-globe fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h6 class="fw-bold">No Browser Activity Found</h6>
                                    <p class="text-muted mb-0">No browser or search logs match the selected filter criteria.</p>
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
        {{ $activities->links() }}
    </div>

</div>
@endsection
