
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">User Violation Details</h4>

        <div>
            <a href="{{ route('user_violations.edit', $userViolation) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('user_violations.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Violation Information --}}
    <div class="card mb-3">

        <div class="card-header">
            <strong>Violation Information</strong>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <strong>Violation No</strong>
                    <div>{{ $userViolation->violation_no }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <strong>Employee</strong>
                    <div>{{ $userViolation->user?->name ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <strong>Violation Date</strong>
                    <div>
                        {{ $userViolation->violation_date?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <strong>Violation Type</strong>
                    <div>
                        {{ ucwords(str_replace('_', ' ', $userViolation->violation_type ?? '-')) }}
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <strong>Severity</strong>
                    <div>
                        {{ ucwords(str_replace('_', ' ', $userViolation->severity ?? '-')) }}
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <strong>Status</strong>
                    <div>
                        {{ ucwords(str_replace('_', ' ', $userViolation->status ?? '-')) }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Title</strong>
                    <div>{{ $userViolation->title }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Reported By</strong>
                    <div>{{ $userViolation->reporter?->name ?? '-' }}</div>
                </div>

                <div class="col-md-12 mb-3">
                    <strong>Description</strong>
                    <div>
                        {!! nl2br(e($userViolation->description ?? '-')) !!}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Action Taken</strong>
                    <div>
                        {{ $userViolation->action_taken
                            ? ucwords(str_replace('_', ' ', $userViolation->action_taken))
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Attachment</strong>
                    <div>
                        @if($userViolation->attachment_path)
                            <a href="{{ asset('storage/' . $userViolation->attachment_path) }}"
                               target="_blank"
                               class="btn btn-sm btn-info">
                                View Attachment
                            </a>
                        @else
                            -
                        @endif
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Created By</strong>
                    <div>{{ $userViolation->creator?->name ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Updated By</strong>
                    <div>{{ $userViolation->updater?->name ?? '-' }}</div>
                </div>

            </div>

        </div>
    </div>

    {{-- Previous Remarks Only --}}
    <div class="card">

        <div class="card-header">
            <strong>Remarks History</strong>
        </div>

        <div class="card-body">

            @forelse($userViolation->remarks->sortByDesc('id') as $remark)

                <div class="border rounded p-3 mb-3">

                    <div class="row">

                        <div class="col-md-4 mb-2">
                            <strong>Remark Type</strong>
                            <div>{{ $remark->remark_type ?? '-' }}</div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <strong>Created By</strong>
                            <div>{{ $remark->creator?->name ?? '-' }}</div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <strong>Date</strong>
                            <div>
                                {{ $remark->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-12 mt-2">
                            <strong>Remarks</strong>
                            <div>
                                {!! nl2br(e($remark->remarks ?? '-')) !!}
                            </div>
                        </div>

                        @if($remark->attachment_path)
                            <div class="col-md-12 mt-2">
                                <a href="{{ asset('storage/' . $remark->attachment_path) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-info">
                                    View Remark Attachment
                                </a>
                            </div>
                        @endif

                    </div>

                </div>

            @empty

                <div class="text-muted">
                    No remarks found.
                </div>

            @endforelse

        </div>
    </div>

</div>

@endsection

