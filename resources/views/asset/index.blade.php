@extends('layouts.app')

@section('title', 'Assets List | Unibs Tools')

@section('content')

    {{-- Flash Messages --}}
    @include('partials.message')

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1 text-dark fw-bold">Assets List</h3>
            <p class="text-muted small mb-0">Manage company assets, allocations, and repairs</p>
        </div>

        <a href="{{ route('asset.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="fa fa-plus-circle me-2"></i> Add Asset
        </a>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="assetsTable">
                    <thead class="table-dark">
                        <tr>
                            <th class="px-4 py-3">Category</th>
                            <th class="py-3">ID</th>
                            <th class="py-3">Asset No.</th>
                            <th class="py-3">Brand</th>
                            <th class="py-3">Model</th>
                            <th class="py-3">Vendor</th>
                            <th class="py-3">Allocated User</th>
                            <th class="py-3">Date</th>
                            <th class="py-3">Status</th>
                            <th class="px-4 py-3 text-center" width="220">Action</th>
                        </tr>

                        {{-- Filters --}}
                        <tr class="asset-filter-row">
                            <th class="px-4 py-2 bg-light">
                                <input type="text"
                                    class="form-control form-control-sm asset-filter"
                                    data-column="0"
                                    placeholder="Filter...">
                            </th>

                            <th class="py-2 bg-light">
                                <input type="text"
                                    class="form-control form-control-sm asset-filter"
                                    data-column="1"
                                    placeholder="Filter...">
                            </th>

                            <th class="py-2 bg-light">
                                <input type="text"
                                    class="form-control form-control-sm asset-filter"
                                    data-column="2"
                                    placeholder="Filter...">
                            </th>

                            <th class="py-2 bg-light">
                                <input type="text"
                                    class="form-control form-control-sm asset-filter"
                                    data-column="3"
                                    placeholder="Filter...">
                            </th>

                            <th class="py-2 bg-light">
                                <input type="text"
                                    class="form-control form-control-sm asset-filter"
                                    data-column="4"
                                    placeholder="Filter...">
                            </th>

                            <th class="py-2 bg-light">
                                <input type="text"
                                    class="form-control form-control-sm asset-filter"
                                    data-column="5"
                                    placeholder="Filter...">
                            </th>

                            <th class="py-2 bg-light">
                                <input type="text"
                                    class="form-control form-control-sm asset-filter"
                                    data-column="6"
                                    placeholder="Filter...">
                            </th>

                            <th class="py-2 bg-light">
                                <input type="text"
                                    class="form-control form-control-sm asset-filter"
                                    data-column="7"
                                    placeholder="Filter...">
                            </th>

                            <th class="py-2 bg-light">
                                <input type="text"
                                    class="form-control form-control-sm asset-filter"
                                    data-column="8"
                                    placeholder="Filter...">
                            </th>

                            <th class="px-4 py-2 bg-light text-center">
                                <button type="button"
                                    class="btn btn-sm btn-outline-secondary"
                                    id="clearAssetFilters">
                                    Clear
                                </button>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($assets as $asset)
                            <tr>
                                <td class="px-4 fw-semibold text-dark">{{ $asset->asset_category }}</td>

                                <td>{{ $asset->id }}</td>

                                <td>
                                    <div class="fw-semibold text-dark">{{ $asset->asset_code }}</div>

                                    @if ($asset->policy)
                                        <span
                                            class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 small rounded-pill mt-1"
                                            title="Assigned MDM Policy">
                                            <i class="fa fa-shield-alt me-1"></i>{{ $asset->policy->policy_name }}
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $asset->brand_name }}</td>

                                <td>{{ $asset->model_number }}</td>

                                <td>{{ $asset->vendorRelation->vendor_name ?? $asset->vendor ?? '-' }}</td>

                                {{-- Eager-loaded current allocation user --}}
                                <td>
                                    @if ($asset->currentAllocation && $asset->currentAllocation->employee)
                                        <div class="fw-semibold text-dark">
                                            {{ $asset->currentAllocation->employee->name }}
                                        </div>

                                        <div class="text-muted small">
                                            {{ $asset->currentAllocation->employee->email }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Allocation date --}}
                                <td>
                                    {{ $asset->currentAllocation && $asset->currentAllocation->allocated_date
                                        ? $asset->currentAllocation->allocated_date->format('d-m-Y')
                                        : '-' }}
                                </td>

                                {{-- Status --}}
                                <td>
                                    @php
                                        $status = strtolower($asset->status);
                                    @endphp

                                    @if ($status === 'available')
                                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                            Available
                                        </span>
                                    @elseif($status === 'allocated')
                                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                                            Allocated
                                        </span>
                                    @elseif($status === 'under repair')
                                        <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">
                                            Under Repair
                                        </span>
                                    @elseif($status === 'damaged')
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">
                                            Damaged
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">
                                            {{ ucfirst($status) }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        {{-- Allocation Button --}}
                                        @if ($asset->currentAllocation)
                                            <a href="{{ route('asset-allocations.edit', $asset->currentAllocation->id) }}"
                                                class="btn btn-sm btn-outline-success" title="Return Asset">
                                                <i class="fa fa-reply"></i>
                                            </a>
                                        @elseif ($status === 'available' || $status === 'allocated')
                                            <a href="{{ route('asset-allocations.create', ['asset_id' => $asset->id]) }}"
                                                class="btn btn-sm btn-outline-primary" title="Allocate Asset">
                                                <i class="fa fa-share-alt"></i>
                                            </a>
                                        @else
                                            <button class="btn btn-sm btn-outline-secondary" disabled
                                                title="Not available for allocation">
                                                <i class="fa fa-share-alt"></i>
                                            </button>
                                        @endif

                                        {{-- Repair Button --}}
                                        @if ($status === 'under repair' && $asset->currentRepair)
                                            <a href="{{ route('asset-repairs.edit', $asset->currentRepair->id) }}"
                                                class="btn btn-sm btn-outline-warning"
                                                title="Complete / Update Repair">
                                                <i class="fa fa-wrench"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('asset-repairs.create', ['asset_id' => $asset->id]) }}"
                                                class="btn btn-sm btn-outline-secondary" title="Send to Repair">
                                                <i class="fa fa-wrench"></i>
                                            </a>
                                        @endif

                                        {{-- Recharge Button --}}
                                        @if (str_contains(strtolower($asset->asset_category), 'sim'))
                                            <a href="{{ route('sim-recharges.create', ['asset_id' => $asset->id]) }}"
                                                class="btn btn-sm btn-outline-dark" title="SIM Recharge">
                                                <i class="fa fa-bolt"></i>
                                            </a>
                                        @endif

                                        {{-- Document Upload Button --}}
                                        <a href="{{ route('asset-documents.create', ['asset_id' => $asset->id]) }}"
                                            class="btn btn-sm btn-outline-secondary" title="Upload Document">
                                            <i class="fa fa-paperclip"></i>
                                        </a>

                                        {{-- Generate MDM Provisioning QR Button --}}
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                            onclick="openAssetQrModal({{ $asset->id }}, '{{ addslashes($asset->asset_name ?: ($asset->brand_name . ' ' . $asset->model_number)) }}', '{{ addslashes($asset->asset_code) }}', '{{ addslashes($asset->policy->policy_name ?? 'Default Policy') }}')"
                                            title="Generate Provisioning QR Code">
                                            <i class="fa fa-qrcode"></i>
                                        </button>

                                        {{-- Standard Actions --}}
                                        <a href="{{ route('asset.show', $asset->id) }}"
                                            class="btn btn-sm btn-outline-info" title="View Details">
                                            <i class="fa fa-eye"></i>
                                        </a>

                                        <a href="{{ route('asset.edit', $asset->id) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit Asset">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <form action="{{ route('asset.destroy', $asset->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Delete Asset?');">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fa fa-box-open fs-2 mb-3 text-secondary"></i>
                                        <p class="mb-0 fw-semibold">No Assets Found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($assets->hasPages())
                <div class="card-footer bg-white border-0 py-3">
                    {{ $assets->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- MDM Provisioning QR Modal --}}
    <div class="modal fade" id="assetQrModal" tabindex="-1" aria-labelledby="assetQrModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-3">

                <div class="modal-header bg-light border-bottom py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                            style="width: 32px; height: 32px;">
                            <i class="fa fa-qrcode"></i>
                        </div>

                        <div>
                            <h6 class="modal-title fw-bold text-dark mb-0" id="assetQrModalLabel">
                                Device Provisioning QR Code
                            </h6>

                            <small class="text-muted" id="modalAssetSub">Asset Enrollment</small>
                        </div>
                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">

                    {{-- Loading State --}}
                    <div id="modalQrLoading" class="text-center py-5">
                        <div class="spinner-border text-primary mb-3" role="status"
                            style="width: 3rem; height: 3rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>

                        <h6 class="fw-semibold text-dark mb-1">
                            Generating Provisioning QR...
                        </h6>

                        <p class="text-muted small mb-0">
                            Applying assigned MDM policy and constructing secure token payload.
                        </p>
                    </div>

                    {{-- QR Content Container --}}
                    <div id="modalQrContent" style="display: none;">
                        <div class="row g-4 align-items-center">

                            {{-- Left: QR Code Canvas & Actions --}}
                            <div class="col-md-5 text-center">
                                <div class="p-3 bg-light rounded-3 border d-inline-block shadow-sm mb-3 position-relative"
                                    style="background: #ffffff !important;">

                                    <div id="modalQrCanvasContainer"
                                        class="d-flex justify-content-center align-items-center"
                                        style="min-height: 240px; min-width: 240px;">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-center gap-2">
                                    <button type="button"
                                        class="btn btn-outline-primary btn-sm px-3 fw-semibold"
                                        onclick="downloadAssetQr()">
                                        <i class="fa fa-download me-1"></i>Download PNG
                                    </button>

                                    <button type="button"
                                        class="btn btn-outline-dark btn-sm px-3 fw-semibold"
                                        onclick="printAssetQr()">
                                        <i class="fa fa-print me-1"></i>Print
                                    </button>
                                </div>
                            </div>

                            {{-- Right: Asset & Policy Metadata --}}
                            <div class="col-md-7">

                                <div class="mb-3">
                                    <label class="text-muted small fw-semibold d-block">
                                        Target Asset
                                    </label>

                                    <h5 class="fw-bold text-dark mb-0" id="modalAssetName">-</h5>

                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 mt-1"
                                        id="modalAssetCode">
                                        -
                                    </span>
                                </div>

                                <div class="mb-3">
                                    <label class="text-muted small fw-semibold d-block">
                                        Configured MDM Policy
                                    </label>

                                    <span
                                        class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6 px-3 py-2 fw-semibold"
                                        id="modalPolicyBadge">
                                        <i class="fa fa-shield-alt me-1"></i>
                                        <span id="modalPolicyName">Default Policy</span>
                                    </span>
                                </div>

                                <div class="mb-3">
                                    <label class="text-muted small fw-semibold d-block">
                                        Enrollment Token
                                    </label>

                                    <div class="input-group input-group-sm">
                                        <input type="text"
                                            class="form-control font-monospace bg-light"
                                            id="modalTokenInput" readonly>

                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="copyModalField('#modalTokenInput', 'Token Copied!')">
                                            <i class="fa fa-copy"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="text-muted small fw-semibold d-block">
                                        APK Download Location
                                    </label>

                                    <div class="input-group input-group-sm">
                                        <input type="text"
                                            class="form-control font-monospace bg-light"
                                            id="modalDownloadInput" readonly>

                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="copyModalField('#modalDownloadInput', 'URL Copied!')">
                                            <i class="fa fa-copy"></i>
                                        </button>

                                        <a href="#" target="_blank"
                                            class="btn btn-outline-primary"
                                            id="modalBtnDownloadApk"
                                            title="Download APK directly">
                                            <i class="fa fa-external-link-alt"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- 4-Step Provisioning Guide Banner --}}
                        <div class="mt-4 p-3 bg-light rounded-3 border-start border-primary border-4">
                            <h6 class="fw-bold text-primary mb-2 small">
                                <i class="fa fa-info-circle me-1"></i>
                                Quick Provisioning Instructions:
                            </h6>

                            <ol class="mb-0 small text-secondary ps-3">
                                <li>
                                    Power on a brand-new or factory-reset Android device.
                                </li>
                                <li>
                                    On the initial <strong>Welcome / Hi there</strong> screen,
                                    <strong>tap 6 times</strong> on the empty space.
                                </li>
                                <li>
                                    When the QR scanner opens, scan the QR code above.
                                </li>
                                <li>
                                    Connect Wi-Fi. The device will automatically download the APK
                                    and enroll with the assigned policy.
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3"
                        data-bs-dismiss="modal">
                        Close
                    </button>

                    <a href="{{ route('mdm.enrollment.index') }}"
                        class="btn btn-primary btn-sm px-3">
                        <i class="fa fa-sliders me-1"></i>Open MDM Console
                    </a>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        let currentModalPayloadString = '';
        let currentModalAssetCode = '';

        /*
        |--------------------------------------------------------------------------
        | ASSET TABLE FILTER
        |--------------------------------------------------------------------------
        | Only client-side filtering added.
        | No controller/database functionality changed.
        |--------------------------------------------------------------------------
        */

        $(document).ready(function() {

            function filterAssets() {

                const filters = [];

                $('.asset-filter').each(function() {
                    filters.push({
                        column: parseInt($(this).data('column')),
                        value: $(this).val().toLowerCase().trim()
                    });
                });

                $('#assetsTable tbody tr').each(function() {

                    const row = $(this);

                    // Ignore "No Assets Found" row
                    if (row.find('td').length < 10) {
                        return;
                    }

                    let showRow = true;

                    filters.forEach(function(filter) {

                        if (!showRow || filter.value === '') {
                            return;
                        }

                        const cellText = row.find('td').eq(filter.column).text()
                            .toLowerCase()
                            .trim();

                        if (!cellText.includes(filter.value)) {
                            showRow = false;
                        }
                    });

                    row.toggle(showRow);
                });
            }

            // Filter while typing
            $('.asset-filter').on('keyup input', function() {
                filterAssets();
            });

            // Clear all filters
            $('#clearAssetFilters').on('click', function() {

                $('.asset-filter').val('');

                $('#assetsTable tbody tr').show();

            });

        });


        function openAssetQrModal(assetId, assetName, assetCode, policyName) {

            currentModalAssetCode = assetCode || ('Asset-' + assetId);

            $('#modalAssetName').text(assetName || 'Asset #' + assetId);
            $('#modalAssetCode').text(assetCode ? 'Code: ' + assetCode : 'ID: #' + assetId);
            $('#modalAssetSub').text(`${assetName} (${assetCode || 'ID: #' + assetId})`);
            $('#modalPolicyName').text(policyName || 'Default Policy');

            $('#modalQrLoading').show();
            $('#modalQrContent').hide();
            $('#modalQrCanvasContainer').empty();

            const modal = new bootstrap.Modal(document.getElementById('assetQrModal'));
            modal.show();

            // Call MDM Enrollment generate endpoint
            $.ajax({
                url: "{{ route('mdm.enrollment.generate') }}",
                type: "POST",
                data: {
                    asset_id: assetId
                },

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success: function(res) {

                    $('#modalQrLoading').hide();
                    $('#modalQrContent').show();

                    if (res.success) {

                        currentModalPayloadString = res.json_payload_string;

                        $('#modalTokenInput').val(res.token);
                        $('#modalDownloadInput').val(res.download_url);
                        $('#modalBtnDownloadApk').attr('href', res.download_url);

                        if (res.policy_name) {
                            $('#modalPolicyName').text(res.policy_name);
                        }

                        // Render QR code (240x240)
                        $('#modalQrCanvasContainer').empty();

                        new QRCode(
                            document.getElementById('modalQrCanvasContainer'),
                            {
                                text: currentModalPayloadString,
                                width: 240,
                                height: 240,
                                colorDark: "#000000",
                                colorLight: "#ffffff",
                                correctLevel: QRCode.CorrectLevel.M
                            }
                        );
                    }
                },

                error: function(xhr) {

                    $('#modalQrLoading').hide();

                    let errorMsg = 'Failed to generate QR code for this asset.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'QR Generation Failed',
                        text: errorMsg
                    });

                    modal.hide();
                }
            });
        }


        function copyModalField(selector, successMsg) {

            const val = $(selector).val();

            if (!val) return;

            navigator.clipboard.writeText(val).then(function() {

                Swal.fire({
                    icon: 'success',
                    title: successMsg || 'Copied!',
                    timer: 1200,
                    showConfirmButton: false
                });

            });
        }


        function downloadAssetQr() {

            const container = $('#modalQrCanvasContainer');
            const fileName = `provisioning-qr-${currentModalAssetCode}.png`;

            const canvas = container.find('canvas')[0];

            if (canvas) {

                const link = document.createElement('a');

                link.download = fileName;
                link.href = canvas.toDataURL('image/png');

                link.click();

            } else {

                const img = container.find('img')[0];

                if (img) {

                    const link = document.createElement('a');

                    link.download = fileName;
                    link.href = img.src;

                    link.click();
                }
            }
        }


        function printAssetQr() {

            const container = $('#modalQrCanvasContainer');

            let qrSrc = '';

            const canvas = container.find('canvas')[0];

            if (canvas) {

                qrSrc = canvas.toDataURL('image/png');

            } else {

                const img = container.find('img')[0];

                if (img) {
                    qrSrc = img.src;
                }
            }

            if (!qrSrc) return;

            const printWin = window.open('', '', 'width=650,height=700');

            const assetName = $('#modalAssetName').text();
            const assetCode = $('#modalAssetCode').text();
            const policyName = $('#modalPolicyName').text();

            printWin.document.write(`
                <html>
                <head>
                    <title>MDM Provisioning QR - ${assetName}</title>

                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            text-align: center;
                            padding: 40px;
                            color: #1e293b;
                        }

                        h2 {
                            margin-bottom: 5px;
                            color: #0f172a;
                        }

                        p {
                            margin: 4px 0;
                            color: #64748b;
                            font-size: 14px;
                        }

                        .qr-box {
                            margin: 24px auto;
                            padding: 15px;
                            border: 2px solid #e2e8f0;
                            display: inline-block;
                            border-radius: 8px;
                        }

                        .badge {
                            display: inline-block;
                            padding: 4px 10px;
                            background: #e0f2fe;
                            color: #0284c7;
                            border-radius: 20px;
                            font-weight: bold;
                            font-size: 13px;
                            margin-top: 10px;
                        }

                        .instructions {
                            text-align: left;
                            margin: 25px auto;
                            max-width: 450px;
                            font-size: 12px;
                            background: #f8fafc;
                            padding: 15px;
                            border-radius: 6px;
                        }
                    </style>
                </head>

                <body>

                    <h2>${assetName}</h2>

                    <p>
                        <strong>${assetCode}</strong>
                    </p>

                    <div class="badge">
                        Policy: ${policyName}
                    </div>

                    <div class="qr-box">
                        <img src="${qrSrc}" width="260" height="260" />
                    </div>

                    <div class="instructions">

                        <strong>How to Provision:</strong>

                        <ol>
                            <li>Power on new or factory-reset Android device.</li>
                            <li>Tap 6 times on Welcome screen to open camera.</li>
                            <li>Scan this Provisioning QR Code and connect Wi-Fi.</li>
                        </ol>

                    </div>

                    <script>
                        window.onload = function() {
                            window.print();
                            window.close();
                        }
                    <\/script>

                </body>
                </html>
            `);

            printWin.document.close();
        }
    </script>

@endpush