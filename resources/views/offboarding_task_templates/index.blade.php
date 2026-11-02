@extends('layouts.app')

@section('title', 'Offboarding Task Templates')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- PAGE HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">
                    Offboarding Task Templates
                </h4>

                <p class="text-muted mb-0">
                    Manage offboarding task templates
                </p>
            </div>

            <div>
                <a href="{{ route('offboarding-task-templates.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    Add Task Template
                </a>
            </div>

        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- TASK TEMPLATE TABLE --}}
        <div class="card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>

                                <th width="60">
                                    #
                                </th>

                                <th>
                                    Task Name
                                </th>

                                <th>
                                    Category
                                </th>

                                <th>
                                    Description
                                </th>

                                <th width="100">
                                    Order
                                </th>

                                <th width="120">
                                    Due Days
                                </th>

                                <th width="120">
                                    Mandatory
                                </th>

                                <th width="120">
                                    Status
                                </th>

                                <th width="150">
                                    Action
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            @forelse($templates as $template)
                                <tr>

                                    {{-- NUMBER --}}
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- TASK NAME --}}
                                    <td>
                                        <strong>
                                            {{ $template->task_name }}
                                        </strong>
                                    </td>

                                    {{-- CATEGORY --}}
                                    <td>
                                        @if ($template->task_category === 'HR')
                                            <span class="badge bg-primary">
                                                HR
                                            </span>
                                        @elseif ($template->task_category === 'IT')
                                            <span class="badge bg-info text-dark">
                                                IT
                                            </span>
                                        @elseif ($template->task_category === 'ADMIN')
                                            <span class="badge bg-secondary">
                                                ADMIN
                                            </span>
                                        @elseif ($template->task_category === 'FINANCE')
                                            <span class="badge bg-success">
                                                FINANCE
                                            </span>
                                        @elseif ($template->task_category === 'MANAGER')
                                            <span class="badge bg-warning text-dark">
                                                MANAGER
                                            </span>
                                        @else
                                            <span class="badge bg-dark">
                                                {{ $template->task_category }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- DESCRIPTION --}}
                                    <td>
                                        @if ($template->description)
                                            {{ $template->description }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    {{-- DISPLAY ORDER --}}
                                    <td>
                                        {{ $template->display_order }}
                                    </td>

                                    {{-- DUE DAYS --}}
                                    <td>
                                        @if ($template->due_days !== null)
                                            <span class="badge bg-info text-dark">
                                                {{ $template->due_days }} Days
                                            </span>
                                        @else
                                            <span class="text-muted">
                                                Not Set
                                            </span>
                                        @endif
                                    </td>

                                    {{-- MANDATORY --}}
                                    <td>
                                        @if ($template->mandatory_flag)
                                            <span class="badge bg-danger">
                                                Mandatory
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Optional
                                            </span>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        @if ($template->status === 'ACTIVE')
                                            <span class="badge bg-success">
                                                ACTIVE
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                INACTIVE
                                            </span>
                                        @endif
                                    </td>

                                    {{-- ACTION --}}
                                    <td>
                                        <a href="{{ route('offboarding-task-templates.edit', $template->id) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                            Edit
                                        </a>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <span class="text-muted">
                                            No offboarding task templates found.
                                        </span>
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
