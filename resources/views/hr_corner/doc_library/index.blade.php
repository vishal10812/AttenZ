@extends('layouts.app')

@section('title', 'Doc Library')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1">Doc Library</h4>
            <p class="text-muted mb-0">
                Manage employee documents
            </p>
        </div>

        <a href="{{ route('doc-library.create') }}"
           class="btn btn-primary">

            <i class="fa-solid fa-plus me-1"></i>

            Upload Document

        </a>

    </div>


    {{-- Success Message --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- Document Table --}}
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th width="60">
                                #
                            </th>

                            <th>
                                Employee
                            </th>

                            <th>
                                Document Category
                            </th>

                            <th>
                                File Name
                            </th>

                            <th>
                                Uploaded By
                            </th>

                            <th>
                                Uploaded At
                            </th>

                            <th width="160">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($documents as $document)

                            <tr>

                                {{-- Serial Number --}}
                                <td>
                                    {{ $documents->firstItem() + $loop->index }}
                                </td>


                                {{-- Employee --}}
                                <td>

                                    @if($document->user)

                                        <strong>
                                            {{ $document->user->name }}
                                        </strong>

                                    @else

                                        <span class="text-muted">
                                            -
                                        </span>

                                    @endif

                                </td>


                                {{-- Category --}}
                                <td>

                                    <span class="badge bg-secondary">

                                        {{ $document->doc_category }}

                                    </span>

                                </td>


                                {{-- File Name --}}
                                <td>

                                    <i class="fa-solid fa-file me-1"></i>

                                    {{ $document->file_name }}

                                </td>


                                {{-- Uploaded By --}}
                                <td>

                                    @if($document->createdBy)

                                        {{ $document->createdBy->name }}

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- Uploaded At --}}
                                <td>

                                    {{ $document->created_at?->format('d-m-Y H:i') ?? '-' }}

                                </td>


                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex gap-1">

                                        {{-- View / Download --}}
                                        @if($document->doc_path)

                                            <a href="{{ asset('storage/' . $document->doc_path) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-success"
                                               title="View">

                                                <i class="fa-solid fa-eye"></i>

                                            </a>

                                        @endif


                                        {{-- Edit --}}
                                        <a href="{{ route('doc-library.edit', $document) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">

                                            <i class="fa-solid fa-pen"></i>

                                        </a>


                                        {{-- Delete --}}
                                        <form action="{{ route('doc-library.destroy', $document) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this document?');">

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

                                <td colspan="7"
                                    class="text-center text-muted py-4">

                                    <i class="fa-solid fa-folder-open fa-2x mb-2"></i>

                                    <div>
                                        No documents found.
                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            @if($documents->hasPages())

                <div class="mt-3">

                    {{ $documents->links() }}

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
