@extends('layouts.app')

@section('title', 'Customers | Unibs Tools')

@section('content')

    @include('partials.message')



    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-2 sales-header">
        <div class="lh-sm">
            <h4 class="page-title mb-0">Customers</h4>

            <span class="page-subtitle">Manage all customers & client information</span>

        </div>

        <div class="d-flex align-items-center gap-2">

            {{-- SYNC WITH CUSTOMER --}}
            <form action="{{ route('customers.sync') }}" method="POST"
                onsubmit="return confirm('Are you sure you want to sync all customers?');">
                @csrf
                <button type="submit" class="btn sync-customer-btn">
                    <i class="fa fa-cloud-arrow-down me-2"></i>
                    Sync with Customer
                </button>
            </form>

            <a href="{{ route('customers.create') }}" class="btn btn-primary top-btn" title="Add Customer">
                <i class="fa fa-plus"></i>
            </a>

            @if (auth()->user()->hasRole('admin'))
                <a href="{{ route('customers.export', request()->query()) }}" class="btn btn-success top-btn" title="Export Customers">
                    <i class="fa fa-file-excel "></i>
                </a>
            @endif

            <a href="{{ route('customers.index') }}" class="btn btn-secondary top-btn" title="Back">
                <i class="fa fa-arrow-left"></i>
            </a>

        </div>
    </div>

    {{-- FILTERS --}}
    <div class="card filter-card border-0 mb-3">
        <div class="card-body py-2">

            <form method="POST" action="{{ route('customers.filter') }}" id="filterForm">

                @csrf

                @php
                    $filters = session('customer_filters', []);
                @endphp

                <div class="row g-2 align-items-end">

                    {{-- CUSTOMER --}}
                    {{-- SEARCH --}}
                    <div class="col-lg-2 col-md-6">

                        <label class="filter-label">Search</label>

                        <input type="text" name="search" class="form-control compact-input"
                            placeholder="Customer / Contact / Email / Mobile" value="{{ $filters['search'] ?? '' }}">

                    </div>

                    {{-- STATUS --}}
                    <div class="col-lg-2 col-md-3 col-6">

                        <label class="filter-label">Status</label>

                        @php
                            $statusOptions = ['Active', 'Inactive', 'On-Hold', 'Blacklisted'];

                            $selectedStatuses = !empty($filters['status'])
                                ? (array) $filters['status']
                                : $statusOptions;
                        @endphp

                        <div class="dropdown">

                            <button class="btn compact-btn dropdown-toggle w-100" type="button"
                                data-bs-toggle="dropdown">Select Status</button>

                            <div class="dropdown-menu w-100 p-2 compact-dropdown">

                                <input type="text" class="form-control compact-input mb-2 filter-search"
                                    data-target=".status-item" placeholder="Search Status...">

                                <div class="form-check border-bottom pb-2 mb-2">

                                    <input type="checkbox" class="form-check-input select-all-filter"
                                        data-target=".status-checkbox" id="selectAllStatus">

                                    <label class="form-check-label fw-bold" for="selectAllStatus">Select All</label>

                                </div>

                                @foreach ($statusOptions as $status)
                                    <div class="form-check status-item">
                                        <input class="form-check-input filter-input status-checkbox" type="checkbox"
                                            name="status[]" value="{{ $status }}" id="status_{{ $loop->index }}"
                                            {{ in_array($status, $selectedStatuses) ? 'checked' : '' }}>

                                        <label class="form-check-label" for="status_{{ $loop->index }}">
                                            {{ $status }}
                                        </label>
                                    </div>
                                @endforeach

                            </div>

                        </div>

                    </div>

                    {{-- DOMAIN --}}
                    <div class="col-lg-2 col-md-3 col-6">

                        <label class="filter-label">Domain</label>

                        @php
                            $domainOptions = ['IT', 'Non-IT'];

                            $selectedDomains = !empty($filters['domain']) ? (array) $filters['domain'] : $domainOptions;
                        @endphp

                        <div class="dropdown">

                            <button class="btn compact-btn dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                                Select Domain
                            </button>

                            <div class="dropdown-menu w-100 p-2 compact-dropdown">

                                <input type="text" class="form-control compact-input mb-2 filter-search"
                                    data-target=".domain-item" placeholder="Search Domain...">

                                <div class="form-check border-bottom pb-2 mb-2">

                                    <input type="checkbox" class="form-check-input select-all-filter"
                                        data-target=".domain-checkbox" id="selectAllDomain">

                                    <label class="form-check-label fw-bold" for="selectAllDomain">
                                        Select All
                                    </label>

                                </div>

                                @foreach ($domainOptions as $domain)
                                    <div class="form-check domain-item">

                                        <input class="form-check-input filter-input domain-checkbox" type="checkbox"
                                            name="domain[]" value="{{ $domain }}" id="domain_{{ $loop->index }}"
                                            {{ in_array($domain, $selectedDomains) ? 'checked' : '' }}>

                                        <label class="form-check-label" for="domain_{{ $loop->index }}">
                                            {{ $domain }}
                                        </label>

                                    </div>
                                @endforeach

                            </div>

                        </div>

                    </div>

                    {{-- CREATED BY --}}
                    <div class="col-lg-2 col-md-3 col-6">

                        <label class="filter-label">Created By</label>

                        @php
                            $selectedCreatedBy = !empty($filters['created_by'])
                                ? (array) $filters['created_by']
                                : $createdByOptions->pluck('id')->toArray();
                        @endphp

                        <div class="dropdown">

                            <button class="btn compact-btn dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                                Select Created By
                            </button>

                            <div class="dropdown-menu w-100 p-2 compact-dropdown">

                                <input type="text" class="form-control compact-input mb-2 filter-search"
                                    data-target=".createdby-item" placeholder="Search Created By...">

                                <div class="form-check border-bottom pb-2 mb-2">

                                    <input type="checkbox" class="form-check-input select-all-filter"
                                        data-target=".createdby-checkbox" id="selectAllCreatedBy">

                                    <label class="form-check-label fw-bold" for="selectAllCreatedBy">
                                        Select All
                                    </label>

                                </div>

                                @foreach ($createdByOptions as $user)
                                    <div class="form-check createdby-item">

                                        <input class="form-check-input filter-input createdby-checkbox" type="checkbox"
                                            name="created_by[]" value="{{ $user->id }}"
                                            id="created_by_{{ $user->id }}"
                                            {{ in_array((string) $user->id, array_map('strval', $selectedCreatedBy)) ? 'checked' : '' }}>

                                        <label class="form-check-label" for="created_by_{{ $user->id }}">
                                            {{ $user->name }}
                                        </label>

                                    </div>
                                @endforeach

                            </div>

                        </div>

                    </div>

                    {{-- RESET --}}
                    <div class="col-lg-1 col-md-2 col-2">

                        <a href="{{ route('customers.reset') }}" class="btn btn-sm btn-secondary compact-reset">
                            <i class="fa fa-rotate"></i>
                        </a>

                        <button type="submit" class="btn btn-sm btn-primary compact-reset">
                            <i class="fa fa-search"></i>
                        </button>

                    </div>
                </div>
            </form>

        </div>

    </div>

    {{-- CUSTOMER LIST --}}
    <div class="row g-2">

        @forelse ($customers as $customer)
            <div class="col-12">

                <div class="card sales-card border-0">

                    <div class="card-body">

                        <div class="row g-2 align-items-center">

                            {{-- LEFT --}}
                            <div class="col-lg-3">

                                <div class="d-flex align-items-center gap-2">

                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($customer->customer) }}&background=0d6efd&color=fff&size=120"
                                        class="sales-avatar">

                                    <div class="flex-grow-1 overflow-hidden">

                                        <h6 class="sales-name text-truncate">{{ $customer->customer ?? 'None' }}</h6>

                                        <div class="sales-email text-truncate">{{ $customer->email ?? 'None' }}</div>

                                    </div>

                                </div>

                            </div>

                            {{-- CENTER --}}
                            <div class="col-lg-5">

                                <div class="d-flex flex-wrap gap-1 mb-2">

                                    <span class="mini-badge">
                                        <i class="fa fa-user text-primary"></i>{{ $customer->contact ?? 'None' }}</span>

                                    <span class="mini-badge">

                                        <i class="fa fa-phone text-success"></i>

                                        {{ $customer->mobile ?? 'None' }}

                                    </span>

                                    <span class="mini-badge">

                                        <i class="fa fa-layer-group text-info"></i>

                                        {{ $customer->domain ?? 'None' }}

                                    </span>

                                </div>

                                <div class="d-flex flex-wrap gap-1">

                                    <span
                                        class="status-badge

                                        @if ($customer->status == 'Active') bg-success
                                        @elseif($customer->status == 'Inactive')
                                            bg-secondary
                                        @elseif($customer->status == 'On-Hold')
                                            bg-warning text-dark
                                        @else
                                            bg-danger @endif">

                                        {{ $customer->status }}

                                    </span>

                                    <span class="tag-light">

                                        SPOC :
                                        {{ $customer->spocUser->name ?? 'None' }}

                                    </span>

                                    <span class="tag-info">

                                        Backup SPOC :
                                        {{ $customer->backupSPOC->name ?? 'None' }}

                                    </span>

                                </div>

                            </div>

                            {{-- RIGHT --}}
                            <div class="col-lg-4">

                                <div class="d-flex justify-content-lg-center justify-content-center gap-1 flex-wrap">

                                    <div class="d-flex gap-1 flex-wrap">

                                     
                                          <a href="{{ route('customer_contractor_mapping.index', ['customer_id' => $customer->id]) }}"
                                            class="btn btn-outline-dark action-btn" title="customer">

                                           <i class="fa fa-user-tie"></i>

                                        </a>

                                        <a href="{{ route('customers.show', $customer->id) }}"
                                            class="btn btn-outline-info action-btn">

                                            <i class="fa fa-eye"></i>

                                        </a>

                                        <a href="{{ route('customers.edit', $customer->id) }}"
                                            class="btn btn-outline-warning action-btn">

                                            <i class="fa fa-pen"></i>

                                        </a>

                                        @if (auth()->user()->hasRole('admin'))
                                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                                                class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-outline-danger action-btn"
                                                    onclick="return confirm('Delete this customer?')">

                                                    <i class="fa fa-trash"></i>

                                                </button>

                                            </form>
                                        @endif

                                    </div>

                                    <div class="w-100"></div>

                                    <small class="text-muted d-block" style="font-size:11px">

                                        Created :
                                        <strong>
                                            {{ $customer->creator?->name ?? 'None' }}
                                        </strong>

                                        •

                                        {{ optional($customer->created_at)->format('d M Y h:i A') }}

                                    </small>

                                    <small class="text-muted d-block" style="font-size:11px">

                                        Updated :
                                        <strong>
                                            {{ $customer->updater?->name ?? 'None' }}
                                        </strong>

                                        •

                                        {{ optional($customer->updated_at)->format('d M Y h:i A') }}

                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info text-center rounded-3 py-3">

                    <i class="fa fa-search me-2"></i>

                    Please search customer to view data

                </div>

            </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-3">

        {{ $customers->links() }}

    </div>

