
@extends('layouts.app')

@section('title', 'Customer Contractor Mapping')

@section('content')

{{-- Select2 CSS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .select2-container {
        width: 100% !important;
    }

    .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 6px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        padding-left: 12px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }

    .select2-dropdown {
        border: 1px solid #dee2e6;
    }

    .select2-search--dropdown .select2-search__field {
        padding: 6px;
        border: 1px solid #ced4da;
        border-radius: 4px;
    }
</style>

@section('content')

<div class="container-fluid px-2 px-md-3 py-3">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body py-2">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <h5 class="mb-0">
                    <i class="fa fa-handshake me-1"></i>
                    Customer Contractor Mapping
                </h5>

                <div class="d-flex gap-2">
                    <a href="https://attenz.in/customers" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i>
                        Back
                    </a>

                    <a href="{{ route('customer_contractor_mapping.create') }}"
                       class="btn btn-primary btn-sm">
                        <i class="fa fa-plus"></i>
                        Add Mapping
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">

            <form method="GET" action="{{ route('customer_contractor_mapping.index') }}">

                <div class="row g-3">

                    {{-- Customer Filter --}}
                    <div class="col-md-4">
                        <label class="form-label">Customer</label>

                        <select name="customer_id" id="customer_id" class="form-select searchable-select">
                            <option value="">All Customers</option>

                            @foreach ($customers as $customerItem)
                                <option value="{{ $customerItem->id }}"
                                    {{ request('customer_id') == $customerItem->id ? 'selected' : '' }}>
                                    {{ $customerItem->customer }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Contractor Filter --}}
                    <div class="col-md-4">
                        <label class="form-label">Contractor</label>

                        <select name="contractor_id" id="contractor_id" class="form-select searchable-select">
                            <option value="">All Contractors</option>

                            @foreach ($contractors as $contractorItem)
                                <option value="{{ $contractorItem->id }}"
                                    {{ request('contractor_id') == $contractorItem->id ? 'selected' : '' }}>
                                    {{ $contractorItem->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Status Filter --}}
                    <div class="col-md-2">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select">
                            <option value="">All</option>

                            @foreach ($statuses as $status)
                                <option value="{{ $status }}"
                                    {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ ucwords(strtolower(str_replace('_', ' ', $status))) }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-md-2 d-flex align-items-end gap-2">

                        <button type="submit" class="btn btn-primary" title="Search">
                            <i class="fa fa-search"></i>
                        </button>

                        <a href="{{ route('customer_contractor_mapping.index') }}"
                           class="btn btn-secondary"
                           title="Reset">
                            <i class="fa fa-refresh"></i>
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Mapping Table --}}
    <div class="card shadow-sm border-0">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Customer</th>
                            <th>Contractor</th>
                            <th>Relationship</th>
                            <th>Contract Period</th>
                            <th>Billing</th>
                            <th>Status</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($mappings as $mapping)

                            <tr>

                                <td>
                                    {{ $mappings->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $mapping->customer->customer ?? '-' }}
                                </td>

                                <td>
                                    {{ $mapping->contractor->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $mapping->relationship_type
                                        ? ucwords(strtolower(str_replace('_', ' ', $mapping->relationship_type)))
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $mapping->contract_start_date?->format('d-m-Y') ?? '-' }}
                                    &ndash;
                                    {{ $mapping->contract_end_date?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>

                                    @if ($mapping->billing_type === 'REVENUE_SHARE')

                                        {{ $mapping->revenue_share_percentage }}% Revenue Share

                                    @elseif ($mapping->billing_type)

                                        {{ number_format($mapping->billing_rate ?? 0, 2) }} /
                                        {{ strtolower($mapping->billing_type) }}

                                    @else

                                        -

                                    @endif

                                </td>

                                <td>

                                    @php
                                        $statusColors = [
                                            'ACTIVE' => 'success',
                                            'INACTIVE' => 'secondary',
                                            'ON_HOLD' => 'warning',
                                            'COMPLETED' => 'info',
                                            'TERMINATED' => 'danger',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $statusColors[$mapping->status] ?? 'secondary' }}">
                                        {{ ucwords(strtolower(str_replace('_', ' ', $mapping->status ?? '-'))) }}
                                    </span>

                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <a href="{{ route('customer_contractor_mapping.edit', $mapping->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('customer_contractor_mapping.destroy', $mapping->id) }}"
                                              class="delete-mapping-form">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No contractor mappings found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if ($mappings->hasPages())
            <div class="card-footer bg-white">
                {{ $mappings->appends(request()->query())->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('scripts')

{{-- jQuery and Select2 --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function () {

        // Searchable Customer and Contractor Dropdown
        $('.searchable-select').select2({
            placeholder: 'Search by name',
            allowClear: true,
            width: '100%'
        });

    });

    // Delete Confirmation
    document.querySelectorAll('.delete-mapping-form').forEach(function (form) {

        form.addEventListener('submit', function (e) {

            e.preventDefault();

            if (typeof Swal !== 'undefined') {

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This mapping will be deleted.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it',
                    cancelButtonText: 'Cancel'
                }).then(function (result) {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            } else if (confirm('Are you sure you want to delete this mapping?')) {

                form.submit();

            }

        });

    });
</script>

@endpush