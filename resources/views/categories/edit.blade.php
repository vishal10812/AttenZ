@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">

                <h4>Edit Category</h4>

            </div>

            <div class="card-body">

                <form action="{{ route('categories.update', $category) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label>Category Name</label>

                        <input type="text" name="category_name" class="form-control"
                            value="{{ old('category_name', $category->category_name) }}">

                        @error('category_name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label>Description</label>

                        <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label>Status</label>

                        <select name="status" class="form-select">

                            <option value="1" {{ $category->status ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ !$category->status ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <button class="btn btn-primary">

                        Update

                    </button>

                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">

                        Back

                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