@endsection

@push('styles')
    <style>
        body {
            background: #f4f6fb;
            color: #2b2f38;
        }

        .sales-header {
            margin-bottom: 10px !important;
        }

        .page-title {
            font-size: 20px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -.3px;
        }

        .page-subtitle {
            font-size: 10px;
            color: #7b8190;
        }

        .top-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        /* Professional Sync Customer Button */
        .sync-customer-btn {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            box-shadow: 0 3px 10px rgba(37, 99, 235, 0.20);
            transition: all 0.25s ease;
        }

        .sync-customer-btn:hover {
            background: linear-gradient(135deg, #1d4ed8, #4338ca);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(37, 99, 235, 0.30);
        }

        .sync-customer-btn:focus {
            color: #fff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
        }

        @media(max-width:576px) {
            .sales-header {
                flex-wrap: wrap;
                gap: 12px;
            }

            .sync-customer-btn {
                padding: 8px 11px;
                font-size: 11px;
            }
        }

        .filter-card {
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 2px 18px rgba(0, 0, 0, .04);
        }

        .filter-label {
            font-size: 10px;
            font-weight: 700;
            color: #6c757d;
            margin-bottom: 4px;
            display: block;
        }

        .compact-btn,
        .compact-input {
            /* height: 36px; */
            border-radius: 12px;
            font-size: 11px;
            border: 1px solid #dfe3e8;
            background: #fff;
        }

        .compact-btn {
            font-weight: 600;
        }

        .compact-reset {
            border-radius: 12px;
        }

        /* DROPDOWN FIX */
        .dropdown {
            position: relative;
        }

        .compact-dropdown {
            border: 0;
            border-radius: 14px;
            padding: 8px !important;

            min-width: 100%;
            width: 100%;

            margin-top: 6px !important;

            max-height: 280px;
            overflow-y: auto;
            overflow-x: hidden;

            box-shadow: 0 12px 28px rgba(0, 0, 0, .10);

            position: absolute !important;
            inset: auto !important;
            transform: none !important;

            z-index: 1055;
        }

        /* SCROLLBAR */
        .compact-dropdown::-webkit-scrollbar {
            width: 5px;
        }

        .compact-dropdown::-webkit-scrollbar-thumb {
            background: #d0d7de;
            border-radius: 20px;
        }

        /* ITEMS */
        .compact-dropdown .form-check {
            margin: 0;
            min-height: auto;
            padding: 7px 8px 7px 30px;
            border-radius: 10px;
            transition: .15s ease;
            position: relative;
        }

        .compact-dropdown .form-check:hover {
            background: #f6f8fb;
        }

        .compact-dropdown .form-check-input {
            position: absolute;
            left: 8px;
            top: 9px;
            margin: 0;
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .compact-dropdown .form-check-label {
            font-size: 11px;
            font-weight: 500;
            color: #495057;
            cursor: pointer;
            display: block;
            line-height: 1.3;
        }

        .sales-card {
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 2px 16px rgba(0, 0, 0, .04);
            border: 1px solid #eef1f4;
            transition: .2s ease;
        }

        .sales-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 26px rgba(0, 0, 0, .08);
        }

        .sales-card .card-body {
            padding: 14px;
        }

        .sales-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
        }

        .sales-name {
            font-size: 15px;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 0px;
        }

        .sales-email {
            font-size: 10px;
            color: #7b8190;
        }

        .mini-badge {
            background: #f8f9fa;
            border: 1px solid #edf0f2;
            border-radius: 8px;
            padding: 4px 8px;
            font-size: 10px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .tag-light,
        .tag-info,
        .status-badge {
            padding: 4px 9px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 700;
        }

        .tag-light {
            background: #f1f3f5;
            border: 1px solid #e9ecef;
        }

        .tag-info {
            background: #cff4fc;
            color: #055160;
        }

        .action-btn {
            width: 31px;
            height: 31px;
            border-radius: 10px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .pagination {
            gap: 4px;
        }

        .pagination .page-link {
            border: 0;
            min-width: 31px;
            height: 31px;
            border-radius: 9px !important;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media(max-width:768px) {

            .page-title {
                font-size: 17px;
            }

            .sales-avatar {
                width: 44px;
                height: 44px;
            }

            .sales-name {
                font-size: 13px;
            }

            .action-btn {
                width: 28px;
                height: 28px;
            }

        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {

            // =====================================
            // GENERIC SEARCH
            // =====================================
            $('.filter-search').on('keyup', function() {

                let value = $(this).val().toLowerCase();
                let target = $(this).data('target');

                $(target).each(function() {
                    $(this).toggle(
                        $(this).text().toLowerCase().includes(value)
                    );
                });

            });


            // =====================================
            // SELECT ALL / DESELECT ALL
            // =====================================
            $('.select-all-filter').on('change', function() {

                let target = $(this).data('target');
                let checked = $(this).is(':checked');

                $(target).prop('checked', checked);

            });


            // =====================================
            // SYNC SELECT ALL CHECKBOX
            // =====================================
            function syncSelectAll(master, items) {

                let total = $(items).length;
                let checked = $(items + ':checked').length;

                $(master).prop(
                    'checked',
                    total > 0 && total === checked
                );

            }


            // =====================================
            // DEFAULT SELECT ALL ON LOAD
            // =====================================
            syncSelectAll('#selectAllStatus', '.status-checkbox');
            syncSelectAll('#selectAllDomain', '.domain-checkbox');
            syncSelectAll('#selectAllCreatedBy', '.createdby-checkbox');


            // =====================================
            // INDIVIDUAL CHECKBOX CHANGE
            // =====================================
            // $(document).on('change',
            //     '.status-checkbox',
            //     function() {
            //         syncSelectAll('#selectAllStatus', '.status-checkbox');
            //     }
            // );


            // $(document).on('change',
            //     '.domain-checkbox',
            //     function() {
            //         syncSelectAll('#selectAllDomain', '.domain-checkbox');
            //     }
            // );


            // $(document).on('change',
            //     '.createdby-checkbox',
            //     function() {
            //         syncSelectAll('#selectAllCreatedBy', '.createdby-checkbox');
            //     }
            // );


            // =====================================
            // AUTO SUBMIT WHEN DROPDOWN CLOSE
            // =====================================
            // $('.filter-input').on('change', function() {

            //     setTimeout(function() {
            //         $('#filterForm').submit();
            //     }, 300);

            // });
        });
    </script>
@endpush