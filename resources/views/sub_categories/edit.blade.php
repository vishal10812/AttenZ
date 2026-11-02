@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>Edit Sub Category</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('sub-categories.update', $sub_category) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Category <span class="text-danger">*</span>
                        </label>

                        <select name="category_id" class="form-select">

                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $sub_category->category_id) == $category->id ? 'selected' : '' }}>

                                    {{ $category->category_name }}

                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Sub Category Name <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="sub_category_name" class="form-control"
                            value="{{ old('sub_category_name', $sub_category->sub_category_name) }}">

                        @error('sub_category_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label>Description</label>

                        <textarea name="description" rows="4" class="form-control">{{ old('description', $sub_category->description) }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label>Status</label>

                        <select name="status" class="form-select">

                            <option value="1" {{ old('status', $sub_category->status) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status', $sub_category->status) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <button class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('sub-categories.index', ['category_id' => $category->id]) }}"
                        class="btn btn-secondary">

                        Back

                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
