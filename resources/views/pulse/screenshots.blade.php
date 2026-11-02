@extends('layouts.app')

@section('title', 'UNIView - Screenshots Review Gallery')

@section('content')
<div class="container-fluid py-2">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1"><i class="fa-solid fa-camera text-primary me-2"></i>Screenshots Gallery</h4>
            <p class="text-muted mb-0">Review automatic in-memory screen captures by endpoint and user.</p>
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
            <form method="GET" action="{{ route('uniview.screenshots') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Filter by User / Employee</label>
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

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
                </div>

                <div class="col-md-3 d-flex gap-2 align-items-end mt-auto">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('uniview.screenshots') }}" class="btn btn-light btn-sm border px-3">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Gallery Grid --}}
    <div class="row g-3 mb-4">
        @forelse($screenshots as $ss)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 border shadow-sm rounded-3 overflow-hidden screenshot-card position-relative">
                    <div class="position-relative bg-dark" style="height: 180px;">
                        <img src="{{ route('uniview.screenshot.file', $ss->id) }}"
                             class="w-100 h-100 object-fit-cover cursor-pointer"
                             alt="Screenshot #{{ $ss->id }}"
                             loading="lazy"
                             onclick="openPreviewModal('{{ route('uniview.screenshot.file', $ss->id) }}', '{{ $ss->asset_user_id }}', '{{ $ss->created_on }}', '{{ $ss->capture_time }}')">
                        
                        <div class="position-absolute bottom-0 end-0 p-2">
                            <button class="btn btn-dark btn-sm bg-opacity-75 text-white border-0"
                                    onclick="openPreviewModal('{{ route('uniview.screenshot.file', $ss->id) }}', '{{ $ss->asset_user_id }}', '{{ $ss->created_on }}', '{{ $ss->capture_time }}')">
                                <i class="fa-solid fa-expand"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        @php
                            $map = $userMappings[$ss->asset_user_id] ?? null;
                            $emp = $ss->user ?? $map?->user;
                        @endphp
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            @if($emp)
                                <div class="d-flex align-items-center text-truncate me-2" title="{{ $emp->name }} ({{ $ss->asset_user_id }})">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center me-2 flex-shrink-0"
                                         style="width: 28px; height: 28px; font-size: 11px;">
                                        {{ strtoupper(substr($emp->name, 0, 2)) }}
                                    </div>
                                    <div class="text-truncate">
                                        <span class="fw-bold text-dark d-block small text-truncate">{{ $emp->name }}</span>
                                        <small class="text-muted d-block" style="font-size: 10px;">
                                            <i class="fa-brands fa-windows me-1 text-secondary"></i>{{ $ss->asset_user_id }}
                                        </small>
                                    </div>
                                </div>
                            @else
                                <span class="badge bg-light text-dark border fw-semibold">
                                    <i class="fa-brands fa-windows me-1 text-secondary"></i>{{ $ss->asset_user_id ?? 'Unknown' }}
                                </span>
                            @endif
                            <small class="text-muted text-nowrap" style="font-size: 11px;">{{ $ss->created_on ? \Carbon\Carbon::parse($ss->created_on)->diffForHumans() : '' }}</small>
                        </div>

                        <div class="small text-muted mb-1">
                            <i class="fa-regular fa-clock me-1"></i><strong>Captured:</strong> {{ $ss->created_on ?? $ss->capture_time }}
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                            <span class="small text-muted">ID: #{{ $ss->id }}</span>
                            <a href="{{ route('uniview.screenshot.file', $ss->id) }}" target="_blank" download class="btn btn-link btn-sm text-decoration-none p-0">
                                <i class="fa-solid fa-download me-1"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center text-muted">
                <i class="fa-solid fa-images fa-4x mb-3 text-secondary opacity-50"></i>
                <h5 class="fw-bold">No Screenshots Found</h5>
                <p class="text-muted">No screenshot files match the selected filter criteria.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $screenshots->links() }}
    </div>

</div>

{{-- Lightbox Preview Modal --}}
<div class="modal fade" id="screenshotPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-0 shadow">
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="modalUserTitle">
                    <i class="fa-solid fa-desktop me-2 text-primary"></i>Screenshot Preview
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-2">
                <img id="modalScreenshotImg" src="" class="img-fluid rounded border border-secondary" style="max-height: 75vh;" alt="Preview">
            </div>
            <div class="modal-footer border-secondary d-flex justify-content-between">
                <span class="text-muted small" id="modalTimestamp"></span>
                <div>
                    <a id="modalDownloadBtn" href="" download class="btn btn-primary btn-sm px-3">
                        <i class="fa-solid fa-download me-1"></i> Download Full Size
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openPreviewModal(imgUrl, user, createdOn, captureTime) {
        document.getElementById('modalScreenshotImg').src = imgUrl;
        document.getElementById('modalUserTitle').innerHTML = '<i class="fa-solid fa-desktop me-2 text-primary"></i>Screenshot for User: <strong>' + user + '</strong>';
        document.getElementById('modalTimestamp').innerText = 'Capture Time: ' + (createdOn || captureTime);
        document.getElementById('modalDownloadBtn').href = imgUrl;

        var myModal = new bootstrap.Modal(document.getElementById('screenshotPreviewModal'));
        myModal.show();
    }
</script>
@endpush
@endsection
