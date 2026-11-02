@extends('layouts.app')

@section('title', 'Policy Parameters')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">
                    Policy Parameters
                </h4>

                <small class="text-muted">
                    Policy: {{ $policy->policy_name }}
                </small>
            </div>

            <div>

                {{-- Add Parameter --}}
                <a href="{{ route('policy.params.create', $policy->id) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i>
                    Add Parameter
                </a>

                {{-- Back --}}
                <a href="{{ route('policy.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </div>

        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Policy Parameters Table --}}
        <div class="card">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Parameter</th>

                                <th>Value</th>

                                <th>Status</th>

                                <th style="width: 160px;">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($policyParams as $policyParam)
                                <tr>

                                    {{-- ID --}}
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    {{-- Parameter --}}
                                    <td>
                                        {{ $policyParam->param?->param_name ?? $policyParam->param_id }}
                                    </td>


                                    {{-- Value --}}
                                    <td>
                                        {{ $policyParam->param_value }}
                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if ($policyParam->status === 'active')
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
                                    <td style="white-space: nowrap;">

                                        {{-- Edit --}}
                                        <a href="{{ route('policy.params.edit', [
                                            'policy' => $policy->id,
                                            'policyParam' => $policyParam->id,
                                        ]) }}"
                                            class="btn btn-sm btn-warning">

                                            Edit

                                        </a>


                                        {{-- Delete --}}
                                        <form
                                            action="{{ route('policy.params.destroy', [
                                                'policy' => $policy->id,
                                                'policyParam' => $policyParam->id,
                                            ]) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this parameter?');">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">

                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="text-center py-4">

                                        No Parameters Found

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
