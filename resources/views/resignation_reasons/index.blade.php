@extends('layouts.app')

@section('title', 'Resignation Reasons')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- PAGE HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">
                    Resignation Reasons
                </h4>

                <p class="text-muted mb-0">
                    Manage resignation reasons
                </p>
            </div>

            <div>
                <a href="{{ route('resignation-reasons.create') }}" class="btn btn-primary">

                    <i class="bi bi-plus-circle"></i>
                    Add Reason

                </a>
            </div>

        </div>


        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- TABLE --}}
        <div class="card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th width="60">#</th>

                                <th>Reason</th>

                                <th>Description</th>

                                <th width="120">Status</th>

                                <th width="180">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($reasons as $reason)
                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $reason->reason_name }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $reason->description ?? '-' }}
                                    </td>

                                    <td>

                                        @if ($reason->status === 'ACTIVE')
                                            <span class="badge bg-success">
                                                ACTIVE
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                INACTIVE
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        <a href="{{ route('resignation-reasons.edit', $reason->id) }}"
                                            class="btn btn-sm btn-warning">

                                            <i class="bi bi-pencil"></i>
                                            Edit

                                        </a>


                                        <form action="{{ route('resignation-reasons.destroy', $reason->id) }}"
                                            method="POST" class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this resignation reason?')">

                                                <i class="bi bi-trash"></i>
                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="text-center py-4">

                                        <span class="text-muted">
                                            No resignation reasons found.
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
