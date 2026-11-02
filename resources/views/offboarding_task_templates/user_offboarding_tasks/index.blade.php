@extends('layouts.app')

@section('title', 'Offboarding Tasks')

@section('content')

    <div class="container-fluid px-3 py-4">

        {{-- HEADER --}}
        <div class="mb-4">
            <h4 class="mb-1 fw-semibold" style="color: #243247;">
                Offboarding Tasks
            </h4>
            <p class="text-muted mb-0" style="font-size: 13px;">
                Manage employee offboarding tasks
            </p>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa fa-check-circle me-1"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa fa-exclamation-circle me-1"></i>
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

        {{-- TASK TABLE --}}
        <div class="card border-0 shadow-sm"
             style="border-radius: 10px; overflow: hidden;">

            <div class="card-body p-0">

                {{-- MAIN BULK UPDATE FORM --}}
                <form action="{{ route('user-updateindex') }}"
                      method="POST">

                    @csrf

                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle"
                               style="font-size: 13px;">

                            <thead style="background: #f5f7fb;">
                                <tr>
                                    <th class="px-3 py-3 text-muted"
                                        style="width: 55px;">#</th>

                                    <th class="px-3 py-3"
                                        style="min-width: 150px; color: #344054;">
                                        Employee
                                    </th>

                                    <th class="px-3 py-3"
                                        style="min-width: 220px; color: #344054;">
                                        Task
                                    </th>

                                    <th class="px-3 py-3"
                                        style="min-width: 175px; color: #344054;">
                                        Assigned To
                                    </th>

                                    <th class="px-3 py-3"
                                        style="min-width: 120px; color: #344054;">
                                        Due Date
                                    </th>

                                    <th class="px-3 py-3"
                                        style="min-width: 145px; color: #344054;">
                                        Status
                                    </th>

                                    <th class="px-3 py-3 text-center"
                                        style="min-width: 125px; color: #344054;">
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($tasks as $task)
                                    <tr>

                                        {{-- ID --}}
                                        <td class="px-3 py-3 text-muted">
                                            {{ $loop->iteration }}
                                        </td>

                                        {{-- EMPLOYEE --}}
                                        <td class="px-3 py-3">
                                            <span class="fw-medium"
                                                  style="color: #344054;">
                                                {{ $task->employee->name ?? 'Unknown Employee' }}
                                            </span>
                                        </td>

                                        {{-- TASK --}}
                                        <td class="px-3 py-3">
                                            <span style="color: #263445;">
                                                {{ $task->template->task_name ?? 'N/A' }}
                                            </span>
                                        </td>

                                        {{-- ASSIGNED TO --}}
                                        <td class="px-3 py-3">
                                            @if ($task->assignedTo)
                                                <div class="d-flex align-items-center gap-2">

                                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                                          style="width: 30px;
                                                                 height: 30px;
                                                                 flex-shrink: 0;
                                                                 background: #eaf2ff;
                                                                 color: #2563eb;">
                                                        <i class="fa fa-user"></i>
                                                    </span>

                                                    <span class="fw-medium"
                                                          style="color: #344054;">
                                                        {{ $task->assignedTo->name }}
                                                    </span>

                                                </div>
                                            @else
                                                <span class="d-inline-flex align-items-center gap-2"
                                                      style="color: #dc3545;">
                                                    <i class="fa fa-user-slash"></i>
                                                    <span>Unassigned</span>
                                                </span>
                                            @endif
                                        </td>

                                        {{-- DUE DATE --}}
                                        <td class="px-3 py-3">
                                            @if ($task->due_date)
                                                <div class="d-flex align-items-center gap-2"
                                                     style="color: #475467;">
                                                    <i class="fa fa-calendar"
                                                       style="color: #667085;"></i>

                                                    <span>
                                                        {{ $task->due_date->format('d M Y') }}
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-muted">
                                                    Not Set
                                                </span>
                                            @endif
                                        </td>

                                        {{-- STATUS --}}
                                        <td class="px-3 py-3">
                                            @if (auth()->user()->hasRole(['admin', 'hr']))
                                                <select
                                                    name="tasks[{{ $task->id }}][status]"
                                                    class="form-select form-select-sm"
                                                    style="min-width: 125px;
                                                           border-radius: 6px;
                                                           font-size: 13px;">

                                                    <option value="PENDING"
                                                        {{ $task->status === 'PENDING' ? 'selected' : '' }}>
                                                        Pending
                                                    </option>

                                                    <option value="IN_PROGRESS"
                                                        {{ $task->status === 'IN_PROGRESS' ? 'selected' : '' }}>
                                                        In Progress
                                                    </option>

                                                    <option value="COMPLETED"
                                                        {{ $task->status === 'COMPLETED' ? 'selected' : '' }}>
                                                        Completed
                                                    </option>

                                                    <option value="WAIVED"
                                                        {{ $task->status === 'WAIVED' ? 'selected' : '' }}>
                                                        Waived
                                                    </option>

                                                </select>
                                            @else
                                                @if ($task->status === 'PENDING')
                                                    <span class="badge bg-warning text-dark">
                                                        Pending
                                                    </span>
                                                @elseif ($task->status === 'IN_PROGRESS')
                                                    <span class="badge bg-info text-dark">
                                                        In Progress
                                                    </span>
                                                @elseif ($task->status === 'COMPLETED')
                                                    <span class="badge bg-success">
                                                        Completed
                                                    </span>
                                                @elseif ($task->status === 'WAIVED')
                                                    <span class="badge bg-secondary">
                                                        Waived
                                                    </span>
                                                @else
                                                    <span class="badge bg-dark">
                                                        {{ str_replace('_', ' ', $task->status) }}
                                                    </span>
                                                @endif
                                            @endif
                                        </td>

                                        {{-- ACTION --}}
                                        <td class="px-3 py-3">
                                            <div class="d-flex justify-content-center align-items-center gap-1">

                                                {{-- VIEW --}}
                                                <a href="{{ route('user-offboarding-tasks.show', $task->id) }}"
                                                   class="btn btn-sm btn-info text-white"
                                                   title="View"
                                                   style="width: 30px; height: 30px; padding: 4px;">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                                {{-- EDIT --}}
                                                @if (auth()->user()->hasRole(['admin', 'hr']))
                                                    <a href="{{ route('user-offboarding-tasks.edit', $task->id) }}"
                                                       class="btn btn-sm btn-primary"
                                                       title="Edit"
                                                       style="width: 30px; height: 30px; padding: 4px;">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                @endif

                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fa fa-list-check fa-2x text-muted mb-3"></i>

                                            <div class="text-muted">
                                                No offboarding tasks found.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    {{-- UPDATE BUTTON --}}
                    @if (auth()->user()->hasRole(['admin', 'hr']) && $tasks->isNotEmpty())
                        <div class="d-flex justify-content-end align-items-center p-3 border-top"
                             style="background: #fff;">

                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa fa-save me-1"></i>
                                Update
                            </button>

                        </div>
                    @endif

                </form>

            </div>
        </div>

    </div>

@endsection
