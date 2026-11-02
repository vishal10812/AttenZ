@extends('layouts.app')

@section('title', 'Salary Component List')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Salary Component List</h4>

                <small class="text-muted">
                    Manage salary components
                </small>
            </div>

            <a href="{{ route('salary-components-list.create') }}" class="btn btn-primary">

                <i class="fa fa-plus me-1"></i>
                Add Component

            </a>

        </div>


        {{-- Success --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Error --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        <div class="card">

            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">
                        Components
                    </h5>

                    <span class="badge bg-primary">
                        {{ $components->total() }} Components
                    </span>

                </div>

            </div>


            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover mb-0">

                        <thead class="table-light">

                            <tr>

                                <th width="60">#</th>

                                <th>Component Name</th>

                                <th>Type</th>

                                <th>Calculation</th>

                                <th>Percentage Of</th>

                                <th>Amount</th>

                                <th>Order</th>

                                <th>Taxable</th>

                                <th>PF</th>

                                <th>ESI</th>

                                <th>Status</th>

                                <th width="120">Action</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($components as $key => $component)
                                <tr>

                                    {{-- # --}}
                                    <td>
                                        {{ $components->firstItem() + $key }}
                                    </td>


                                    {{-- Component Name --}}
                                    <td>

                                        <strong>
                                            {{ $component->component_name }}
                                        </strong>

                                    </td>


                                    {{-- Type --}}
                                    <td>

                                        @if ($component->type === 'earning')
                                            <span class="badge bg-success">
                                                Earning
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Deduction
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Calculation --}}
                                    <td>

                                        @if ($component->calculation_type === 'percentage')
                                            <span class="badge bg-info">
                                                Percentage
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Fixed
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Percentage Of --}}
                                    <td>
                                        {{ $component->percentage_of ?? '-' }}
                                    </td>


                                    {{-- Amount --}}
                                    <td>
                                        ₹
                                        {{ number_format((float) $component->amount, 2) }}
                                    </td>


                                    {{-- Order --}}
                                    <td>
                                        {{ $component->display_order ?? '-' }}
                                    </td>


                                    {{-- Taxable --}}
                                    <td>

                                        @if ($component->is_taxable)
                                            <span class="badge bg-success">
                                                Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                No
                                            </span>
                                        @endif

                                    </td>


                                    {{-- PF --}}
                                    <td>

                                        @if ($component->is_pf_applicable)
                                            <span class="badge bg-success">
                                                Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                No
                                            </span>
                                        @endif

                                    </td>


                                    {{-- ESI --}}
                                    <td>

                                        @if ($component->is_esi_applicable)
                                            <span class="badge bg-success">
                                                Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                No
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if ($component->active)
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Action --}}
                                    <td>

                                        <a href="{{ route('salary-components-list.edit', $component->id) }}"
                                            class="btn btn-sm btn-primary" title="Edit">

                                            <i class="fa fa-edit"></i>

                                        </a>


                                        <form
                                            action="{{ route('salary-components-list.destroy', $component->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm(
                                            'Are you sure you want to delete this Salary Component?'
                                        );">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="12" class="text-center py-5">

                                        <div class="text-muted">

                                            <i class="fa fa-folder-open fa-2x mb-2"></i>

                                            <div>
                                                No Salary Components found.
                                            </div>

                                        </div>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- Pagination --}}
            @if ($components->hasPages())
                <div class="card-footer">

                    {{ $components->links() }}

                </div>
            @endif

        </div>

    </div>

@endsection
