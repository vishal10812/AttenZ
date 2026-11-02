@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">
            User Violations
        </h4>

        <a href="{{ route('user_violations.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>
            Add Violation

        </a>

    </div>


    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- Filters --}}
    <div class="card mb-3">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('user_violations.index') }}">

                <div class="row">

                    {{-- Search --}}
                    <div class="col-md-3">

                        <label>
                            Search
                        </label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Violation No, Employee, Title..."
                               value="{{ request('search') }}">

                    </div>


                    {{-- Violation Type --}}
                    <div class="col-md-3">

                        <label>
                            Violation Type
                        </label>

                        <select name="violation_type"
                                class="form-control">

                            <option value="">
                                All Violation Types
                            </option>

                            @foreach($violationTypes as $type)

                                <option value="{{ $type }}"
                                    {{ request('violation_type') == $type ? 'selected' : '' }}>

                                    {{ ucwords(str_replace('_', ' ', $type)) }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Severity --}}
                    <div class="col-md-2">

                        <label>
                            Severity
                        </label>

                        <select name="severity"
                                class="form-control">

                            <option value="">
                                All Severity
                            </option>

                            @foreach($severityOptions as $severity)

                                <option value="{{ $severity }}"
                                    {{ request('severity') == $severity ? 'selected' : '' }}>

                                    {{ ucwords(str_replace('_', ' ', $severity)) }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Status --}}
                    <div class="col-md-2">

                        <label>
                            Status
                        </label>

                        <select name="status"
                                class="form-control">

                            <option value="">
                                All Status
                            </option>

                            @foreach($statusOptions as $status)

                                <option value="{{ $status }}"
                                    {{ request('status') == $status ? 'selected' : '' }}>

                                    {{ ucwords(str_replace('_', ' ', $status)) }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Buttons --}}
                    <div class="col-md-2 d-flex align-items-end gap-2">

                        <button type="submit"
                                class="btn btn-primary">

                            Search

                        </button>

                        <a href="{{ route('user_violations.index') }}"
                           class="btn btn-secondary">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- Table --}}
    <div class="card">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Violation No</th>

                            <th>Employee</th>

                            <th>Date</th>

                            <th>Type</th>

                            <th>Severity</th>

                            <th>Title</th>

                            <th>Action Taken</th>

                            <th>Status</th>

                            <th width="180">Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($violations as $violation)

                            <tr>

                                <td>
                                    {{
                                        $loop->iteration +
                                        (($violations->currentPage() - 1)
                                        * $violations->perPage())
                                    }}
                                </td>


                                <td>
                                    {{ $violation->violation_no }}
                                </td>


                                <td>
                                    {{ $violation->user?->name ?? '-' }}
                                </td>


                                <td>
                                    {{
                                        $violation->violation_date?->format('d-m-Y')
                                        ?? '-'
                                    }}
                                </td>


                                <td>
                                    {{
                                        ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $violation->violation_type
                                            )
                                        )
                                    }}
                                </td>


                                <td>
                                    {{
                                        ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $violation->severity
                                            )
                                        )
                                    }}
                                </td>


                                <td>
                                    {{ $violation->title }}
                                </td>


                                <td>

                                    {{
                                        $violation->action_taken
                                            ? ucwords(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $violation->action_taken
                                                )
                                            )
                                            : '-'
                                    }}

                                </td>


                                <td>

                                    {{
                                        ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $violation->status
                                            )
                                        )
                                    }}

                                </td>


                                <td>

                                    <a href="{{ route('user_violations.show', $violation) }}"
                                       class="btn btn-sm btn-info">

                                        View

                                    </a>


                                    <a href="{{ route('user_violations.edit', $violation) }}"
                                       class="btn btn-sm btn-warning">

                                        Edit

                                    </a>


                                    <form action="{{ route('user_violations.destroy', $violation) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this violation?');">

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">

                                            Delete

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="10"
                                    class="text-center">

                                    No violations found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        @if($violations->hasPages())

            <div class="card-footer">

                {{ $violations->links() }}

            </div>

        @endif

    </div>

</div>

@endsection