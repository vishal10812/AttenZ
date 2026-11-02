@extends('layouts.app')

@section('title', 'Policy Parameter List')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Parameter List</h4>

                <small class="text-muted">
                    Policy Parameters
                </small>
            </div>

        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        {{-- Parameter List --}}
        <div class="card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle mb-0">

                        <thead>
                            <tr>

                                <th width="70">
                                    #
                                </th>

                                <th>
                                    Parameter Name
                                </th>

                                <th>
                                    Default Parameter Value
                                </th>

                                <th>
                                    Created By
                                </th>

                                <th>
                                    Updated By
                                </th>

                                <th width="100">
                                    Action
                                </th>

                            </tr>
                        </thead>


                        <tbody>

                            @forelse($paramLists as $param)
                                <tr>

                                    {{-- # --}}
                                    <td>
                                        {{ $loop->iteration + ($paramLists->currentPage() - 1) * $paramLists->perPage() }}
                                    </td>


                                    {{-- Parameter Name --}}
                                    <td>
                                        {{ $param->param_name }}
                                    </td>


                                    {{-- Default Value --}}
                                    <td>
                                        {{ $param->default_param_value ?? '-' }}
                                    </td>


                                    {{-- Created By --}}
                                    <td>
                                        {{ $param->creator->name ?? '-' }}
                                    </td>


                                    {{-- Updated By --}}
                                    <td>
                                        {{ $param->updater->name ?? '-' }}
                                    </td>


                                    {{-- Action --}}
                                    <td>

                                        <a href="{{ route('policy-param-list.edit', $param->id) }}"
                                            class="btn btn-sm btn-warning">

                                            <i class="bi bi-pencil"></i>
                                            Edit

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center py-4">

                                        No policy parameters found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if ($paramLists->hasPages())
                    <div class="mt-3">

                        {{ $paramLists->links() }}

                    </div>
                @endif

            </div>

        </div>

    </div>

@endsection
