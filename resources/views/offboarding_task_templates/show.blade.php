@extends('layouts.app')

@section('title', 'Offboarding Task Template')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 class="mb-0">
                Offboarding Task Template
            </h4>

            <a href="{{ route('offboarding-task-templates.index') }}" class="btn btn-secondary">

                <i class="fa fa-arrow-left"></i>
                Back

            </a>

        </div>

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <strong>Task Name</strong>

                        <div>
                            {{ $offboardingTaskTemplate->task_name }}
                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <strong>Task Category</strong>

                        <div>
                            {{ $offboardingTaskTemplate->task_category ?? '-' }}
                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <strong>Task Order</strong>

                        <div>
                            {{ $offboardingTaskTemplate->task_order }}
                        </div>

                    </div>

                    <div class="col-md-3 mb-3">

                        <strong>Mandatory</strong>

                        <div>

                            @if ($offboardingTaskTemplate->is_mandatory)
                                <span class="badge bg-danger">
                                    Yes
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    No
                                </span>
                            @endif

                        </div>

                    </div>

                    <div class="col-md-3 mb-3">

                        <strong>Status</strong>

                        <div>

                            @if ($offboardingTaskTemplate->is_active)
                                <span class="badge bg-success">
                                    Active
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Inactive
                                </span>
                            @endif

                        </div>

                    </div>

                    <div class="col-md-12 mb-3">

                        <strong>Description</strong>

                        <div class="mt-1">
                            {{ $offboardingTaskTemplate->description ?? '-' }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
