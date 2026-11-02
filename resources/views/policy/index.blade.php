@extends('layouts.app')

@section('title', 'Policy')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Policy</h4>
            </div>

            <a href="{{ route('policy.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
                Add Policy
            </a>

        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Policy Table --}}
        <div class="card">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead>
                            <tr>

                                <th>#</th>

                                <th>Policy Name</th>

                                <th>Version</th>

                                <th>Status</th>

                                <th>Created At</th>

                                <th style="width: 360px;">
                                    Action
                                </th>

                            </tr>
                        </thead>


                        <tbody>

                            @forelse($policies as $policy)
                                <tr>

                                    {{-- ID --}}
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    {{-- Policy Name --}}
                                    <td>
                                        {{ $policy->policy_name }}
                                    </td>


                                    {{-- Version --}}
                                    <td>
                                        {{ $policy->version }}
                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if ($policy->status === 'active')
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Created At --}}
                                    <td>
                                        {{ $policy->created_at?->format('d M Y, h:i A') }}
                                    </td>


                                    {{-- Action --}}
                                    <td style="white-space: nowrap;">

                                        {{-- View --}}
                                        <a href="{{ route('policy.show', $policy) }}" class="btn btn-sm btn-info">
                                            View
                                        </a>


                                        {{-- Edit --}}
                                        <a href="{{ route('policy.edit', $policy) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>


                                        {{-- Delete --}}
                                        <form action="{{ route('policy.destroy', $policy) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this policy?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>

                                        </form>


                                        {{-- Policy Param --}}
                                        <a href="{{ route('policy.params.index', ['policy' => $policy->id]) }}"
                                            class="btn btn-sm btn-primary">
                                            Policy Param
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center py-4">
                                        No Policy Found
                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

@endsection
