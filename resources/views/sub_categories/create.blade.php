@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>Add Sub Category</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('sub-categories.store') }}" method="POST">

                    @csrf
                    <div class="mb-3">

                        <label class="form-label">
                            Category <span class="text-danger">*</span>
                        </label>

                        <select class="form-select" disabled>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $selectedCategory) == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach

                        </select>

                        <!-- Hidden field to submit the selected category -->
                        <input type="hidden" name="category_id" value="{{ old('category_id', $selectedCategory) }}">

                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label>Sub Category Name</label>

                        <input type="text" name="sub_category_name" class="form-control"
                            value="{{ old('sub_category_name') }}">

                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Description <span class="text-danger">*</span>
                        </label>

                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">

                        <label>Status</label>

                        <select name="status" class="form-select">

                            <option value="1">Active</option>
                            <option value="0">Inactive</option>

                        </select>

                    </div>

                    <button class="btn btn-success">Save</button>

                    <a href="{{ route('sub-categories.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
