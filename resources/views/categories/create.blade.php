@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>Add Category</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('categories.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">Category Name</label>

                        <input type="text" name="category_name" class="form-control" value="{{ old('category_name') }}">

                        @error('category_name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Description <span class="text-danger">*</span>
                        </label>

                        <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>

                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label>Status</label>

                        <select name="status" class="form-select">

                            <option value="1">Active</option>
                            <option value="0">Inactive</option>

                        </select>

                    </div>

                    <button class="btn btn-success">

                        Save

                    </button>

                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">

                        Back

                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
