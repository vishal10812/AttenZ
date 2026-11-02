@extends('layouts.app')

@section('title', 'Rating Master')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- Flash Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Header --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="mb-0 fw-semibold">
                            <i class="fa fa-star me-2"></i>
                            Rating Master
                        </h5>

                        <small class="text-muted">
                            Manage employee performance ratings
                        </small>
                    </div>

                    <a href="{{ route('rating-master.create') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus me-1"></i>
                        Add Rating
                    </a>

                </div>
            </div>
        </div>

        {{-- Search --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">

                <form method="GET" action="{{ route('rating-master.index') }}">

                    <div class="row g-2 align-items-end">

                        <div class="col-md-6">

                            <label class="form-label mb-1">
                                Search
                            </label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Search rating name, value or description...">

                        </div>

                        <div class="col-md-6">

                            <div class="d-flex gap-2">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search me-1"></i>
                                    Search
                                </button>

                                <a href="{{ route('rating-master.index') }}" class="btn btn-secondary">
                                    <i class="fa fa-refresh me-1"></i>
                                    Reset
                                </a>

                            </div>

                        </div>

                    </div>

                </form>

            </div>
        </div>

        {{-- Rating Table --}}
        <div class="card shadow-sm border-0">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th width="60">#</th>

                                <th width="130">
                                    Rating
                                </th>

                                <th width="220">
                                    Rating Name
                                </th>

                                <th>
                                    Description
                                </th>

                                {{-- <th width="160">
                                    Created By
                                </th>

                                <th width="160">
                                    Updated By
                                </th> --}}

                                <th width="110" class="text-center">
                                    Action
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($ratings as $rating)
                                <tr>

                                    {{-- Number --}}
                                    <td>
                                        {{ $ratings->firstItem() + $loop->index }}
                                    </td>

                                    {{-- Rating Value --}}
                                    <td>

                                        <span class="badge bg-primary fs-6">
                                            {{ number_format((float) $rating->rating_value, 2) }}
                                        </span>

                                    </td>

                                    {{-- Rating Name --}}
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $rating->rating_name }}
                                        </div>
                                    </td>

                                    {{-- Description --}}
                                    <td>
                                        {{ $rating->description ?: '-' }}
                                    </td>

                                    {{-- Created By --}}
                                    {{-- <td>
                                        {{ $rating->creator?->name ?? '-' }}
                                    </td> --}}

                                    {{-- Updated By --}}
                                    {{-- <td>
                                        {{ $rating->updater?->name ?? '-' }}
                                    </td> --}}

                                    {{-- Actions --}}
                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-1">

                                            {{-- Edit --}}
                                            <a href="{{ route('rating-master.edit', $rating->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Edit">

                                                <i class="fa fa-edit"></i>

                                            </a>

                                            {{-- Delete --}}
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-rating"
                                                data-id="{{ $rating->id }}" data-name="{{ $rating->rating_name }}"
                                                title="Delete">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </div>

                                        <form id="delete-form-{{ $rating->id }}"
                                            action="{{ route('rating-master.destroy', $rating->id) }}" method="POST"
                                            class="d-none">

                                            @csrf
                                            @method('DELETE')

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7" class="text-center py-4">

                                        <div class="text-muted">

                                            <i class="fa fa-star fa-2x mb-2"></i>

                                            <div>
                                                No ratings found.
                                            </div>

                                        </div>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Pagination --}}
            @if ($ratings->hasPages())
                <div class="card-footer bg-white">

                    <div class="d-flex justify-content-end">

                        {{ $ratings->links() }}

                    </div>

                </div>
            @endif

        </div>

    </div>

@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.delete-rating').forEach(function(button) {

                button.addEventListener('click', function() {

                    const id = this.dataset.id;
                    const name = this.dataset.name;

                    Swal.fire({
                        title: 'Delete Rating?',
                        text: '"' + name + '" will be deleted permanently.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, Delete',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {

                        if (result.isConfirmed) {

                            document
                                .getElementById('delete-form-' + id)
                                .submit();

                        }

                    });

                });

            });

        });
    </script>
@endpush
