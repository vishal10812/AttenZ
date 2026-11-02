
@extends('layouts.app')

@section('title', 'Task Template')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">Task Template</h4>
            <p class="text-muted mb-0">Manage onboarding task templates</p>
        </div>

        <a href="{{ route('onboarding.task-template.create') }}"
           class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i>
            Add Task Template
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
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

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="70">#</th>
                            <th>Task Name</th>
                            <th>Owner Type</th>
                            <th>Mandatory</th>
                            <th>Active</th>
                            <th>Display Order</th>
                            <th>Due Days</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($templates as $template)

                            <tr>
                                <td>
                                    {{ $templates->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $template->task_name }}
                                    </strong>
                                </td>

                                <td>
                                    @php
                                        $ownerClass = match($template->owner_type) {
                                            'HR' => 'bg-primary',
                                            'IT' => 'bg-info text-dark',
                                            'ADMIN' => 'bg-dark',
                                            'MANAGER' => 'bg-warning text-dark',
                                            default => 'bg-secondary',
                                        };
                                    @endphp

                                    <span class="badge {{ $ownerClass }}">
                                        {{ $template->owner_type }}
                                    </span>
                                </td>

                                <td>
                                    @if($template->is_mandatory)
                                        <span class="badge bg-success">
                                            Yes
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            No
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($template->is_active)
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $template->display_order }}
                                </td>

                                <td>
                                    {{ $template->due_days ?? 1 }} days
                                </td>

                                <td>
                                    {{ $template->createdBy?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $template->updatedBy?->name ?? '-' }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('onboarding.task-template.edit', $template) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form action="{{ route('onboarding.task-template.destroy', $template) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this task template?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="10"
                                    class="text-center text-muted py-4">
                                    No task templates found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            @if($templates->hasPages())
                <div class="mt-3">
                    {{ $templates->links() }}
                </div>
            @endif

        </div>
    </div>

</div>

@endsection