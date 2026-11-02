@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h3 class="mb-0">Sub Categories</h3>

            <div class="d-flex gap-2">

                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>

                <a href="{{ route('sub-categories.create', ['category_id' => $selectedCategory]) }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Add Sub Category
                </a>

            </div>

        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">

            <thead class="table-dark">

                <tr>
                    <th>Category</th>
                    <th>Sub Category</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($subCategories as $item)
                    <tr>

                        <td>{{ $item->category->category_name }}</td>
                        <td>{{ $item->sub_category_name }}</td>
                        <td>{{ $item->description }}</td>
                        <td>
                            @if ($item->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>

                        <td>

                            <a href="{{ route('sub-categories.edit', $item) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('sub-categories.destroy', $item) }}" method="POST" class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Delete this record?')" class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No Record Found
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>
@endsection
