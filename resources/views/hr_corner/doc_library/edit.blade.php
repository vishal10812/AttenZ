@extends('layouts.app')

@section('title', 'Edit Document')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1">Edit Document</h4>

            <p class="text-muted mb-0">
                Update employee document details
            </p>
        </div>

        <a href="{{ route('doc-library.index') }}"
           class="btn btn-secondary">

            <i class="fa-solid fa-arrow-left me-1"></i>

            Back

        </a>

    </div>


    {{-- Validation Errors --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- Edit Form --}}
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('doc-library.update', $document) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')


                <div class="row g-3">


                    {{-- Employee --}}
                    <div class="col-md-6">

                        <label for="user_id"
                               class="form-label">

                            Employee
                            <span class="text-danger">*</span>

                        </label>

                        <select name="user_id"
                                id="user_id"
                                class="form-select @error('user_id') is-invalid @enderror"
                                required>

                            <option value="">
                                Select Employee
                            </option>

                            @foreach($users as $user)

                                <option value="{{ $user->id }}"
                                    {{ old('user_id', $document->user_id) == $user->id ? 'selected' : '' }}>

                                    {{ $user->name }}

                                </option>

                            @endforeach

                        </select>

                        @error('user_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Document Category --}}
                    <div class="col-md-6">

                        <label for="doc_category"
                               class="form-label">

                            Document Category
                            <span class="text-danger">*</span>

                        </label>

                        <select name="doc_category"
                                id="doc_category"
                                class="form-select @error('doc_category') is-invalid @enderror"
                                required>

                            <option value="">
                                Select Document Category
                            </option>

                            @foreach($categories as $category)

                                <option value="{{ $category }}"
                                    {{ old('doc_category', $document->doc_category) == $category ? 'selected' : '' }}>

                                    {{ $category }}

                                </option>

                            @endforeach

                        </select>

                        @error('doc_category')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Current File --}}
                    <div class="col-md-12">

                        <label class="form-label">
                            Current Document
                        </label>

                        @if($document->file_name)

                            <div class="border rounded p-3">

                                <div class="d-flex align-items-center justify-content-between">

                                    <div>

                                        <i class="fa-solid fa-file me-2"></i>

                                        <strong>
                                            {{ $document->file_name }}
                                        </strong>

                                    </div>

                                    @if($document->doc_path)

                                        <a href="{{ asset('storage/' . $document->doc_path) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-success">

                                            <i class="fa-solid fa-eye me-1"></i>

                                            View

                                        </a>

                                    @endif

                                </div>

                            </div>

                        @else

                            <div class="text-muted">
                                No document available.
                            </div>

                        @endif

                    </div>


                    {{-- Replace Document --}}
                    <div class="col-md-12">

                        <label for="document"
                               class="form-label">

                            Replace Document

                        </label>

                        <input type="file"
                               name="document"
                               id="document"
                               class="form-control @error('document') is-invalid @enderror">

                        <small class="text-muted">
                            Leave empty if you do not want to replace the current document.
                            Maximum file size: 10 MB.
                        </small>

                        @error('document')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                </div>


                {{-- Buttons --}}
                <div class="mt-4 d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fa-solid fa-save me-1"></i>

                        Update Document

                    </button>


                    <a href="{{ route('doc-library.index') }}"
                       class="btn btn-light border">

                        Cancel

                    </a>

                </div>


            </form>

        </div>

    </div>

</div>

@endsection