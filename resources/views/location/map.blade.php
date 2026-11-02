@extends('layouts.app')

@section('title', 'User Location Map Tracking')

@push('styles')
<!-- Leaflet.js CSS for Map Rendering -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .tracking-card {
        background: rgba(255, 255, 255, 0.95);
        border: none;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .map-container {
        height: 520px;
        border-radius: 16px;
        box-shadow: inset 0 0 10px rgba(0,0,0,0.1), 0 8px 30px rgba(0, 0, 0, 0.08);
        border: 4px solid #fff;
    }

    .timeline-container {
        max-height: 480px;
        overflow-y: auto;
        padding-right: 5px;
    }

    .timeline-item {
        cursor: pointer;
        border-left: 3px solid #dee2e6;
        transition: all 0.2s ease;
        border-radius: 0 8px 8px 0;
    }

    .timeline-item:hover {
        background-color: #f8f9fa;
        border-left-color: #0d6efd;
        transform: translateX(3px);
    }

    .timeline-item.active {
        background-color: #e7f1ff;
        border-left-color: #0d6efd;
    }

    .stat-badge {
        font-size: 1.15rem;
        font-weight: 600;
        color: #0d6efd;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <!-- Header Page Title -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800"><i class="fa-solid fa-map-location-dot text-primary me-2"></i>Location Map Tracking</h1>
            <p class="text-muted mb-0">Track and visualize real-time employee movements and trajectories on an interactive map.</p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="card tracking-card mb-4">
        <div class="card-body">
            <form id="trackingFilterForm" class="row g-3 align-items-end">
                @if($isAdminOrManager)
                    <div class="col-md-4">
                        <label for="selectUser" class="form-label fw-semibold"><i class="fa-solid fa-user me-1 text-secondary"></i>Select Employee</label>
                        <select class="form-select select2" id="selectUser" name="user_id" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == $currentUser->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" id="selectUser" name="user_id" value="{{ $currentUser->id }}">
                @endif

                <div class="col-md-3">
                    <label for="filterDate" class="form-label fw-semibold"><i class="fa-solid fa-calendar-day me-1 text-secondary"></i>Date</label>
                    <input type="date" class="form-control" id="filterDate" name="date" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" id="btnFetch">
                        <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true" id="spinner"></span>
                        <i class="fa-solid fa-location-crosshairs me-1" id="btnIcon"></i>Fetch Path
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics and Map Grid -->
    <div class="row">
        <!-- Map Visualization Section -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card tracking-card h-100">
                <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                    <h5 class="m-0 font-weight-bold text-dark"><i class="fa-solid fa-earth-americas text-primary me-2"></i>Trajectory Map</h5>
                    <span class="badge bg-secondary px-3 py-2 fw-semibold d-none" id="pathSummaryBadge">Path Loaded</span>
                </div>
                <div class="card-body p-3">
                    <div id="map" class="map-container"></div>
                </div>
            </div>
        </div>

        <!-- Trajectory Timeline / Logs Section -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card tracking-card h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="m-0 font-weight-bold text-dark"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Path Timeline</h5>
                </div>
                <div class="card-body d-flex flex-column" style="max-height: 520px;">
                    <!-- Stats Card -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="bg-light p-3 rounded text-center">
                                <small class="text-muted d-block text-uppercase">Distance</small>
                                <span class="stat-badge" id="statDistance">0.00 km</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light p-3 rounded text-center">
                                <small class="text-muted d-block text-uppercase">Tracked Logs</small>
                                <span class="stat-badge text-success" id="statLogs">0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline List -->
                    <div class="flex-grow-1 timeline-container" id="timelineList">
                        <div class="text-center text-muted py-5" id="timelinePlaceholder">
                            <i class="fa-solid fa-route fa-3x mb-3 text-light"></i>
                            <p class="mb-0">No coordinates loaded. Choose filters above and click Fetch Path.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Leaflet.js Javascript Library -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 if exists
        if ($.fn.select2) {
            $('.select2').select2({
                width: '100%'
            });
        }

        // Initialize Map
        const defaultLat = 26.8467;
        const defaultLng = 80.9462;
        const map = L.map('map').setView([defaultLat, defaultLng], 12);

        // OpenStreetMap Layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Map tracking layers group
        let markersGroup = L.layerGroup().addTo(map);
        let routeData = [];
        let routeMarkers = [];

        // Geolocation Icons
        const greenIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        const redIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        const blueIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [21, 34],
            iconAnchor: [10, 34],
            popupAnchor: [1, -30],
            shadowSize: [34, 34]
        });

        // Haversine formula to compute distance between coordinates in km
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // Radius of earth in km
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = 
                Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
                Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        // Async function to resolve location addresses using Nominatim API (with rate-limit safeguards)
        async function resolveAddresses(locations) {
            for (let i = 0; i < locations.length; i++) {
                const point = locations[i];
                const lat = parseFloat(point.latitude);
                const lng = parseFloat(point.longitude);

                try {
                    // Call Nominatim API for reverse geocoding
                    let response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18`, {
                        headers: {
                            'Accept-Language': 'en'
                        }
                    });
                    if (response.ok) {
                        let data = await response.json();
                        const address = data.display_name || `${lat.toFixed(5)}, ${lng.toFixed(5)}`;

                        // Update Timeline item text
                        $(`.timeline-item[data-index="${i}"] .location-address`).html(`<i class="fa-solid fa-location-dot me-1 text-danger"></i>${address}`);

                        // Update Marker popup content
                        if (routeMarkers[i]) {
                            routeMarkers[i].setPopupContent(`
                                <div class="text-dark">
                                    <strong>${routeMarkers[i].titleLabel}</strong><br>
                                    <i class="fa-solid fa-clock me-1 text-primary"></i> ${point.captured_at}<br>
                                    <i class="fa-solid fa-location-dot me-1 text-danger"></i> ${address}
                                </div>
                            `);
                        }
                    }
                } catch (e) {
                    console.error("Failed to reverse geocode coordinate:", e);
                    $(`.timeline-item[data-index="${i}"] .location-address`).html(`<i class="fa-solid fa-location-dot me-1 text-danger"></i>${lat.toFixed(5)}, ${lng.toFixed(5)}`);
                }

                // Sleep for 500ms to respect OSM Nominatim rate limits (max 1 req/sec)
                await new Promise(resolve => setTimeout(resolve, 500));
            }
        }

        // Handle path rendering
        function renderPath(locations) {
            // Clear current map elements
            markersGroup.clearLayers();
            routeMarkers = [];

            const timelineList = $('#timelineList');
            timelineList.empty();

            if (!locations || locations.length === 0) {
                $('#timelinePlaceholder').removeClass('d-none');
                timelineList.append(`
                    <div class="text-center text-muted py-5" id="timelinePlaceholder">
                        <i class="fa-solid fa-route fa-3x mb-3 text-light"></i>
                        <p class="mb-0">No coordinates found for this date.</p>
                    </div>
                `);
                $('#statDistance').text('0.00 km');
                $('#statLogs').text('0');
                $('#pathSummaryBadge').addClass('d-none');
                return;
            }

            $('#timelinePlaceholder').addClass('d-none');
            $('#pathSummaryBadge').removeClass('d-none').text(`${locations.length} Points Loaded`);

            // Order locations chronologically (captured_at ASC) for drawing
            routeData = [...locations].sort((a, b) => new Date(a.captured_at) - new Date(b.captured_at));

            const latlngs = [];
            let totalDistance = 0.0;

            routeData.forEach((point, index) => {
                const lat = parseFloat(point.latitude);
                const lng = parseFloat(point.longitude);
                const latlng = [lat, lng];
                latlngs.push(latlng);

                // Add cumulative distance
                if (index > 0) {
                    const prevLat = parseFloat(routeData[index - 1].latitude);
                    const prevLng = parseFloat(routeData[index - 1].longitude);
                    totalDistance += calculateDistance(prevLat, prevLng, lat, lng);
                }

                // Determine Marker Icon
                let icon = blueIcon;
                let titleLabel = `Checkpoint #${index + 1}`;
                if (index === 0) {
                    icon = greenIcon;
                    titleLabel = "Start Point";
                } else if (index === routeData.length - 1) {
                    icon = redIcon;
                    titleLabel = "End Point";
                }

                // Create Marker with resolving location placeholder
                const marker = L.marker(latlng, { icon: icon })
                    .bindPopup(`
                        <div class="text-dark">
                            <strong>${titleLabel}</strong><br>
                            <i class="fa-solid fa-clock me-1 text-primary"></i> ${point.captured_at}<br>
                            <i class="fa-solid fa-spinner fa-spin me-1 text-primary"></i> Resolving location name...
                        </div>
                    `);
                
                marker.titleLabel = titleLabel;
                routeMarkers.push(marker);
                markersGroup.addLayer(marker);

                // Add to timeline list with spinner placeholder
                const formattedTime = new Date(point.captured_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                const timelineItemHtml = `
                    <div class="timeline-item p-3 mb-2 border-start border-4 bg-white shadow-sm" data-index="${index}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">${titleLabel}</span>
                            <span class="badge bg-light text-primary border">${formattedTime}</span>
                        </div>
                        <small class="text-muted d-block location-address">
                            <i class="fa-solid fa-spinner fa-spin me-1 text-primary"></i> Resolving location name...
                        </small>
                    </div>
                `;
                timelineList.append(timelineItemHtml);
            });

            // Update stats indicators
            $('#statDistance').text(`${totalDistance.toFixed(2)} km`);
            $('#statLogs').text(locations.length);

            // Fit map to markers bounds
            if (latlngs.length > 0) {
                const bounds = L.latLngBounds(latlngs);
                map.fitBounds(bounds, { padding: [40, 40] });
            }

            // Trigger async address resolution
            resolveAddresses(routeData);

            // Attach click listener to timeline items
            $('.timeline-item').on('click', function() {
                $('.timeline-item').removeClass('active');
                $(this).addClass('active');

                const idx = $(this).data('index');
                const point = routeData[idx];
                const lat = parseFloat(point.latitude);
                const lng = parseFloat(point.longitude);

                // Pan map to point and open popup
                map.setView([lat, lng], 16);
                
                // Find and trigger popup on matching marker
                if (routeMarkers[idx]) {
                    routeMarkers[idx].openPopup();
                }
            });
        }

        // Handle form submit
        $('#trackingFilterForm').on('submit', function(e) {
            e.preventDefault();

            // Toggle spinner indicators
            $('#btnIcon').addClass('d-none');
            $('#spinner').removeClass('d-none');
            $('#btnFetch').prop('disabled', true);

            const userId = $('#selectUser').val();
            const dateVal = $('#filterDate').val();

            // Format date ranges for current selected date
            const startDate = `${dateVal} 00:00:00`;
            const endDate = `${dateVal} 23:59:59`;

            $.ajax({
                url: '/web-api/user/location',
                type: 'GET',
                data: {
                    user_id: userId,
                    start_date: startDate,
                    end_date: endDate
                },
                success: function(response) {
                    if (response.success) {
                        renderPath(response.data);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to fetch tracking data.'
                        });
                    }
                },
                error: function(xhr) {
                    let errMsg = 'An error occurred while fetching tracking data.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: errMsg
                    });
                },
                complete: function() {
                    // Reset spinner indicators
                    $('#spinner').addClass('d-none');
                    $('#btnIcon').removeClass('d-none');
                    $('#btnFetch').prop('disabled', false);
                }
            });
        });

        // Auto-refresh when dropdown or date selection changes
        $('#selectUser, #filterDate').on('change', function() {
            $('#trackingFilterForm').trigger('submit');
        });

        // Trigger initial fetch for today
        $('#trackingFilterForm').trigger('submit');
    });
</script>
@endpush
